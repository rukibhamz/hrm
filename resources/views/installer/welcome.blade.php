@extends('installer.layout')

@section('content')
<div class="text-center">
    <div class="mx-auto w-16 h-16 bg-brand-50 rounded-full flex items-center justify-center mb-6">
        <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>
    </div>
    
    <h2 class="text-xl font-bold text-gray-900 mb-3">Welcome to WhisperHRM</h2>
    <p class="text-gray-600 mb-8 leading-relaxed">
        Let's get your HR system running. This wizard will guide you through the setup process.
    </p>

    <div class="flex justify-center space-x-2 mb-8">
        <span class="w-2 h-2 rounded-full bg-brand-600"></span>
        <span class="w-2 h-2 rounded-full bg-gray-200"></span>
        <span class="w-2 h-2 rounded-full bg-gray-200"></span>
    </div>

    <a href="{{ route('install.requirements') }}" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-medium rounded-lg text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-600 transition-colors">
        Start Installation
    </a>
</div>
@endsection
