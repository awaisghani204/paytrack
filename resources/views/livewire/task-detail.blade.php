<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Task Details</h1>
            <p class="text-sm text-gray-500 mt-1">Review task information and assignee submissions.</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-gray-500 hover:text-navy transition-colors">
            ← Back to Tasks
        </a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left: Task Info & Brief -->
        <div class="xl:col-span-1 space-y-6">
            <x-ui.card>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-navy">{{ $task->title }}</h2>
                    <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                        <span class="font-medium bg-gray-100 px-2 py-1 rounded-md">Created {{ $task->created_at->format('M j, Y') }}</span>
                        @if($task->due_date)
                            <span class="font-medium {{ $task->due_date->isPast() ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700' }} px-2 py-1 rounded-md">
                                Due {{ $task->due_date->format('M j, Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($task->description)
                    <div class="prose prose-sm prose-navy max-w-none text-gray-700 bg-gray-50 p-4 rounded-xl border border-gray-100">
                        {!! nl2br(e($task->description)) !!}
                    </div>
                @endif

                @if($task->briefFiles->count() > 0)
                    <div class="mt-6 border-t border-gray-100 pt-5">
                        <h3 class="text-sm font-bold text-navy mb-3">Brief Attachments</h3>
                        <div class="space-y-2">
                            @foreach($task->briefFiles as $file)
                                <div class="flex items-center justify-between p-3 rounded-xl bg-white border border-gray-100 shadow-sm hover:border-navy/20 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0 text-blue-600">
                                            @if($file->isPdfOrImage())
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate" title="{{ $file->original_filename }}">{{ $file->original_filename }}</p>
                                            <p class="text-xs text-gray-500">{{ round($file->size_bytes / 1024, 1) }} KB</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('task-files.download', $file->id) }}" target="_blank" class="p-1.5 text-gray-400 hover:text-navy hover:bg-blue-50 rounded-lg transition-colors shrink-0" title="Download">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </x-ui.card>
        </div>

        <!-- Right: Assignees & Submissions -->
        <div class="xl:col-span-2 space-y-6">
            <x-ui.card>
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-navy">Assignees & Submissions</h2>
                    <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-medium">
                        {{ $task->assignments->where('status', 'submitted')->count() }} / {{ $task->assignments->count() }} Submitted
                    </span>
                </div>

                <!-- TODO: Approve/Request Revision actions for submitted work are a natural next enhancement, not built in this task — currently HR can only VIEW submissions, not action them beyond that. -->

                <div class="space-y-4">
                    @foreach($task->assignments as $assignment)
                        <div class="border border-gray-100 rounded-2xl p-5 {{ $assignment->isLocked() ? 'bg-green-50/10 border-green-100/50' : 'bg-white' }}">
                            <div class="flex items-start justify-between sm:items-center flex-col sm:flex-row gap-4 mb-4">
                                <div class="flex items-center gap-4">
                                    <x-ui.avatar :name="$assignment->employee->full_name ?? 'Unknown'" :url="$assignment->employee->profile_photo_url ?? null" size="md" />
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $assignment->employee->full_name ?? 'Unknown Employee' }}</p>
                                        <p class="text-xs text-gray-500">{{ $assignment->employee->department->name ?? 'No Department' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    @if($assignment->isLocked())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Submitted
                                        </span>
                                        <span class="text-[10px] text-gray-500">{{ $assignment->submitted_at->format('M j, g:i A') }}</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Pending
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($assignment->isLocked())
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 mt-2">
                                    @if($assignment->employee_note)
                                        <div class="mb-4">
                                            <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Employee Note</h4>
                                            <p class="text-sm text-gray-700 italic bg-white p-3 rounded-lg border border-gray-100">"{{ $assignment->employee_note }}"</p>
                                        </div>
                                    @endif

                                    @if($assignment->submissionFiles->count() > 0)
                                        <div>
                                            <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Submitted Files</h4>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                @foreach($assignment->submissionFiles as $file)
                                                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-white border border-gray-200 shadow-sm">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <div class="text-green-600">
                                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="text-xs font-medium text-gray-900 truncate" title="{{ $file->original_filename }}">{{ $file->original_filename }}</p>
                                                            </div>
                                                        </div>
                                                        <a href="{{ route('task-files.download', $file->id) }}" target="_blank" class="p-1 text-gray-400 hover:text-navy hover:bg-gray-50 rounded transition-colors shrink-0" title="Download">
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500 italic">No files attached to this submission.</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
