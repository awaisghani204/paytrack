<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Create New Task</h1>
            <p class="text-sm text-gray-500 mt-1">Assign a new task to one or more employees.</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-gray-500 hover:text-navy transition-colors">
            ← Back to Tasks
        </a>
    </div>

    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 text-red-700 px-4 py-3 rounded-xl text-sm border border-red-100">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Left Column: Task Details -->
            <div class="xl:col-span-2 space-y-6">
                <x-ui.card>
                    <div class="space-y-5">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="title">Task Title</label>
                            <x-ui.input id="title" wire:model="title" name="title" placeholder="e.g. Quarterly Performance Review Prep" />
                            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="description">Description / Brief (Optional)</label>
                            <textarea id="description" wire:model="description" rows="4" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm transition-colors" placeholder="Provide instructions or context..."></textarea>
                            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="dueDate">Due Date (Optional)</label>
                                <x-ui.input type="date" id="dueDate" wire:model="dueDate" name="dueDate" />
                                @error('dueDate') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-gray-700" for="difficulty">Difficulty Level</label>
                                <select id="difficulty" wire:model="difficulty" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm transition-colors">
                                    <option value="easy">Easy</option>
                                    <option value="medium">Medium</option>
                                    <option value="hard">Hard</option>
                                </select>
                                @error('difficulty') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                <!-- File Attachments (Brief Files) -->
                <x-ui.card>
                    <div class="mb-4">
                        <h3 class="text-sm font-bold text-navy">Brief Attachments</h3>
                        <p class="text-xs text-gray-500 mt-1">Upload reference files for this task (max 25MB each).</p>
                    </div>

                    <div x-data="{ isDropping: false }" 
                         class="relative w-full rounded-2xl border-2 border-dashed transition-colors flex flex-col items-center justify-center p-8 text-center"
                         :class="isDropping ? 'border-navy bg-blue-50/50' : 'border-gray-300 bg-gray-50 hover:bg-gray-100'"
                         @dragover.prevent="isDropping = true"
                         @dragleave.prevent="isDropping = false"
                         @drop.prevent="isDropping = false; $refs.fileInput.files = $event.dataTransfer.files; $refs.fileInput.dispatchEvent(new Event('change'))">
                        
                        <input type="file" wire:model="files" x-ref="fileInput" class="absolute inset-0 z-50 w-full h-full opacity-0 cursor-pointer" multiple accept="*/*">
                        
                        <div class="w-12 h-12 mb-3 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Click to upload or drag and drop</p>
                        <p class="text-xs text-gray-500 mt-1">Any file type (except executables)</p>
                    </div>
                    
                    @error('files') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('files.*') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror

                    <!-- Upload Progress -->
                    <div wire:loading wire:target="files" class="w-full mt-4">
                        <div class="flex items-center gap-3 text-sm text-gray-600 font-medium">
                            <svg class="animate-spin h-4 w-4 text-navy" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Uploading files...
                        </div>
                    </div>

                    <!-- Selected Files Preview -->
                    @if(count($files) > 0)
                        <div class="mt-5 space-y-3">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Selected Files ({{ count($files) }})</h4>
                            @foreach($files as $index => $file)
                                <div class="flex items-center justify-between p-3 rounded-xl bg-white border border-gray-100 shadow-sm">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center shrink-0 text-gray-400">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $file->getClientOriginalName() }}</p>
                                            <p class="text-xs text-gray-500">{{ round($file->getSize() / 1024, 1) }} KB</p>
                                        </div>
                                    </div>
                                    <button type="button" wire:click="removeFile({{ $index }})" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-ui.card>
            </div>

            <!-- Right Column: Assignees -->
            <div class="space-y-6">
                <x-ui.card class="h-full flex flex-col">
                    <div class="mb-4">
                        <h3 class="text-sm font-bold text-navy flex items-center justify-between">
                            Assign To
                            <span class="bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-medium">{{ count($selectedEmployeeIds) }} Selected</span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-1 mb-4">Select employees who should receive this task.</p>
                        
                        <div x-data="{ search: '' }">
                            <div class="relative mb-3">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                                <input type="text" x-model="search" placeholder="Search employees..." class="pl-9 block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-xs">
                            </div>

                            <div class="max-h-[400px] overflow-y-auto custom-scrollbar -mx-2 px-2 space-y-1">
                                @foreach($employees as $employee)
                                    <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors border border-transparent has-[:checked]:border-navy/20 has-[:checked]:bg-blue-50/30"
                                           x-show="search === '' || '{{ strtolower($employee->full_name) }}'.includes(search.toLowerCase()) || '{{ strtolower($employee->department->name ?? '') }}'.includes(search.toLowerCase())">
                                        <div class="flex items-center h-5 shrink-0">
                                            <input type="checkbox" wire:model.live="selectedEmployeeIds" value="{{ $employee->id }}" class="h-4 w-4 rounded border-gray-300 text-navy focus:ring-navy">
                                        </div>
                                        <div class="shrink-0">
                                            <x-ui.avatar :name="$employee->full_name" :src="$employee->profile_photo_url" size="sm" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900 truncate">{{ $employee->full_name }}</p>
                                            <p class="text-[10px] text-gray-500 truncate">{{ $employee->department->name ?? 'No Department' }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @error('selectedEmployeeIds') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </x-ui.card>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3 pt-6 border-t border-gray-200">
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 transition-all">
                Cancel
            </a>
            <x-ui.button variant="primary" type="submit" width="w-auto" wire:loading.attr="disabled" wire:target="save">
                <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                Assign Task
            </x-ui.button>
        </div>
    </form>
</div>
