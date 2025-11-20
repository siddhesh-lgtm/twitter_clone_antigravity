<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bookmarks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">
                @forelse ($bookmarks as $bookmark)
                    @php 
                        $post = $bookmark;
                        // Manually set is_bookmarked to true since it's in bookmarks list
                        $post->is_bookmarked = true; 
                    @endphp
                    @include('posts.partials.post-card', ['post' => $post])
                @empty
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-500 dark:text-gray-400">
                        {{ __('No bookmarks yet.') }}
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $bookmarks->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
