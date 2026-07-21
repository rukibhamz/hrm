<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Apply for Leave') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 p-8">
                
                <form method="POST" action="{{ route('leave.store') }}" class="space-y-6">
                    @csrf

                    <!-- Leave Type -->
                    <div>
                        <label for="leave_type_id" class="block text-sm font-medium text-gray-700">Leave Type</label>
                        <select id="leave_type_id" name="leave_type_id" class="mt-1 block w-full py-3 px-4 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->days_allowed }} days/yr)</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('leave_type_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Start Date -->
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" class="mt-1 block w-full py-3 px-4 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                            <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                        </div>

                        <!-- End Date -->
                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" class="mt-1 block w-full py-3 px-4 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                            <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Reason -->
                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-700">Reason (Optional)</label>
                        <textarea id="reason" name="reason" rows="3" class="mt-1 block w-full py-3 px-4 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('reason') }}</textarea>
                        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4">
                        <a href="{{ route('leave.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
                        <button type="submit" class="bg-brand-600 text-white px-8 py-3 rounded-lg hover:bg-brand-700 transition shadow-lg shadow-brand-500/30">
                            Submit Request
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
