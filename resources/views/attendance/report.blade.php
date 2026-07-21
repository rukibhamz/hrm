<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance Report') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 p-6">
                <!-- Filters (Placeholder) -->
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900">Monthly Overview</h3>
                    <div class="flex gap-2">
                        <input type="month" class="rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 py-2 px-3" value="{{ now()->format('Y-m') }}">
                        <button class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700 transition">Filter</button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <div class="text-sm font-medium text-blue-600 uppercase">Present Days</div>
                        <div class="text-2xl font-bold text-blue-900 mt-1">{{ $presentCount ?? 0 }}</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-xl border border-red-100">
                        <div class="text-sm font-medium text-red-600 uppercase">Absent Days</div>
                        <div class="text-2xl font-bold text-red-900 mt-1">{{ $absentCount ?? 0 }}</div>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-100">
                        <div class="text-sm font-medium text-yellow-600 uppercase">Late Arrivals</div>
                        <div class="text-2xl font-bold text-yellow-900 mt-1">{{ $lateCount ?? 0 }}</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-xl border border-purple-100">
                        <div class="text-sm font-medium text-purple-600 uppercase">Total Hours</div>
                        <div class="text-2xl font-bold text-purple-900 mt-1">{{ $totalHours ?? '00:00' }}</div>
                    </div>
                </div>

                <!-- Detailed Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @if($isAdmin ?? false)
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clock In</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clock Out</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Work Hours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($logs as $log)
                                <tr>
                                    @if($isAdmin ?? false)
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $log->employee->user->name ?? 'Unknown' }}
                                        </td>
                                    @endif
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                        {{ $log->date->format('M d, Y') }}
                                        <div class="text-xs text-gray-500">{{ $log->date->format('l') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->clock_in ? $log->clock_in->format('H:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->clock_out ? $log->clock_out->format('H:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                        @if($log->clock_in && $log->clock_out)
                                            {{ $log->clock_in->diff($log->clock_out)->format('%H:%I') }} hrs
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $log->status === 'present' ? 'bg-green-100 text-green-800' : ($log->status === 'late' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No attendance records found for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
