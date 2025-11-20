<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 dark:text-gray-400 text-sm uppercase font-bold">{{ __('Total Users') }}</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['users'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 dark:text-gray-400 text-sm uppercase font-bold">{{ __('Total Posts') }}</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['posts'] }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 dark:text-gray-400 text-sm uppercase font-bold">{{ __('Pending Reports') }}</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['reports'] }}</div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('admin.users.index') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ __('User Management') }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('View, delete, and manage users.') }}</div>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ __('Report Management') }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Review and resolve content reports.') }}</div>
                </a>
                <a href="{{ route('admin.logs.index') }}" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ __('Activity Logs') }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('View admin activity history.') }}</div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
