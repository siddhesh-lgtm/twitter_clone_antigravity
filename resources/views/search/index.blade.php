<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Search') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Search Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                <form method="get" action="{{ route('search.index') }}">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" name="q" value="{{ $query ?? '' }}" class="w-full pl-11 pr-4 py-3 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-blue-500 dark:focus:border-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 rounded-xl" placeholder="{{ __('Search posts or users...') }}" autofocus>
                    </div>
                    <button type="submit" class="hidden">{{ __('Search') }}</button>
                </form>
            </div>

            @if (isset($query))
                <!-- Users Results -->
                @if ($users->isNotEmpty())
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                {{ __('People') }}
                            </h3>
                            <div class="space-y-3">
                                @foreach ($users as $user)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-900/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-900 transition-colors group">
                                        <a href="{{ route('profile.show', $user->username) }}" class="flex items-center gap-3 flex-1 min-w-0">
                                            <!-- User Avatar -->
                                            <div class="flex-shrink-0">
                                                @if ($user->avatar)
                                                    <img class="h-12 w-12 rounded-full object-cover ring-2 ring-transparent group-hover:ring-blue-500 transition-all" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}">
                                                @else
                                                    <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-lg ring-2 ring-transparent group-hover:ring-blue-500 transition-all">
                                                        {{ substr($user->name, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- User Info -->
                                            <div class="flex-1 min-w-0">
                                                <p class="font-bold text-gray-900 dark:text-gray-100 truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $user->name }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ '@' . $user->username }}</p>
                                            </div>
                                        </a>
                                        
                                        <!-- Follow Button -->
                                        <form method="POST" action="{{ route('users.follow', $user) }}" class="flex-shrink-0">
                                            @csrf
                                            @if (Auth::user()->followings->contains($user))
                                                <button type="submit" class="px-4 py-2 rounded-full border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold text-sm hover:border-red-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                                    {{ __('Unfollow') }}
                                                </button>
                                            @else
                                                <button type="submit" class="px-4 py-2 rounded-full bg-blue-500 hover:bg-blue-600 text-white font-semibold text-sm transition-colors">
                                                    {{ __('Follow') }}
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Posts Results -->
                @if ($posts->isNotEmpty())
                    <div>
                        <div class="px-2 mb-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                                {{ __('Posts') }}
                            </h3>
                        </div>
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl">
                            @foreach ($posts as $post)
                                @include('posts.partials.post-card', ['post' => $post])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($users->isEmpty() && $posts->isEmpty())
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-12">
                        <div class="text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">{{ __('No results found.') }}</p>
                            <p class="mt-2 text-gray-400 dark:text-gray-500 text-sm">{{ __('Try searching for something else') }}</p>
                        </div>
                    </div>
                @endif
            @else
                <!-- Initial State -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-12">
                    <div class="text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">{{ __('Search for users and posts') }}</p>
                        <p class="mt-2 text-gray-400 dark:text-gray-500 text-sm">{{ __('Enter a query above to get started') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
