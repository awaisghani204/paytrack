<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Task Details</h1>
            <p class="text-sm text-gray-500 mt-1">Review task information, employee status, and deliverables.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-gray-500 hover:text-navy transition-colors">
                ← Back to Tasks
            </a>
            <button type="button"
                    wire:click="deleteTask"
                    wire:confirm="Are you sure you want to delete this entire task? This will remove it from all assigned employees' portals as well."
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1.5 rounded-full transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                Delete Task
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl text-sm font-medium shadow-sm flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left: Task Info & Brief -->
        <div class="xl:col-span-1 space-y-6">
            <x-ui.card>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-navy">{{ $task->title }}</h2>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                        <span class="font-medium bg-gray-100 px-2.5 py-1 rounded-md">Created {{ $task->created_at->format('M j, Y') }}</span>
                        @if($task->due_date)
                            <span class="font-medium {{ $task->due_date->isPast() ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700' }} px-2.5 py-1 rounded-md">
                                Due {{ $task->due_date->format('M j, Y') }}
                            </span>
                        @endif

                        <div class="inline-flex items-center gap-1.5">
                            <span class="font-semibold text-gray-500">Difficulty:</span>
                            <div class="relative inline-flex items-center">
                                <select wire:change="updateDifficulty($event.target.value)"
                                        class="text-xs font-bold px-2.5 py-1 rounded-md border appearance-none bg-none [background-image:none] pr-6 cursor-pointer transition-colors focus:ring-1 focus:ring-navy focus:outline-none {{ $task->difficultyBadgeClasses() }}"
                                        title="Click to change difficulty level on the spot">
                                    <option value="easy" @selected(($task->difficulty ?? 'medium') === 'easy') class="bg-white text-gray-900">Easy</option>
                                    <option value="medium" @selected(($task->difficulty ?? 'medium') === 'medium') class="bg-white text-gray-900">Medium</option>
                                    <option value="hard" @selected(($task->difficulty ?? 'medium') === 'hard') class="bg-white text-gray-900">Hard</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-1.5 text-current opacity-60">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($task->description)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-bold text-navy mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                            Description
                        </h3>

                        <div x-data="{ expanded: false }" class="relative">
                            <div :class="expanded ? 'max-h-none' : 'max-h-48 overflow-y-auto custom-scrollbar'" 
                                 class="prose prose-sm prose-navy max-w-none text-gray-700 bg-gray-50/80 p-4 rounded-xl border border-gray-100 break-words leading-relaxed">
                                {!! nl2br(e($task->description)) !!}
                            </div>

                            @if(strlen($task->description) > 250)
                                <button type="button" 
                                        @click="expanded = !expanded" 
                                        class="mt-2 text-xs font-semibold text-navy hover:text-navy/80 inline-flex items-center gap-1 focus:outline-none transition-colors">
                                    <span x-text="expanded ? 'Show Less ↑' : 'Read Full Description ↓'"></span>
                                </button>
                            @endif
                        </div>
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
                    <h2 class="text-lg font-bold text-navy">Assignees & Status</h2>
                    <div class="flex items-center gap-2">
                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 py-1 px-3 rounded-full text-xs font-semibold">
                            {{ $task->assignments->where('status', 'completed')->count() }} / {{ $task->assignments->count() }} Completed
                        </span>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach($task->assignments as $assignment)
                        <div class="border rounded-2xl p-5 {{ $assignment->isCompleted() ? 'bg-emerald-50/20 border-emerald-200' : ($assignment->isInReview() ? 'bg-amber-50/20 border-amber-200' : 'bg-white border-gray-100') }}">
                            <div class="flex items-start justify-between sm:items-center flex-col sm:flex-row gap-4 mb-4">
                                <div class="flex items-center gap-4">
                                    <x-ui.avatar :name="$assignment->employee->full_name ?? 'Unknown'" :src="$assignment->employee->profile_photo_url ?? null" size="md" />
                                    <div>
                                        <p class="text-sm font-bold text-gray-900">{{ $assignment->employee->full_name ?? 'Unknown Employee' }}</p>
                                        <p class="text-xs text-gray-500">{{ $assignment->employee->department->name ?? 'No Department' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1.5">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $assignment->statusBadgeClasses() }}">
                                        {{ $assignment->statusLabel() }}
                                    </span>
                                    
                                    <div class="text-[11px] text-gray-500 text-right space-y-0.5">
                                        @if($assignment->started_at)
                                            <div><span class="text-gray-400">Started:</span> {{ $assignment->started_at->format('M j, g:i A') }}</div>
                                        @endif
                                        @if($assignment->submitted_at)
                                            <div><span class="text-gray-400">Submitted:</span> {{ $assignment->submitted_at->format('M j, g:i A') }}</div>
                                        @endif
                                        @if($assignment->completed_at)
                                            <div class="text-emerald-700 font-medium"><span class="text-emerald-600">Completed:</span> {{ $assignment->completed_at->format('M j, g:i A') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Actions for HR on Submitted/In Review deliverables --}}
                            @if($assignment->isInReview())
                                <div class="mt-4 pt-4 border-t border-amber-200/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <span class="text-xs text-amber-800 font-medium flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Deliverables submitted for review
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" wire:click="requestRevision({{ $assignment->id }})" wire:loading.attr="disabled" class="text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1.5 rounded-lg transition-colors">
                                            ↺ Request Revision
                                        </button>
                                        <button type="button" wire:click="markCompleted({{ $assignment->id }})" wire:loading.attr="disabled" class="text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-3.5 py-1.5 rounded-lg transition-colors shadow-sm">
                                            ✓ Mark Completed
                                        </button>
                                    </div>
                                </div>
                            @elseif($assignment->isCompleted())
                                <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    Task completed & verified by HR
                                </div>
                            @endif

                            @if($assignment->employee_note || $assignment->submissionFiles->count() > 0)
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 mt-3">
                                    @if($assignment->employee_note)
                                        <div class="mb-3">
                                            <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Employee Note</h4>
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
                                    @endif
                                </div>
                            @endif

                            <!-- Client Feedback / Review Section (HR Only) -->
                            <div class="mt-4 pt-4 border-t border-gray-100" x-data="{ editingReview: {{ $assignment->client_review ? 'false' : 'true' }}, review: '{{ $assignment->client_review ?? 'successful' }}', note: '{{ addslashes($assignment->client_review_note ?? '') }}' }">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-purple-900 flex items-center gap-1.5">
                                        <span>💬 Client Review & Feedback</span>
                                        <span class="text-[10px] text-purple-700 bg-purple-100 font-bold px-2 py-0.5 rounded-full">Performance Factor</span>
                                    </h4>
                                    @if($assignment->client_review)
                                        <button type="button" @click="editingReview = !editingReview" class="text-xs text-purple-700 hover:underline font-semibold">
                                            <span x-text="editingReview ? 'Cancel' : 'Edit Review'"></span>
                                        </button>
                                    @endif
                                </div>

                                <!-- Saved View -->
                                <div x-show="!editingReview" class="bg-purple-50/60 border border-purple-100 p-3.5 rounded-xl flex items-start justify-between gap-3">
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-extrabold border {{ $assignment->clientReviewBadgeClasses() }}">
                                            {{ $assignment->clientReviewLabel() }}
                                        </span>
                                        @if($assignment->client_review_note)
                                            <p class="text-xs text-gray-700 mt-2 italic bg-white/80 p-2 rounded-lg border border-purple-100">
                                                "{{ $assignment->client_review_note }}"
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-purple-600 font-medium shrink-0">
                                        {{ $assignment->client_reviewed_at ? $assignment->client_reviewed_at->format('M j, Y') : '' }}
                                    </div>
                                </div>

                                <!-- Form View -->
                                <div x-show="editingReview" class="bg-purple-50/40 border border-purple-200/80 p-3.5 rounded-xl space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Client Feedback Level</label>
                                            <select x-model="review" class="w-full text-xs font-bold rounded-lg border-purple-300 focus:ring-purple-500 focus:border-purple-500 bg-white">
                                                <option value="excellent">⭐⭐⭐⭐⭐ Excellent (100% Score)</option>
                                                <option value="successful">⭐⭐⭐⭐ Successful (80% Score)</option>
                                                <option value="satisfactory">⭐⭐⭐ Satisfactory (60% Score)</option>
                                                <option value="needs_improvement">⭐⭐ Needs Improvement (35% Score)</option>
                                                <option value="rejected">⭐ Rejected (10% Score)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Client Note / Feedback (Optional)</label>
                                            <input type="text" x-model="note" placeholder="e.g. Loved the design, delivered ahead of schedule" class="w-full text-xs rounded-lg border-purple-300 focus:ring-purple-500 focus:border-purple-500 bg-white" />
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <button type="button" @click="$wire.setClientReview({{ $assignment->id }}, review, note); editingReview = false" class="text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 px-3.5 py-1.5 rounded-lg shadow-sm transition-colors">
                                            Save Client Review
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
