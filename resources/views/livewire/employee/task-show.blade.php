<div>
    <div>
        <!-- HEADER -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $assignment->task->title }}</h1>
                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                    <span class="font-medium bg-gray-100 px-2.5 py-1 rounded-md">Assigned {{ $assignment->created_at->format('M j, Y') }}</span>
                    @if($assignment->task->due_date)
                        <span class="font-medium {{ $assignment->task->due_date->isPast() && !$assignment->isCompleted() ? 'bg-orange-50 text-orange-700' : 'bg-gray-100 text-gray-700' }} px-2.5 py-1 rounded-md">
                            Due {{ $assignment->task->due_date->format('M j, Y') }}
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold border {{ $assignment->task->difficultyBadgeClasses() }}">
                        {{ $assignment->task->difficultyLabel() }}
                    </span>
                </div>
            </div>
            <a href="{{ route('employee.tasks') }}" class="text-sm font-medium text-gray-500 hover:text-portal transition-colors">
                ← Back to Projects
            </a>
        </div>

        @if (session()->has('error'))
            <div class="mb-4 bg-red-50 text-red-700 px-4 py-3 rounded-xl text-sm border border-red-100">
                {{ session('error') }}
            </div>
        @endif
        @if (session()->has('success'))
            <div class="mb-4 bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl text-sm border border-emerald-100 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Left: Task Info & Brief -->
            <div class="xl:col-span-2 space-y-6">
                <x-portal.card>
                    <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-portal" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                        Description
                    </h3>

                    @if($assignment->task->description)
                        <div x-data="{ expanded: false }" class="relative">
                            <div :class="expanded ? 'max-h-none' : 'max-h-56 overflow-y-auto custom-scrollbar'" 
                                 class="prose prose-sm prose-portal max-w-none text-gray-700 bg-gray-50/70 p-4 rounded-xl border border-gray-100 break-words leading-relaxed">
                                {!! nl2br(e($assignment->task->description)) !!}
                            </div>

                            @if(strlen($assignment->task->description) > 250)
                                <button type="button" 
                                        @click="expanded = !expanded" 
                                        class="mt-2 text-xs font-semibold text-portal hover:opacity-80 inline-flex items-center gap-1 focus:outline-none transition-colors">
                                    <span x-text="expanded ? 'Show Less ↑' : 'Read Full Description ↓'"></span>
                                </button>
                            @endif
                        </div>
                    @else
                        <p class="text-sm text-gray-500 italic bg-gray-50/50 p-4 rounded-xl border border-gray-100">No description provided for this task.</p>
                    @endif

                    @if($assignment->task->briefFiles->count() > 0)
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900 mb-4">Brief Attachments</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($assignment->task->briefFiles as $file)
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-200 hover:border-portal/30 transition-colors">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shrink-0 text-portal shadow-sm">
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
                                        <a href="{{ route('task-files.download', $file->id) }}" target="_blank" class="p-1.5 text-gray-400 hover:text-portal hover:bg-white rounded-lg transition-colors shrink-0 shadow-sm" title="Download">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </x-portal.card>
            </div>

            <!-- Right: Task Status & Submission -->
            <div class="xl:col-span-1 space-y-6">
                <x-portal.card class="h-full flex flex-col">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-gray-900">Task Status</h2>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $assignment->statusBadgeClasses() }}">
                            {{ $assignment->statusLabel() }}
                        </span>
                    </div>

                    {{-- 1. STATE: NOT STARTED --}}
                    @if($assignment->isNotStarted())
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 text-center space-y-4 my-auto">
                            <div class="w-12 h-12 rounded-full bg-slate-200/70 text-slate-600 flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900">Ready to begin?</h3>
                                <p class="text-xs text-gray-500 mt-1">Click Start Task when you are ready to begin working. HR will be notified of your start time.</p>
                            </div>
                            <button type="button" wire:click="startTask" wire:loading.attr="disabled" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-3 rounded-xl shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                <svg wire:loading wire:target="startTask" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <svg wire:loading.remove wire:target="startTask" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                Start Task
                            </button>
                        </div>

                    {{-- 2. STATE: IN PROGRESS --}}
                    @elseif($assignment->isInProgress())
                        <div class="space-y-5">
                            <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-3.5 flex items-center justify-between text-xs text-blue-900 font-medium">
                                <span class="flex items-center gap-2">
                                    <span class="relative flex h-2.5 w-2.5">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-blue-500"></span>
                                    </span>
                                    In Progress
                                </span>
                                <span class="text-blue-700">Started {{ $assignment->started_at?->format('M j, g:i A') }}</span>
                            </div>

                            <form wire:submit.prevent="submitWork" class="flex flex-col flex-grow space-y-5">
                                <!-- Upload Zone -->
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700">Attach Deliverables</label>
                                    <div x-data="{ isDropping: false }" 
                                         class="relative w-full rounded-2xl border-2 border-dashed transition-colors flex flex-col items-center justify-center p-6 text-center"
                                         :class="isDropping ? 'border-portal bg-portal-tint/20' : 'border-gray-300 bg-gray-50 hover:bg-gray-100'"
                                         @dragover.prevent="isDropping = true"
                                         @dragleave.prevent="isDropping = false"
                                         @drop.prevent="isDropping = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change'))">
                                        
                                        <input type="file" wire:model="files" x-ref="fileInput" class="absolute inset-0 z-50 w-full h-full opacity-0 cursor-pointer" multiple accept="*/*">
                                        
                                        <div class="w-10 h-10 mb-2 rounded-full bg-portal-tint/50 flex items-center justify-center text-portal">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                            </svg>
                                        </div>
                                        <p class="text-xs font-medium text-gray-900">Click or drag & drop</p>
                                    </div>
                                    @error('files') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    @error('files.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    
                                    <div wire:loading wire:target="files" class="w-full mt-2">
                                        <div class="flex items-center gap-2 text-xs text-gray-600 font-medium">
                                            <svg class="animate-spin h-3 w-3 text-portal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            Uploading...
                                        </div>
                                    </div>

                                    @if(count($files) > 0)
                                        <div class="mt-3 space-y-2">
                                            @foreach($files as $index => $file)
                                                <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-gray-200 shadow-sm">
                                                    <div class="flex items-center gap-2 min-w-0">
                                                        <div class="min-w-0">
                                                            <p class="text-xs font-medium text-gray-900 truncate">{{ $file->getClientOriginalName() }}</p>
                                                        </div>
                                                    </div>
                                                    <button type="button" wire:click="removeFile({{ $index }})" class="p-1 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded transition-colors shrink-0">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="employeeNote">Add a Note (Optional)</label>
                                    <textarea id="employeeNote" wire:model="employeeNote" rows="3" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-portal focus:ring-portal sm:text-sm transition-colors" placeholder="Any comments about your submission?"></textarea>
                                    @error('employeeNote') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div class="pt-3">
                                    <x-portal.button variant="primary" type="submit" class="w-full justify-center bg-amber-600 hover:bg-amber-700 border-amber-600" wire:loading.attr="disabled" wire:target="submitWork">
                                        <svg wire:loading wire:target="submitWork" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Send for Review
                                    </x-portal.button>
                                </div>
                            </form>
                        </div>

                    {{-- 3. STATE: IN REVIEW / COMPLETED --}}
                    @else
                        <div class="space-y-6">
                            <div class="space-y-2">
                                @if($assignment->started_at)
                                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs flex justify-between">
                                        <span class="text-gray-500">Started:</span>
                                        <span class="font-semibold text-gray-800">{{ $assignment->started_at->format('M j, Y \a\t g:i A') }}</span>
                                    </div>
                                @endif
                                @if($assignment->submitted_at)
                                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs flex justify-between">
                                        <span class="text-gray-500">Submitted for Review:</span>
                                        <span class="font-semibold text-gray-800">{{ $assignment->submitted_at->format('M j, Y \a\t g:i A') }}</span>
                                    </div>
                                @endif
                                @if($assignment->completed_at)
                                    <div class="bg-emerald-50 rounded-xl p-3 border border-emerald-200 text-xs flex justify-between text-emerald-900">
                                        <span class="font-medium">Marked Completed:</span>
                                        <span class="font-bold text-emerald-700">{{ $assignment->completed_at->format('M j, Y \a\t g:i A') }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($assignment->isCompleted())
                                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center gap-3 text-emerald-900">
                                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold">✓</div>
                                    <p class="text-xs font-medium">This task has been approved and marked completed by HR.</p>
                                </div>
                            @elseif($assignment->isInReview())
                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center gap-3 text-amber-900">
                                    <div class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0 font-bold">⏳</div>
                                    <p class="text-xs font-medium">Your work has been sent for review. HR will inspect your deliverables.</p>
                                </div>
                            @endif

                            @if($assignment->employee_note)
                                <div>
                                    <h3 class="text-sm font-bold text-gray-700 mb-2">Your Note</h3>
                                    <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-xl border border-gray-100 italic">"{{ $assignment->employee_note }}"</p>
                                </div>
                            @endif

                            @if($assignment->submissionFiles->count() > 0)
                                <div>
                                    <h3 class="text-sm font-bold text-gray-700 mb-3">Submitted Files</h3>
                                    <div class="space-y-2">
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
                                                <a href="{{ route('task-files.download', $file->id) }}" target="_blank" class="p-1 text-gray-400 hover:text-portal hover:bg-gray-50 rounded transition-colors shrink-0" title="Download">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </x-portal.card>
            </div>
        </div>
    </div>
</div>
