<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Approvals') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Pending Requests</h3>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">{{ $pendingRequests->count() }} Pending</span>
                </div>
                
                <div class="divide-y divide-gray-100">
                    @forelse($pendingRequests as $request)
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-gray-50 transition">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold">
                                    {{ substr($request->employee->user->name ?? 'U', 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-900">{{ $request->employee->user->name ?? 'Unknown Employee' }}</h4>
                                    <div class="text-sm text-gray-500 mt-1">
                                        Requested <span class="font-medium text-gray-900">{{ $request->days_count }} days</span> of 
                                        <span class="font-medium text-brand-600">{{ $request->leaveType->name }}</span>
                                    </div>
                                    <div class="text-xs text-gray-400 mt-1">
                                        {{ $request->start_date->format('M d') }} - {{ $request->end_date->format('M d, Y') }}
                                    </div>
                                    @if($request->reason)
                                        <p class="text-sm text-gray-600 mt-2 bg-gray-50 p-2 rounded border border-gray-200">
                                            "{{ $request->reason }}"
                                        </p>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <form action="{{ route('leave.approve', $request->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition shadow text-sm font-semibold">
                                        Approve
                                    </button>
                                </form>
                                
                                <form action="{{ route('leave.reject', $request->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    <!-- Simple Reject (Reason can be added later via modal) -->
                                    <input type="hidden" name="reason" value="Declined by Admin"> 
                                    <button type="submit" class="bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition text-sm font-semibold">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900">All caught up!</h3>
                            <p>No pending leave requests to review.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
