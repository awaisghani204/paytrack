<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WifiAttendanceController extends Controller
{
    /**
     * Handle incoming Wi-Fi / Device Attendance webhook event from Router / App Gateway.
     *
     * Expected Status/Action codes:
     * 1 = Sign-In / Check-In / Connect
     * 2 = Sign-Out / Check-Out / Disconnect
     * 0 = Error / Invalid State
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        // 1. Extract Android ID or Device Identifier from payload
        $androidId = $request->input('android_id') 
            ?? $request->input('device_id') 
            ?? $request->input('id') 
            ?? $request->input('mac_address') 
            ?? $request->input('mac');

        if (!$androidId) {
            return response()->json([
                'code' => 0,
                'status' => 'error',
                'message' => 'Missing device identifier in request payload (expected: android_id or device_id).'
            ], 400);
        }

        $cleanDeviceId = trim((string) $androidId);

        // 2. Extract Action / Status Code (0 = error, 1 = signin, 2 = signout)
        $rawStatus = $request->input('status') 
            ?? $request->input('action') 
            ?? $request->input('event') 
            ?? $request->input('event_type') 
            ?? $request->input('type');

        $statusCode = $this->parseStatusCode($rawStatus);

        if ($statusCode === 0) {
            Log::info("Attendance Webhook: Received error status 0 for Device ID {$cleanDeviceId}");
            return response()->json([
                'code' => 0,
                'status' => 'ignored',
                'message' => 'Received error event status (0). No attendance action performed.',
                'device_id' => $cleanDeviceId,
            ], 200);
        }

        // 3. Find Employee by Android ID / Device ID (or fallback MAC Address)
        $employee = Employee::where('android_id', $cleanDeviceId)
            ->orWhere('mac_address', $cleanDeviceId)
            ->orWhere('mac_address', $this->normalizeMacAddress($cleanDeviceId))
            ->first();

        if (!$employee) {
            Log::warning("Attendance Webhook: Unregistered Android/Device ID {$cleanDeviceId} tried to check in/out.");
            return response()->json([
                'code' => 0,
                'status' => 'error',
                'message' => "No employee registered with Android ID / Device ID: {$cleanDeviceId}",
                'device_id' => $cleanDeviceId,
            ], 404);
        }

        // Extract custom timestamp/time payload if supplied by device or router
        $rawTime = $request->input('timestamp') 
            ?? $request->input('time') 
            ?? $request->input('date_time') 
            ?? $request->input('datetime');

        if ($rawTime) {
            try {
                if (is_numeric($rawTime)) {
                    $ts = (int) $rawTime;
                    if ($ts > 2000000000) {
                        $ts = (int) ($ts / 1000); // convert milliseconds to seconds
                    }
                    $now = Carbon::createFromTimestamp($ts)->setTimezone(config('app.timezone'));
                } else {
                    $now = Carbon::parse($rawTime)->setTimezone(config('app.timezone'));
                }
            } catch (\Throwable $e) {
                $now = Carbon::now();
            }
        } else {
            $now = Carbon::now();
        }

        $today = $now->toDateString();

        // 4. Process Status Code 1: Sign-In / Check-In
        if ($statusCode === 1) {
            $attendance = Attendance::firstOrNew([
                'company_id' => $employee->company_id,
                'employee_id' => $employee->id,
                'date' => $today,
            ]);

            $isAlreadyCheckedIn = !empty($attendance->check_in_time);

            if (!$isAlreadyCheckedIn) {
                // Determine status based on assigned employee shift start time (default 09:00:00 if no shift)
                $employee->loadMissing('shift');
                $shiftStartTime = $employee->shift?->start_time ?? '09:00:00';
                $cutoffTime = Carbon::createFromTimeString($shiftStartTime);
                $attendanceStatus = $now->greaterThan($cutoffTime) ? 'late' : 'present';

                $attendance->check_in_time = $now->toTimeString();
                $attendance->check_in_device_id = $cleanDeviceId;
                $attendance->check_in_mac = $this->normalizeMacAddress($cleanDeviceId);
                $attendance->verification_method = 'android_id';
                $attendance->status = $attendanceStatus;
                $attendance->save();

                Log::info("Attendance Webhook: Check-In recorded for Employee ID {$employee->id} ({$employee->full_name}) via Android ID {$cleanDeviceId}");
            }

            return response()->json([
                'code' => 1,
                'status' => 'success',
                'action' => 'sign_in',
                'message' => $isAlreadyCheckedIn 
                    ? "Employee {$employee->full_name} is already checked in for today at {$attendance->check_in_time}."
                    : "Check-in successful for {$employee->full_name} at {$now->format('h:i A')}.",
                'data' => [
                    'employee_id' => $employee->id,
                    'employee_code' => $employee->employee_code,
                    'employee_name' => $employee->full_name,
                    'android_id' => $employee->android_id,
                    'check_in_time' => $attendance->check_in_time,
                    'date' => $attendance->date,
                    'attendance_status' => $attendance->status,
                ]
            ], 200);
        }

        // 5. Process Status Code 2: Sign-Out / Check-Out
        if ($statusCode === 2) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            if (!$attendance) {
                // If no check-in record exists yet, create one marked as present
                $attendance = new Attendance([
                    'company_id' => $employee->company_id,
                    'employee_id' => $employee->id,
                    'date' => $today,
                    'status' => 'present',
                ]);
            }

            $attendance->check_out_time = $now->toTimeString();
            $attendance->check_out_device_id = $cleanDeviceId;
            $attendance->check_out_mac = $this->normalizeMacAddress($cleanDeviceId);
            $attendance->verification_method = 'android_id';
            $attendance->save();

            Log::info("Attendance Webhook: Check-Out recorded for Employee ID {$employee->id} ({$employee->full_name}) via Android ID {$cleanDeviceId}");

            return response()->json([
                'code' => 1,
                'status' => 'success',
                'action' => 'sign_out',
                'message' => "Check-out successful for {$employee->full_name} at {$now->format('h:i A')}.",
                'data' => [
                    'employee_id' => $employee->id,
                    'employee_code' => $employee->employee_code,
                    'employee_name' => $employee->full_name,
                    'android_id' => $employee->android_id,
                    'check_in_time' => $attendance->check_in_time,
                    'check_out_time' => $attendance->check_out_time,
                    'date' => $attendance->date,
                ]
            ], 200);
        }

        return response()->json([
            'code' => 0,
            'status' => 'error',
            'message' => 'Invalid status/action code provided. Expected 1 (Sign-In), 2 (Sign-Out), or 0 (Error).'
        ], 400);
    }

    /**
     * Parse raw status/action input into numeric code: 1 (Sign-In), 2 (Sign-Out), 0 (Error).
     */
    private function parseStatusCode(mixed $rawStatus): int
    {
        if (is_numeric($rawStatus)) {
            $val = (int) $rawStatus;
            if (in_array($val, [0, 1, 2], true)) {
                return $val;
            }
        }

        $str = strtolower(trim((string) $rawStatus));

        if (in_array($str, ['1', 'signin', 'sign-in', 'sign_in', 'checkin', 'check-in', 'check_in', 'login', 'connect'], true)) {
            return 1;
        }

        if (in_array($str, ['2', 'signout', 'sign-out', 'sign_out', 'checkout', 'check-out', 'check_out', 'logout', 'disconnect'], true)) {
            return 2;
        }

        return 0;
    }

    /**
     * Standardize MAC address string into standard AA:BB:CC:DD:EE:FF format (if MAC format is used).
     */
    private function normalizeMacAddress(string $mac): string
    {
        $hexOnly = preg_replace('/[^0-9A-Fa-f]/', '', $mac);
        if (strlen($hexOnly) === 12) {
            return strtoupper(implode(':', str_split($hexOnly, 2)));
        }
        return strtoupper(trim($mac));
    }
}
