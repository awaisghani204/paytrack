<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-layout.settings-nav />

        <x-ui.card class="max-w-5xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Salary Components</h3>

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

            <!-- Add Salary Component Form -->
            <form wire:submit="addComponent" class="mb-6">
                <div class="flex gap-3 items-end">
                    <div class="flex-1 max-w-sm">
                        <label for="newComponentName" class="sr-only">Component Name</label>
                        <input type="text" id="newComponentName" wire:model="newComponentName" placeholder="New Component Name" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4">
                    </div>
                    <div class="w-48">
                        <label for="newComponentType" class="sr-only">Type</label>
                        <select id="newComponentType" wire:model="newComponentType" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-4">
                            <option value="earning">Earning</option>
                            <option value="deduction">Deduction</option>
                        </select>
                    </div>
                    <button type="submit" class="inline-flex justify-center rounded-full border border-transparent bg-navy py-2 px-5 text-sm font-medium text-white shadow-sm hover:bg-navy-dark focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2 disabled:opacity-50 transition-colors" wire:loading.attr="disabled" wire:target="addComponent">
                        Add Component
                    </button>
                </div>
                
                @if($newComponentType === 'deduction')
                    <p class="mt-2 text-sm text-amber-600">Note: Deduction-type components are not yet applied to payroll calculations — this is a planned future enhancement.</p>
                @endif
                
                @error('newComponentName') <span class="block text-sm text-red-600 mt-2">{{ $message }}</span> @enderror
                @error('newComponentType') <span class="block text-sm text-red-600 mt-2">{{ $message }}</span> @enderror
            </form>

            <!-- Salary Components Table -->
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Component Name</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right text-sm font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($salaryComponents as $component)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
                                    @if($editingId === $component->id)
                                        <div class="flex flex-col gap-1">
                                            <input type="text" wire:model="editingName" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-3">
                                            @error('editingName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                                        </div>
                                    @else
                                        <span class="font-medium text-gray-900">{{ $component->name }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    @if($editingId === $component->id)
                                        <select wire:model="editingType" class="block w-full rounded-full border-gray-300 shadow-sm focus:border-navy focus:ring-navy sm:text-sm px-3">
                                            <option value="earning">Earning</option>
                                            <option value="deduction">Deduction</option>
                                        </select>
                                        @if($editingType === 'deduction')
                                            <p class="text-xs text-amber-600 mt-1">Not applied to payroll yet.</p>
                                        @endif
                                        @error('editingType') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                    @else
                                        @if($component->type === 'earning')
                                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Earning</span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Deduction</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 align-top">
                                    @if($editingId === $component->id)
                                        <button wire:click="saveEdit" class="text-green-600 hover:text-green-900 mr-3">Save</button>
                                        <button wire:click="cancelEdit" class="text-gray-600 hover:text-gray-900">Cancel</button>
                                    @else
                                        <button wire:click="startEdit({{ $component->id }})" class="text-navy hover:text-navy-dark mr-4">Edit</button>
                                        
                                        <button type="button" 
                                                x-data 
                                                @click="if(confirm('Are you sure you want to delete \'{{ $component->name }}\'?')) { $wire.deleteComponent({{ $component->id }}) }" 
                                                class="text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-sm text-gray-500">No salary components configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>
