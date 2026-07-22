<div>
    <div>
        <!-- HEADER -->
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">My Projects ✨</h1>
                <p class="text-gray-500 text-sm mt-1">View your assigned tasks, start work, and submit deliverables.</p>
            </div>
        </div>

        @if (session()->has('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @if (session()->has('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($assignments as $assignment)
                <a href="{{ route('employee.tasks.show', $assignment->id) }}" class="block group">
                    <x-portal.card class="h-full hover:shadow-lg transition-all duration-300 border-2 border-transparent hover:border-portal-tint/30 flex flex-col">
                        <div class="mb-3 flex items-start justify-between gap-4">
                            <h2 class="text-lg font-bold text-gray-900 group-hover:text-portal transition-colors line-clamp-2">
                                {{ $assignment->task->title }}
                            </h2>
                            <div class="shrink-0">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold border {{ $assignment->statusBadgeClasses() }}">
                                    {{ $assignment->statusLabel() }}
                                </span>
                            </div>
                        </div>

                        @if($assignment->task->description)
                            <div class="mb-4">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block mb-1">Description</span>
                                <p class="text-xs text-gray-600 line-clamp-2" title="{{ $assignment->task->description }}">
                                    {{ \Illuminate\Support\Str::limit($assignment->task->description, 90, '...') }}
                                </p>
                            </div>
                        @endif

                        <div class="mt-auto space-y-3">
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <span>Assigned {{ $assignment->created_at->format('M j, Y') }}</span>
                            </div>

                            @if($assignment->started_at)
                                <div class="flex items-center gap-2 text-xs text-blue-600 font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span>Started {{ $assignment->started_at->format('M j, g:i A') }}</span>
                                </div>
                            @endif
                            
                            <div class="flex items-center justify-between gap-2">
                                @if($assignment->task->due_date)
                                    <div class="flex items-center gap-2 text-sm font-medium {{ $assignment->task->due_date->isPast() && !$assignment->isCompleted() ? 'text-orange-600 bg-orange-50 px-2 py-1 rounded-md -ml-2' : 'text-gray-700' }}">
                                        <svg class="w-4 h-4 {{ $assignment->task->due_date->isPast() && !$assignment->isCompleted() ? 'text-orange-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>Due {{ $assignment->task->due_date->format('M j, Y') }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <span>No deadline set</span>
                                    </div>
                                @endif

                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold border {{ $assignment->task->difficultyBadgeClasses() }}">
                                    {{ $assignment->task->difficultyLabel() }}
                                </span>
                            </div>
                        </div>
                    </x-portal.card>
                </a>
            @empty
                <div class="md:col-span-2 xl:col-span-3">
                    <x-portal.card>
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <div class="w-16 h-16 bg-portal-tint rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-portal" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">No tasks assigned yet</h3>
                            <p class="text-gray-500 max-w-sm">When HR assigns you a new task or project, it will appear here.</p>
                        </div>
                    </x-portal.card>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $assignments->links() }}
        </div>
    </div>
</div>
