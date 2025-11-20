<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Messages') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div x-data="{ search: '' }">
                        <!-- Search Input -->
                        <div class="mb-6">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input x-model="search" type="text" placeholder="{{ __('Search chats...') }}" class="w-full pl-11 pr-4 py-3 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 rounded-xl shadow-sm">
                            </div>
                        </div>

                        @if ($users->isEmpty())
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="mt-4 text-gray-500 dark:text-gray-400">{{ __('No conversations yet.') }}</p>
                            </div>
                        @else
                            <!-- Chat List -->
                            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($users as $user)
                                    <div class="py-3" x-show="search === '' || '{{ strtolower($user->name) }}'.includes(search.toLowerCase()) || '{{ strtolower($user->username) }}'.includes(search.toLowerCase())">
                                        <a href="{{ route('chat.show', $user) }}" class="flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-700 p-3 rounded-xl transition-colors group">
                                            <!-- User Avatar -->
                                            <div class="flex-shrink-0">
                                                @if ($user->avatar)
                                                    <img class="h-14 w-14 rounded-full object-cover ring-2 ring-transparent group-hover:ring-blue-500 transition-all" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}">
                                                @else
                                                    <div class="h-14 w-14 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-xl ring-2 ring-transparent group-hover:ring-blue-500 transition-all">
                                                        {{ substr($user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- User Info -->
                                            <div class="flex-1 min-w-0">
                                                <p class="text-base font-bold text-gray-900 dark:text-gray-100 truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                                    {{ $user->name }}
                                                </p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                    {{ '@' . $user->username }}
                                                </p>
                                            </div>

                                            <!-- Arrow Icon -->
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
