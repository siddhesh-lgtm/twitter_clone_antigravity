<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Profile Header -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
                        <div class="flex items-center mb-4 md:mb-0">
                            <div class="flex-shrink-0 mr-4" x-data="{ open: false }">
                                <button @click="open = true" class="focus:outline-none">
                                    @if ($user->avatar)
                                        <img class="h-24 w-24 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700 hover:opacity-75 transition" src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}">
                                    @else
                                        <div class="h-24 w-24 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-3xl border-4 border-gray-200 dark:border-gray-700 hover:opacity-75 transition">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </button>

                                <!-- Modal -->
                                <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75" style="display: none;">
                                    <div @click.away="open = false" class="relative max-w-3xl max-h-full p-4">
                                        <button @click="open = false" class="absolute top-0 right-0 m-4 text-white hover:text-gray-300 focus:outline-none">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                        @if ($user->avatar)
                                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="max-w-full max-h-screen rounded-lg shadow-xl">
                                        @else
                                            <div class="w-64 h-64 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-6xl mx-auto">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                                <p class="text-gray-500 dark:text-gray-400">@ {{ $user->username }}</p>
                                @if($user->bio)
                                    <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $user->bio }}</p>
                                @endif
                                <div class="flex space-x-4 mt-3 text-sm text-gray-600 dark:text-gray-400">
                                    <div><span class="font-bold text-gray-900 dark:text-gray-100">{{ $user->followings()->count() }}</span> {{ __('Following') }}</div>
                                    <div><span class="font-bold text-gray-900 dark:text-gray-100">{{ $user->followers()->count() }}</span> {{ __('Followers') }}</div>
                                    <div><span class="font-bold text-gray-900 dark:text-gray-100">{{ $user->posts()->count() }}</span> {{ __('Posts') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            @if(auth()->id() !== $user->id)
                                <form method="POST" action="{{ route('users.follow', $user) }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 rounded-md font-semibold text-sm transition ease-in-out duration-150 {{ auth()->user()->followings->contains($user->id) ? 'bg-gray-200 text-gray-800 hover:bg-gray-300' : 'bg-black text-white hover:bg-gray-800 dark:bg-white dark:text-black dark:hover:bg-gray-200' }}">
                                        {{ auth()->user()->followings->contains($user->id) ? __('Unfollow') : __('Follow') }}
                                    </button>
                                </form>
                                <a href="{{ route('chat.show', $user) }}" class="px-4 py-2 bg-blue-500 text-white rounded-md font-semibold text-sm hover:bg-blue-600 transition ease-in-out duration-150">
                                    {{ __('Message') }}
                                </a>
                                <form method="POST" action="{{ route('users.block', $user) }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-red-100 text-red-600 rounded-md font-semibold text-sm hover:bg-red-200 transition ease-in-out duration-150" onclick="return confirm('{{ __('Are you sure you want to block this user?') }}')">
                                        {{ auth()->user()->blockedUsers->contains($user->id) ? __('Unblock') : __('Block') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md font-semibold text-sm hover:bg-gray-300 transition ease-in-out duration-150">
                                    {{ __('Edit Profile') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Posts -->
            <div class="space-y-6">
                @forelse ($posts as $post)
                    @include('posts.partials.post-card')
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        {{ __("This user hasn't posted anything yet.") }}
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
