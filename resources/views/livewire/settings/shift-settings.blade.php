<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-layout.settings-nav />

        <x-ui.card class="max-w-4xl">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Shifts</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Configure employee work shifts and timing windows (e.g. Shift A, Shift B).</p>
                </div>
            </div>

            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Add Shift Form -->
            <form wire:submit="addShift" class="mb-6 rounded-xl bg-gray-50/70 p-4 border border-gray-200/80">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">Shift Name</label>
                        <input type="text" id="name" wire:model="name" placeholder="e.g. Shift A" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4 py-2">
                        @error('name') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="startTime" class="block text-xs font-semibold text-gray-700 mb-1">Start Time</label>
                        <input type="time" id="startTime" wire:model="startTime" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4 py-2">
                        @error('startTime') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="endTime" class="block text-xs font-semibold text-gray-700 mb-1">End Time</label>
                        <input type="time" id="endTime" wire:model="endTime" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4 py-2">
                        @error('endTime') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 justify-center rounded-full border border-transparent bg-navy py-2 px-5 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 disabled:opacity-50 transition-colors" wire:loading.attr="disabled" wire:target="addShift">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Shift
                    </button>
                </div>
            </form>

            <!-- Shifts Table -->
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Shift Name</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Timing</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Target Duration</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Employees</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right text-sm font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($shifts as $shift)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                    @if($editingId === $shift->id)
                                        <input type="text" wire:model="editingName" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-3">
                                        @error('editingName') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                    @else
                                        <span class="font-bold text-gray-900">{{ $shift->name }}</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 font-medium">
                                    @if($editingId === $shift->id)
                                        <div class="flex items-center gap-2">
                                            <input type="time" wire:model="editingStartTime" class="rounded-lg border-gray-300 text-xs px-2 py-1">
                                            <span class="text-gray-400">to</span>
                                            <input type="time" wire:model="editingEndTime" class="rounded-lg border-gray-300 text-xs px-2 py-1">
                                        </div>
                                        @error('editingStartTime') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                        @error('editingEndTime') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 border border-blue-100">
                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $shift->formatted_timing }}
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $shift->working_hours }} hrs
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700">
                                        {{ $shift->employees_count }} assigned
                                    </span>
                                </td>

                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    @if($editingId === $shift->id)
                                        <button wire:click="saveEdit" class="text-green-600 hover:text-green-900 font-bold mr-3">Save</button>
                                        <button wire:click="cancelEdit" class="text-gray-600 hover:text-gray-900">Cancel</button>
                                    @else
                                        <button wire:click="startEdit({{ $shift->id }})" class="text-navy hover:text-navy-dark mr-4">Edit</button>
                                        
                                        @if($shift->employees_count > 0)
                                            <button type="button" disabled title="Cannot delete shift with assigned employees" class="text-gray-300 cursor-not-allowed">
                                                Delete
                                            </button>
                                        @else
                                            <button type="button" 
                                                    x-data 
                                                    @click="if(confirm('Are you sure you want to delete \'{{ $shift->name }}\'?')) { $wire.deleteShift({{ $shift->id }}) }" 
                                                    class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-sm text-gray-500">No shifts configured yet. Add your first shift above.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>
