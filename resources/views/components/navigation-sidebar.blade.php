{{-- Left Navigation Sidebar --}}
<nav class="fixed left-0 top-0 h-screen w-64 xl:w-72 border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex flex-col px-4 py-2" x-data="{ currentPage: '{{ request()->route()->getName() }}' }">
    {{-- Logo --}}
    <div class="py-3 mb-2">
        <a href="{{ route('dashboard') }}" @click.prevent="navigateTo('{{ route('dashboard') }}', 'dashboard')" class="flex items-center gap-2">
            <x-application-logo class="w-8 h-8 fill-blue-500" style="width: 2rem; height: 2rem;" />
        </a>
    </div>

    {{-- Navigation Links --}}
    <div class="flex-1 space-y-1">
        {{-- Home --}}
        <a href="{{ route('dashboard') }}" 
           @click.prevent="navigateTo('{{ route('dashboard') }}', 'dashboard')"
           :class="currentPage === 'dashboard' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span>{{ __('Home') }}</span>
        </a>

        {{-- Explore --}}
        <a href="{{ route('search.index') }}" 
           @click.prevent="navigateTo('{{ route('search.index') }}', 'search.index')"
           :class="currentPage === 'search.index' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <span>{{ __('Explore') }}</span>
        </a>

        {{-- Notifications --}}
        <a href="{{ route('notifications.index') }}" 
           @click.prevent="navigateTo('{{ route('notifications.index') }}', 'notifications.index')"
           :class="currentPage === 'notifications.index' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors relative">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span>{{ __('Notifications') }}</span>
            @if(auth()->user()->notifications()->whereNull('read_at')->count() > 0)
                <span class="absolute top-2 left-8 w-2 h-2 bg-blue-500 rounded-full"></span>
            @endif
        </a>

        {{-- Messages --}}
        <a href="{{ route('chat.index') }}" 
           @click.prevent="navigateTo('{{ route('chat.index') }}', 'chat.index')"
           :class="currentPage === 'chat.index' || currentPage === 'chat.show' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span>{{ __('Messages') }}</span>
        </a>

        {{-- Bookmarks --}}
        <a href="{{ route('bookmarks.index') }}" 
           @click.prevent="navigateTo('{{ route('bookmarks.index') }}', 'bookmarks.index')"
           :class="currentPage === 'bookmarks.index' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
            </svg>
            <span>{{ __('Bookmarks') }}</span>
        </a>

        {{-- Profile --}}
        <a href="{{ route('profile.show', auth()->user()->username) }}" 
           @click.prevent="navigateTo('{{ route('profile.show', auth()->user()->username) }}', 'profile.show')"
           :class="currentPage === 'profile.show' ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
           class="flex items-center gap-4 px-4 py-3 rounded-full font-semibold text-lg transition-colors">
            <svg class="w-7 h-7" style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>{{ __('Profile') }}</span>
        </a>

        {{-- Tweet Button --}}
        <button onclick="document.getElementById('post-content-input')?.focus()" class="w-full mt-4 bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-full transition-colors text-lg">
            {{ __('Tweet') }}
        </button>
    </div>

    {{-- User Menu --}}
    <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4" x-data="{ open: false }">
        <button @click="open = !open" class="w-full flex items-center gap-3 p-3 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            @if(auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            @endif
            <div class="flex-1 text-left">
                <p class="font-semibold text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">@{{ auth()->user()->username }}</p>
            </div>
            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path>
            </svg>
        </button>

        {{-- Dropdown Menu --}}
        <div x-show="open" @click.away="open = false" class="absolute bottom-20 left-4 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-2" style="display: none;">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                {{ __('Settings') }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    {{ __('Logout') }}
                </button>
            </form>
        </div>
    </div>
</nav>

<script>
function navigateTo(url, routeName) {
    Alpine.store('spa').navigate(url, routeName);
}
</script>
