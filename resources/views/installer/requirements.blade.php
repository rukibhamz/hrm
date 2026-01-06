@extends('installer.layout')

@section('content')
<div class="text-center mb-6">
    <h2 class="text-xl font-bold text-gray-900">System Requirements</h2>
    <p class="text-gray-600 text-sm mt-1">Checking server compatibility.</p>
</div>

<div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden mb-8">
    <div class="divide-y divide-gray-200">
        @foreach ($requirements as $label => $met)
        <div class="px-5 py-3 flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
            @if ($met)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Pass
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    Fail
                </span>
            @endif
        </div>
        @endforeach
    </div>
</div>

<div class="flex justify-between items-center">
    <a href="{{ route('install.welcome') }}" class="text-gray-500 hover:text-gray-900 text-sm font-medium">
        Back
    </a>

    @if ($allMet)
        <a href="{{ route('install.database') }}" class="inline-flex justify-center items-center px-6 py-2.5 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition-colors">
            Next Section &rarr;
        </a>
    @else
        <button disabled class="inline-flex justify-center items-center px-6 py-2.5 bg-gray-300 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
            Fix Issues
        </button>
    @endif
</div>
@endsection
