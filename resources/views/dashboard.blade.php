<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight tracking-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-2xl border border-gray-100">
                <div class="p-8 text-gray-900">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Welcome Back!</h3>
                    <p class="text-gray-500">You're logged in and ready to manage your workforce.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
