@extends('installer.layout')

@section('content')
<div class="text-center mb-8">
    <h2 class="text-xl font-bold text-gray-900">Database Setup</h2>
    <p class="text-gray-600 text-sm mt-1">Enter your MySQL details.</p>
</div>

<form action="{{ route('install.database.post') }}" method="POST">
    @csrf
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="db_host" class="block text-sm font-medium text-gray-700">Host</label>
                <input type="text" name="db_host" id="db_host" value="127.0.0.1" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
            </div>

            <div>
                <label for="db_port" class="block text-sm font-medium text-gray-700">Port</label>
                <input type="text" name="db_port" id="db_port" value="3306" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
            </div>
        </div>

        <div>
            <label for="db_database" class="block text-sm font-medium text-gray-700">Database Name</label>
            <input type="text" name="db_database" id="db_database" value="whisper_hrm" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
        </div>

        <div>
            <label for="db_username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="db_username" id="db_username" value="root" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
        </div>

        <div>
            <label for="db_password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="db_password" id="db_password" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-600 focus:ring-brand-600 sm:text-sm p-2.5 border">
        </div>
    </div>

    <div class="mt-8 flex justify-between items-center">
        <a href="{{ route('install.requirements') }}" class="text-gray-500 hover:text-gray-900 text-sm font-medium">
            Back
        </a>

        <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-brand-600 hover:bg-brand-700 transition-colors">
            Connect & Continue
        </button>
    </div>
</form>
@endsection
