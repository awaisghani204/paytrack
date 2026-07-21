<div>
    <!-- HEADER ROW -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Payslips</h1>
        <p class="text-sm text-gray-500 mt-2 font-medium">View and download your monthly payroll records.</p>
    </div>

    @if (session()->has('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl relative text-sm mb-6 shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <x-portal.card class="!p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="text-xs text-gray-500 bg-gray-50/50 uppercase">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pay Period</th>
                            <th class="px-6 py-4 font-semibold">Net Pay</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100/50">
                        @forelse($payslips as $payslip)
                            <tr class="hover:bg-gray-50/30 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="font-bold text-gray-900 text-base">
                                        {{ \Carbon\Carbon::parse($payslip->payrollRun->period_start)->format('M j') }} - {{ \Carbon\Carbon::parse($payslip->payrollRun->period_end)->format('M j, Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500 font-medium mt-0.5">
                                        Generated {{ $payslip->created_at->format('M j, Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="font-extrabold text-gray-900 text-lg">Rs. {{ number_format($payslip->net_pay, 2) }}</span>
                                </td>
                                <td class="px-6 py-5">
                                    @if($payslip->pdf_path)
                                        <x-ui.badge color="green">Finalized</x-ui.badge>
                                    @else
                                        <x-ui.badge color="amber">Pending Generation</x-ui.badge>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right">
                                    @if($payslip->pdf_path)
                                        <x-portal.button variant="secondary" href="{{ route('payroll.payslip.show', $payslip->id) }}" target="_blank">
                                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            View Payslip
                                        </x-portal.button>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium italic">Not available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 font-medium">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                        No payslips available yet. Your payslips will appear here once payroll has been processed.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($payslips->hasPages())
                <div class="px-6 py-4 border-t border-gray-100/50 bg-gray-50/30">
                    {{ $payslips->links() }}
                </div>
            @endif
        </x-portal.card>
</div>
