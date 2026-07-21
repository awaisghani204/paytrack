<div>
    <!-- Header -->
    <div class="mb-6 sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Projects & Tasks</h1>
            <p class="text-sm text-gray-500 mt-1">Manage assigned tasks and monitor completion progress.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center justify-center rounded-full border border-transparent bg-navy px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-navy-light focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 transition-all">
                <svg class="mr-2 -ml-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Assign New Task
            </a>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl text-sm border border-emerald-100 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Toolbar -->
    <div class="mb-6 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="relative w-full sm:w-96">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search tasks..." class="pl-10 block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm">
        </div>
    </div>

    <!-- Table -->
    <x-ui.card class="overflow-hidden !p-0">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Title</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Assigned To</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Due Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Progress</th>
                        <th scope="col" class="relative px-6 py-4">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($tasks as $task)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $task->title }}</div>
                                <div class="text-xs text-gray-500 mt-1">Created {{ $task->created_at->format('M j, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex -space-x-2 overflow-hidden">
                                    @php $displayAssignees = $task->assignments->take(3); @endphp
                                    @foreach($displayAssignees as $assignment)
                                        <div class="inline-block h-8 w-8 rounded-full ring-2 ring-white bg-gray-100 object-cover" title="{{ $assignment->employee->full_name ?? 'Unknown' }}">
                                            @if($assignment->employee && $assignment->employee->profile_photo_url)
                                                <img class="h-full w-full rounded-full object-cover" src="{{ $assignment->employee->profile_photo_url }}" alt="">
                                            @else
                                                <div class="h-full w-full rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xs font-bold">
                                                    {{ substr($assignment->employee->full_name ?? 'U', 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if($task->assignments_count > 3)
                                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-full ring-2 ring-white bg-gray-50 text-xs font-medium text-gray-500">
                                            +{{ $task->assignments_count - 3 }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($task->due_date)
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium {{ $task->due_date->isPast() && $task->submitted_count < $task->assignments_count ? 'bg-red-50 text-red-700' : 'bg-gray-50 text-gray-600' }}">
                                        {{ $task->due_date->format('M j, Y') }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">No due date</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-full max-w-[150px]">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-semibold text-gray-700">{{ $task->submitted_count }} of {{ $task->assignments_count }}</span>
                                        <span class="text-gray-500">submitted</span>
                                    </div>
                                    <div class="overflow-hidden h-2 text-xs flex rounded-full bg-gray-100">
                                        @php
                                            $percent = $task->assignments_count > 0 ? round(($task->submitted_count / $task->assignments_count) * 100) : 0;
                                        @endphp
                                        <div style="width: {{ $percent }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center {{ $percent == 100 ? 'bg-green-500' : 'bg-navy' }} transition-all duration-500"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('tasks.detail', $task->id) }}" class="text-navy hover:text-navy-light bg-blue-50/50 hover:bg-blue-50 p-2 rounded-lg transition-colors inline-block" title="View Details">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                                    </svg>
                                    No tasks found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t border-gray-100 p-4">
            {{ $tasks->links() }}
        </div>
    </x-ui.card>
</div>
