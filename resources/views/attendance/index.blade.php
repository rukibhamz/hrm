<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Attendance') }}
            </h2>
            <a href="{{ route('attendance.report') }}" class="text-brand-600 hover:text-brand-800 font-medium text-sm">
                View Report &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-6 lg:px-8">
            
            <!-- Clock In/Out Section -->
            <div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Status Card -->
                <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100 p-8 flex flex-col items-center justify-center text-center">
                    <div class="mb-4">
                        <span class="text-gray-500 text-sm uppercase tracking-wider font-semibold">Today's Status</span>
                        <div class="mt-2 text-3xl font-bold text-gray-900">
                            {{ now()->format('l, d M Y') }}
                        </div>
                        <div class="text-brand-600 font-medium text-lg" x-data x-init="setInterval(() => $el.innerText = new Date().toLocaleTimeString(), 1000)">
                            {{ now()->format('H:i:s') }}
                        </div>
                    </div>

                    @if($todayLog && $todayLog->clock_out)
                        <div class="bg-green-50 text-green-700 px-6 py-3 rounded-full font-bold">
                            Completed for today
                        </div>
                    @elseif($todayLog)
                        <form action="{{ route('attendance.clockOut') }}" method="POST">
                            @csrf
                            <button type="submit" class="group relative flex justify-center py-4 px-8 border border-transparent text-lg font-medium rounded-full text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-lg shadow-red-500/30 transition-all hover:scale-105">
                                Clock Out
                            </button>
                        </form>
                        <div class="mt-4 text-sm text-gray-500">
                            Clocked in at <span class="font-bold">{{ $todayLog->clock_in->format('H:i A') }}</span>
                        </div>
                    @else
                        <form action="{{ route('attendance.clockIn') }}" method="POST">
                            @csrf
                            <button type="submit" class="group relative flex justify-center py-4 px-8 border border-transparent text-lg font-medium rounded-full text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 shadow-lg shadow-brand-500/30 transition-all hover:scale-105">
                                Clock In
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Summary Card (Placeholder for now) -->
                <div class="bg-gradient-to-br from-brand-600 to-brand-800 overflow-hidden shadow-lg rounded-2xl p-8 text-white relative">
                    <div class="relative z-10">
                        <h3 class="text-lg font-semibold opacity-90">Work Summary</h3>
                        <div class="mt-6 grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-3xl font-bold">08:00</div>
                                <div class="text-xs opacity-75 uppercase">Shift Start</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold">05:00</div>
                                <div class="text-xs opacity-75 uppercase">Shift End</div>
                            </div>
                        </div>
                    </div>
                    <!-- Decor -->
                    <div class="absolute right-0 bottom-0 -mr-8 -mb-8 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                </div>
            </div>

            <!-- Attendance History -->
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Recent Activity</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clock In</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clock Out</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($logs as $log)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                        {{ $log->date->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->clock_in ? $log->clock_in->format('H:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->clock_out ? $log->clock_out->format('H:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
