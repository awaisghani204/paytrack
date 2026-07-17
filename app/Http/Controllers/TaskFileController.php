<?php

namespace App\Http\Controllers;

use App\Models\TaskFile;
use App\Models\TaskAssignment;
use Illuminate\Support\Facades\Storage;

class TaskFileController extends Controller
{
    public function download(TaskFile $taskFile)
    {
        $user = auth()->user();
        
        $authorized = false;
        
        if ($user->hasRole(['admin', 'hr_manager'])) {
            $authorized = $taskFile->company_id === $user->company_id;
        } elseif ($user->hasRole('employee') && $user->employee) {
            if ($taskFile->type === 'brief') {
                $authorized = TaskAssignment::where('task_id', $taskFile->task_id)
                    ->where('employee_id', $user->employee->id)->exists();
            } elseif ($taskFile->type === 'submission') {
                $authorized = $taskFile->assignment 
                    && $taskFile->assignment->employee_id === $user->employee->id;
            }
        }
        
        if (!$authorized) {
            abort(403);
        }
        
        // Force download for all files as requested by user
        $disposition = 'attachment';
        
        return Storage::disk('local')->response(
            $taskFile->stored_path, 
            $taskFile->original_filename,
            ['Content-Disposition' => "{$disposition}; filename=\"{$taskFile->original_filename}\""]
        );
    }
}
