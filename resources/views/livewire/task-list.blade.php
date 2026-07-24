<div>
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy">Task & Project Management</h1>
            <p class="text-sm text-gray-500 mt-1">Assign tasks to employees, monitor progress, and review submitted deliverables.</p>
        </div>
        <a wire:navigate href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Create New Task
        </a>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl text-sm font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <x-ui.card>
        <!-- Top Toolbar: Search -->
        <div class="mb-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="w-full sm:w-72 relative">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search tasks by title..."
                    class="w-full rounded-full border border-gray-300 bg-white px-4 py-2 pl-10 text-sm text-gray-900 placeholder:text-gray-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                />
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
        </div>

        <!-- Tasks Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Title</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Assigned To</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Due Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Difficulty Level</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status Overview</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap" x-data="{ editing: false, title: '{{ addslashes($task->title) }}' }">
                                <div x-show="!editing" class="flex items-center gap-2 group">
                                    <span class="text-sm font-bold text-gray-900 cursor-pointer hover:text-navy" @click="editing = true" title="Click to edit title on the spot">
                                        {{ $task->title }}
                                    </span>
                                    <button type="button" @click="editing = true" class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-navy transition-opacity" title="Edit title">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                    </button>
                                </div>
                                <div x-show="editing" class="flex items-center gap-1.5" x-cloak>
                                    <input type="text" x-model="title" 
                                           @keydown.enter="editing = false; $wire.updateTitle({{ $task->id }}, title)"
                                           @keydown.escape="editing = false"
                                           class="text-sm font-semibold rounded-lg border-gray-300 py-1 px-2.5 focus:ring-navy focus:border-navy shadow-sm w-48" />
                                    <button type="button" @click="editing = false; $wire.updateTitle({{ $task->id }}, title)" class="p-1 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Save">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                    <button type="button" @click="editing = false; title = '{{ addslashes($task->title) }}'" class="p-1 text-gray-400 hover:bg-gray-100 rounded-lg transition-colors" title="Cancel">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">Created {{ $task->created_at->format('M j, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 relative" x-data="{ open: false, search: '' }">
                                <!-- Trigger: Asana / Linear style Avatar Stack & Add Button -->
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @forelse($task->assignments as $assignment)
                                        <div class="relative group" title="{{ $assignment->employee->full_name ?? 'Unknown' }}">
                                            <div class="inline-flex items-center gap-1.5 pl-1 pr-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100/80 text-gray-800 border border-gray-200/80 shadow-sm hover:bg-gray-200/80 hover:border-gray-300 transition-all cursor-pointer"
                                                 @click="open = !open">
                                                <x-ui.avatar :name="$assignment->employee->full_name ?? 'Unknown'" :src="$assignment->employee->profile_photo_url ?? null" size="xs" />
                                                <span class="max-w-[85px] truncate text-[12px] font-medium text-gray-800">{{ $assignment->employee->full_name ?? 'Unknown' }}</span>
                                            </div>
                                            <!-- Quick remove cross button on badge hover -->
                                            <button type="button" 
                                                    wire:click="unassignEmployee({{ $assignment->id }})" 
                                                    wire:confirm="Remove {{ $assignment->employee->full_name ?? 'this employee' }} from task?" 
                                                    class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-red-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 hover:scale-110 shadow transition-all z-10"
                                                    title="Remove assignee">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                            </button>
                                        </div>
                                    @empty
                                        <button type="button" @click="open = !open" class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-navy italic font-medium transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                                            Unassigned
                                        </button>
                                    @endforelse

                                    <!-- + Assign Button -->
                                    <button type="button" 
                                            @click="open = !open" 
                                            class="w-7 h-7 rounded-full border-2 border-dashed border-gray-300 hover:border-navy bg-white hover:bg-navy/5 text-gray-400 hover:text-navy flex items-center justify-center transition-all shadow-xs cursor-pointer shrink-0" 
                                            title="Add or Edit Assignees">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    </button>
                                </div>

                                <!-- Asana-Style Floating Assignee Popover -->
                                <div x-show="open" 
                                     @click.outside="open = false"
                                     x-transition:enter="transition ease-out duration-150 transform"
                                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-100 transform"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                     class="absolute left-4 top-full mt-2 w-72 bg-white rounded-2xl shadow-2xl border border-gray-100 p-3.5 z-50 text-left"
                                     x-cloak>
                                    
                                    <!-- Header -->
                                    <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100">
                                        <span class="text-xs font-bold uppercase tracking-wider text-navy">Manage Assignees</span>
                                        <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 rounded-lg p-0.5">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </div>

                                    <!-- Search input -->
                                    <div class="relative mb-3">
                                        <input type="text" 
                                               x-model="search" 
                                               placeholder="Search employee..." 
                                               class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/70 pl-8 pr-3 py-1.5 focus:bg-white focus:border-navy focus:ring-1 focus:ring-navy focus:outline-none transition-all" />
                                        <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                    </div>

                                    <!-- Current Assignees List -->
                                    @if($task->assignments->count() > 0)
                                        <div class="mb-3">
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1.5">Assigned ({{ $task->assignments->count() }})</span>
                                            <div class="space-y-1">
                                                @foreach($task->assignments as $assignment)
                                                    <div class="flex items-center justify-between p-1.5 rounded-xl hover:bg-gray-50 transition-colors group">
                                                        <div class="flex items-center gap-2.5 min-w-0">
                                                            <x-ui.avatar :name="$assignment->employee->full_name ?? 'Unknown'" :src="$assignment->employee->profile_photo_url ?? null" size="xs" />
                                                            <div class="min-w-0">
                                                                <p class="text-xs font-semibold text-gray-900 truncate">{{ $assignment->employee->full_name ?? 'Unknown' }}</p>
                                                                <p class="text-[10px] text-gray-400 truncate">{{ $assignment->employee->department->name ?? 'No Department' }}</p>
                                                            </div>
                                                        </div>
                                                        <button type="button" 
                                                                wire:click="unassignEmployee({{ $assignment->id }})" 
                                                                class="text-xs font-medium text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-2 py-0.5 rounded-lg transition-colors shrink-0"
                                                                title="Unassign employee">
                                                            Remove ✕
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Unassigned Employees List -->
                                    <div>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1.5">Available Employees</span>
                                        <div class="max-h-48 overflow-y-auto custom-scrollbar space-y-1 pr-1">
                                            @php
                                                $assignedIds = $task->assignments->pluck('employee_id')->toArray();
                                            @endphp
                                            @foreach($employees as $emp)
                                                @if(!in_array($emp->id, $assignedIds))
                                                    <button type="button"
                                                            wire:click="assignEmployee({{ $task->id }}, {{ $emp->id }})"
                                                            x-show="search === '' || '{{ strtolower(addslashes($emp->full_name)) }}'.includes(search.toLowerCase()) || '{{ strtolower(addslashes($emp->department->name ?? '')) }}'.includes(search.toLowerCase())"
                                                            class="w-full flex items-center justify-between p-1.5 rounded-xl hover:bg-blue-50/60 transition-colors text-left group cursor-pointer">
                                                        <div class="flex items-center gap-2.5 min-w-0">
                                                            <x-ui.avatar :name="$emp->full_name" :src="$emp->profile_photo_url" size="xs" />
                                                            <div class="min-w-0">
                                                                <p class="text-xs font-semibold text-gray-800 group-hover:text-navy truncate">{{ $emp->full_name }}</p>
                                                                <p class="text-[10px] text-gray-400 truncate">{{ $emp->department->name ?? 'No Department' }}</p>
                                                            </div>
                                                        </div>
                                                        <span class="text-xs text-navy font-semibold opacity-0 group-hover:opacity-100 transition-opacity bg-navy/10 px-2 py-0.5 rounded-lg">+ Add</span>
                                                    </button>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($task->due_date)
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium {{ $task->due_date->isPast() && $task->completed_count < $task->assignments_count ? 'bg-red-50 text-red-700' : 'bg-gray-50 text-gray-600' }}">
                                        {{ $task->due_date->format('M j, Y') }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No due date</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <!-- Editable difficulty badge on the spot -->
                                <div class="relative inline-flex items-center">
                                    <select wire:change="updateDifficulty({{ $task->id }}, $event.target.value)"
                                            class="text-xs font-bold px-2.5 py-1 rounded-md border appearance-none bg-none [background-image:none] pr-6 cursor-pointer transition-colors focus:ring-1 focus:ring-navy focus:outline-none {{ $task->difficultyBadgeClasses() }}"
                                            title="Click to edit difficulty level on the spot">
                                        <option value="easy" @selected(($task->difficulty ?? 'medium') === 'easy') class="bg-white text-gray-900">Easy</option>
                                        <option value="medium" @selected(($task->difficulty ?? 'medium') === 'medium') class="bg-white text-gray-900">Medium</option>
                                        <option value="hard" @selected(($task->difficulty ?? 'medium') === 'hard') class="bg-white text-gray-900">Hard</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-1.5 text-current opacity-60">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-full max-w-[200px] space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                        @if($task->completed_count > 0)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold" title="Completed">
                                                ✓ {{ $task->completed_count }} Done
                                            </span>
                                        @endif
                                        @if($task->in_review_count > 0)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold" title="In Review">
                                                ⏳ {{ $task->in_review_count }} Review
                                            </span>
                                        @endif
                                        @if($task->in_progress_count > 0)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-semibold" title="In Progress">
                                                ▶ {{ $task->in_progress_count }} Progress
                                            </span>
                                        @endif
                                        @if($task->not_started_count > 0)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold" title="Not Started">
                                                {{ $task->not_started_count }} Not Started
                                            </span>
                                        @endif
                                    </div>

                                    @php
                                        $total = max(1, $task->assignments_count);
                                        $completedPct = round(($task->completed_count / $total) * 100);
                                        $reviewPct    = round(($task->in_review_count / $total) * 100);
                                        $progressPct  = round(($task->in_progress_count / $total) * 100);
                                        $notStartedPct = max(0, 100 - ($completedPct + $reviewPct + $progressPct));
                                    @endphp
                                    <div class="overflow-hidden h-2 flex rounded-full bg-slate-100">
                                        @if($completedPct > 0)
                                            <div style="width: {{ $completedPct }}%" class="bg-emerald-500 h-full"></div>
                                        @endif
                                        @if($reviewPct > 0)
                                            <div style="width: {{ $reviewPct }}%" class="bg-amber-500 h-full"></div>
                                        @endif
                                        @if($progressPct > 0)
                                            <div style="width: {{ $progressPct }}%" class="bg-blue-500 h-full"></div>
                                        @endif
                                        @if($notStartedPct > 0)
                                            <div style="width: {{ $notStartedPct }}%" class="bg-slate-300 h-full"></div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- View Details Icon Button -->
                                    <a wire:navigate 
                                       href="{{ route('tasks.detail', $task->id) }}" 
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-navy/5 text-navy transition-colors hover:bg-navy hover:text-white"
                                       title="View Details">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </a>
                                    <!-- Delete Task Icon Button -->
                                    <button type="button"
                                            wire:click="deleteTask({{ $task->id }})"
                                            wire:confirm="Are you sure you want to delete this task? It will automatically be removed from all assigned employees' portals."
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition-colors hover:bg-rose-600 hover:text-white"
                                            title="Delete Task">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 font-medium">
                                No tasks found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    </x-ui.card>
</div>
