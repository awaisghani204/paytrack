<?php

namespace App\Support;

use App\Models\TaskAssignment;
use App\Models\PerformanceRating;
use App\Support\AttendanceStats;
use Carbon\Carbon;

class PerformanceScorer
{
    /**
     * Compute comprehensive performance score and detailed pillar breakdown for an employee.
     */
    public static function forEmployee(int $employeeId, int $year, int $month, int $companyId = 1): array
    {
        $cacheKey = "perf_score_{$companyId}_{$employeeId}_{$year}_{$month}";

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 120, function () use ($employeeId, $year, $month, $companyId) {
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endDate   = $startDate->copy()->endOfMonth();

            // Fetch task assignments completed within this month
            $completedAssignments = TaskAssignment::with('task')
                ->where('employee_id', $employeeId)
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->where('status', 'completed')
                ->get();

            // Fetch all task assignments assigned or active in this month
            $assignedAssignments = TaskAssignment::with('task')
                ->where('employee_id', $employeeId)
                ->where(function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate])
                      ->orWhereBetween('completed_at', [$startDate, $endDate]);
                })
                ->get();

            $completedCount = $completedAssignments->count();
            $assignedCount  = $assignedAssignments->count();

            // --- Pillar 1: On-Time Delivery (30% weight) ---
            $onTimeCount = 0;
            $lateCount   = 0;

            foreach ($completedAssignments as $assignment) {
                $task = $assignment->task;
                if (!$task || !$task->due_date) {
                    $onTimeCount++;
                } else {
                    $dueDateEnd = Carbon::parse($task->due_date)->endOfDay();
                    if ($assignment->completed_at && $assignment->completed_at->lte($dueDateEnd)) {
                        $onTimeCount++;
                    } else {
                        $lateCount++;
                    }
                }
            }

            $onTimeScore = $completedCount > 0
                ? (int) round(($onTimeCount / $completedCount) * 100)
                : 0;

            // --- Pillar 2: Task Completion Rate (25% weight) ---
            $completionScore = $assignedCount > 0
                ? (int) round(($completedCount / $assignedCount) * 100)
                : 0;

            // --- Pillar 3: Client Review (20% weight) ---
            $clientScores = [];
            $clientReviewMap = [
                'excellent'         => 100,
                'successful'        => 80,
                'satisfactory'      => 60,
                'needs_improvement' => 35,
                'rejected'          => 10,
            ];

            foreach ($completedAssignments as $assignment) {
                if ($assignment->client_review && isset($clientReviewMap[$assignment->client_review])) {
                    $clientScores[] = $clientReviewMap[$assignment->client_review];
                }
            }

            $hasClientReviews = count($clientScores) > 0;
            $clientScore = $hasClientReviews
                ? (int) round(array_sum($clientScores) / count($clientScores))
                : 0;

            // --- Pillar 4: Difficulty Bonus (10% weight) ---
            $difficultyWeights = ['easy' => 1.0, 'medium' => 1.5, 'hard' => 2.5];
            $earnedDifficulty  = 0.0;
            $maxDifficulty     = 0.0;

            foreach ($assignedAssignments as $assignment) {
                $diff = strtolower($assignment->task?->difficulty ?? 'medium');
                $weight = $difficultyWeights[$diff] ?? 1.5;
                $maxDifficulty += $weight;

                if ($assignment->status === 'completed') {
                    $earnedDifficulty += $weight;
                }
            }

            $difficultyScore = $maxDifficulty > 0
                ? (int) round(($earnedDifficulty / $maxDifficulty) * 100)
                : 0;

            // --- Pillar 5: Attendance (15% weight) ---
            $attendanceStats = AttendanceStats::forEmployee($employeeId, (string)$year, (string)$month);
            $attendanceScore = (int) ($attendanceStats['attendanceRate'] ?? 0);

            // --- Weighted Automated Score Calculation ---
            if ($hasClientReviews) {
                $autoScore = (int) round(
                    ($onTimeScore     * 0.30) +
                    ($completionScore * 0.25) +
                    ($clientScore     * 0.20) +
                    ($difficultyScore * 0.10) +
                    ($attendanceScore * 0.15)
                );
            } else {
                // Proportional weight redistribution without client reviews (37.5%, 31.25%, 12.5%, 18.75%)
                $autoScore = (int) round(
                    ($onTimeScore     * 0.375) +
                    ($completionScore * 0.3125) +
                    ($difficultyScore * 0.125) +
                    ($attendanceScore * 0.1875)
                );
            }

            // --- HR Quality Rating Override (if set) ---
            $ratingRecord = PerformanceRating::where('company_id', $companyId)
                ->where('employee_id', $employeeId)
                ->where('year', $year)
                ->where('month', $month)
                ->first();

            $hrQualityRating = $ratingRecord?->hr_quality_rating;
            $hrNotes         = $ratingRecord?->hr_notes;

            if ($hrQualityRating) {
                $hrNormalized = ($hrQualityRating / 5) * 100;
                $totalScore = (int) round(($autoScore * 0.85) + ($hrNormalized * 0.15));
            } else {
                $totalScore = $autoScore;
            }

            $totalScore = max(0, min(100, $totalScore));

            return [
                'total_score'       => $totalScore,
                'auto_score'        => $autoScore,
                'on_time_score'     => $onTimeScore,
                'completion_score'  => $completionScore,
                'client_score'      => $clientScore,
                'has_client_reviews'=> $hasClientReviews,
                'difficulty_score'  => $difficultyScore,
                'attendance_score'  => $attendanceScore,
                'hr_quality_rating' => $hrQualityRating,
                'hr_notes'          => $hrNotes,
                'completed_count'   => $completedCount,
                'assigned_count'    => $assignedCount,
                'on_time_count'     => $onTimeCount,
                'late_count'        => $lateCount,
                'reviewed_count'    => count($clientScores),
            ];
        });
    }
}
