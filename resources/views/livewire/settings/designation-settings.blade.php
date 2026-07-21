<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-layout.settings-nav />

        <x-ui.card class="max-w-4xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Designations</h3>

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

            <!-- Add Designation Form -->
            <form wire:submit="addDesignation" class="mb-6 flex gap-3 items-end">
                <div class="flex-1 max-w-sm">
                    <label for="newDesignationTitle" class="sr-only">Designation Title</label>
                    <input type="text" id="newDesignationTitle" wire:model="newDesignationTitle" placeholder="New Designation Title" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4">
                </div>
                <button type="submit" class="inline-flex justify-center rounded-full border border-transparent bg-navy py-2 px-5 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 disabled:opacity-50 transition-colors" wire:loading.attr="disabled" wire:target="addDesignation">
                    Add Designation
                </button>
            </form>
            @error('newDesignationTitle') <span class="block text-sm text-red-600 mb-4">{{ $message }}</span> @enderror

            <!-- Designations Table -->
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Designation Title</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Employees</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right text-sm font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($designations as $designation)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                    @if($editingId === $designation->id)
                                        <div class="flex items-center gap-2">
                                            <input type="text" wire:model="editingTitle" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-3">
                                        </div>
                                        @error('editingTitle') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                    @else
                                        <span class="font-medium text-gray-900">{{ $designation->title }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $designation->employees_count }}
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    @if($editingId === $designation->id)
                                        <button wire:click="saveEdit" class="text-green-600 hover:text-green-900 mr-3">Save</button>
                                        <button wire:click="cancelEdit" class="text-gray-600 hover:text-gray-900">Cancel</button>
                                    @else
                                        <button wire:click="startEdit({{ $designation->id }})" class="text-navy hover:text-navy-dark mr-4">Edit</button>
                                        
                                        @if($designation->employees_count > 0)
                                            <button type="button" disabled title="Cannot delete designation with assigned employees" class="text-gray-300 cursor-not-allowed">
                                                Delete
                                            </button>
                                        @else
                                            <button type="button" 
                                                    x-data 
                                                    @click="if(confirm('Are you sure you want to delete \'{{ $designation->title }}\'?')) { $wire.deleteDesignation({{ $designation->id }}) }" 
                                                    class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-sm text-gray-500">No designations configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>
