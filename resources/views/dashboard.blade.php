<x-app-layout>
    {{-- Page Header --}}
    <div class="sticky top-0 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700 px-4 py-3 z-10">
        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ __('Home') }}</h1>
    </div>

    {{-- Create Post Form --}}
    <div class="border-b border-gray-200 dark:border-gray-700 p-4">
        @include('posts.partials.create-post-form')
    </div>

    {{-- Posts Feed --}}
    <div>
        @foreach ($posts as $post)
            @include('posts.partials.post-card', ['post' => $post])
        @endforeach

        @if($posts->hasMorePages())
            <div class="p-4 text-center border-b border-gray-200 dark:border-gray-700">
                <a href="{{ $posts->nextPageUrl() }}" class="text-blue-500 hover:text-blue-600">
                    {{ __('Load more') }}
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
