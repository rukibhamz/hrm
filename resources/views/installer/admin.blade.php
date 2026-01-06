@extends('installer.layout')

@section('content')
<div class="text-center mb-8">
    <h2 class="text-xl font-bold text-gray-900">Admin Account</h2>
    <p class="text-gray-600 text-sm mt-1">Create your super administrator.</p>
</div>

<form action="{{ route('install.admin.post') }}" method="POST">
    @csrf
    <div class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" name="email" id="email" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-between items-center">
        <a href="{{ route('install.database') }}" class="text-gray-500 hover:text-gray-900 text-sm font-medium">
            Back
        </a>

        <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition-colors">
            Finish Installation
        </button>
    </div>
</form>
@endsection
