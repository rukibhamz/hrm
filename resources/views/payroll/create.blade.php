<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Run Payroll') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 p-8">
                
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900">Generate Monthly Payroll</h3>
                    <p class="text-gray-500 text-sm mt-1">This will calculate salaries for all eligible employees based on their salary structure and attendance for the selected month.</p>
                </div>

                <form method="POST" action="{{ route('payroll.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="month" class="block text-sm font-medium text-gray-700">Select Month</label>
                        <input type="month" id="month" name="month" class="mt-1 block w-full py-3 px-4 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        <x-input-error :messages="$errors->get('month')" class="mt-2" />
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex gap-3 text-blue-700 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p>Currently, the calculation assumes <strong>Net Salary = (Total CTC / Days in Month) * Payable Days</strong>. Payable Days includes Present Days + Approved Leaves.</p>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4">
                        <a href="{{ route('payroll.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
                        <button type="submit" class="bg-brand-600 text-white px-8 py-3 rounded-lg hover:bg-brand-700 transition shadow-lg shadow-brand-500/30">
                            Generate Payroll
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
