<div x-data="{
    startDate: @entangle('startDate'),
    endDate: @entangle('endDate'),
    get daysCount() {
        if (!this.startDate || !this.endDate) return 0;
        const start = new Date(this.startDate);
        const end = new Date(this.endDate);
        if (end < start) return 0;
        const diffTime = Math.abs(end - start);
        return Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    }
}">
    <form wire:submit="submit" class="space-y-4">
        
        @if (session()->has('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-ui.input label="Start Date" id="startDate" type="date" wire:model.live="startDate" error="startDate" />
            <x-ui.input label="End Date" id="endDate" type="date" wire:model.live="endDate" error="endDate" />
        </div>

        <div class="flex items-center text-sm text-gray-500">
            <span x-show="daysCount > 0">Requesting <strong class="text-portal" x-text="daysCount"></strong> day(s)</span>
        </div>

        <div x-data="{ chars: 0 }">
            <label for="reason" class="block text-sm font-medium leading-6 text-gray-900">Reason</label>
            <div class="mt-1">
                <textarea id="reason" wire:model="reason" x-on:input="chars = $event.target.value.length" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-portal sm:text-sm sm:leading-6"></textarea>
            </div>
            <div class="mt-1.5 flex justify-between items-center text-xs">
                <span class="text-gray-500">Maximum 300 characters.</span>
                <span :class="chars > 300 ? 'text-red-500 font-bold' : 'text-gray-400'" x-text="chars + ' / 300'"></span>
            </div>
            @error('reason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="pt-2 flex justify-end">
            <x-portal.button variant="primary" type="submit">Submit Request</x-portal.button>
        </div>
    </form>
</div>
