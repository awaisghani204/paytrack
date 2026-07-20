<x-app-layout>
    <x-slot:title>Employee Attendance Detail</x-slot:title>

    <livewire:employee-attendance-detail :employeeId="$employeeId ?? request()->route('employeeId')" />
</x-app-layout>
