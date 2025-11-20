<article class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors" x-data="{ commentOpen: false }">
    <div class="flex gap-3">
        <!-- Avatar -->
        <div class="flex-shrink-0">
            <a href="{{ route('profile.show', $post->user->username) }}">
                @if ($post->user->avatar)
                    <img class="h-12 w-12 rounded-full object-cover" src="{{ Storage::url($post->user->avatar) }}" alt="{{ $post->user->name }}">
                @else
                    <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($post->user->name, 0, 1) }}
                    </div>
                @endif
            </a>
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 flex-wrap">
                    <a href="{{ route('profile.show', $post->user->username) }}" class="font-bold text-gray-900 dark:text-gray-100 hover:underline">{{ $post->user->name }}</a>
                    <span class="text-gray-500 dark:text-gray-400">@{{ $post->user->username }}</span>
                    <span class="text-gray-500 dark:text-gray-400">·</span>
                    <span class="text-gray-500 dark:text-gray-400 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                    @if($post->visibility === 'followers')
                        <span class="ml-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 px-2 py-0.5 rounded-full">{{ __('Followers only') }}</span>
                    @endif
                </div>
                
                @if (auth()->id() === $post->user_id || auth()->user()->isAdmin())
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = ! open" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-full p-2 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 z-10" style="display: none;">
                            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                                @csrf
                                @method('delete')
                                <button type="submit" class="block w-full text-left px-4 py-3 text-sm font-medium text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl" onclick="return confirm('{{ __('Are you sure?') }}')">
                                    {{ __('Delete') }}
                                </button>
                            </form>
                            @if(auth()->id() !== $post->user_id)
                                <button @click="open = false; $dispatch('open-report-modal', { type: 'post', id: {{ $post->id }} })" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl">
                                    {{ __('Report') }}
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Post Content -->
            <div class="mt-2 text-gray-900 dark:text-gray-100 text-[15px] leading-normal">
                {!! $post->rendered_content !!}
            </div>

    @if ($post->media->isNotEmpty())
        <div class="mt-3 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
            @foreach ($post->media as $media)
                @if ($media->file_type === 'image')
                    <img src="{{ asset('storage/' . $media->file_path) }}" alt="Post image" class="w-full object-cover max-h-[500px]" loading="lazy">
                @elseif ($media->file_type === 'video')
                    <video controls class="w-full max-h-[500px]">
                        <source src="{{ asset('storage/' . $media->file_path) }}" type="{{ Storage::mimeType('public/' . $media->file_path) }}">
                        {{ __('Your browser does not support the video tag.') }}
                    </video>
                @endif
            @endforeach
        </div>
    @endif

    @if($post->repostOf)
        <div class="mt-3 border border-gray-300 dark:border-gray-600 rounded-2xl p-3 bg-gray-50 dark:bg-gray-900/50">
            <div class="text-xs text-gray-500 dark:text-gray-400 mb-2">{{ __('Reposted from') }} <a href="{{ route('profile.show', $post->repostOf->user->username) }}" class="font-bold hover:underline">{{ $post->repostOf->user->name }}</a></div>
            <div class="text-gray-900 dark:text-gray-100 text-sm">{!! $post->repostOf->rendered_content !!}</div>
            @if ($post->repostOf->media->isNotEmpty())
                <div class="mt-2">
                    <span class="text-xs text-gray-500">{{ __('[Media Attachment]') }}</span>
                </div>
            @endif
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex items-center justify-between mt-3 max-w-md">
        <!-- Comment -->
        <button @click="commentOpen = !commentOpen" class="flex items-center gap-1 group text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400 transition-colors">
            <div class="p-2 rounded-full group-hover:bg-blue-50 dark:group-hover:bg-blue-900/20 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            </div>
            <span class="text-sm">{{ $post->comments->count() }}</span>
        </button>

        <!-- Repost -->
        <form method="POST" action="{{ route('posts.repost', $post) }}" class="flex items-center gap-1">
            @csrf
            <button type="submit" class="flex items-center gap-1 group {{ auth()->user()->reposts->contains('repost_of_id', $post->id) ? 'text-green-500' : 'text-gray-500 dark:text-gray-400 hover:text-green-500 dark:hover:text-green-400' }} transition-colors">
                <div class="p-2 rounded-full group-hover:bg-green-50 dark:group-hover:bg-green-900/20 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <span class="text-sm">{{ $post->reposts->count() }}</span>
            </button>
        </form>
            
        <!-- Like -->
        <form method="POST" action="{{ route('posts.like', $post) }}" class="flex items-center gap-1">
            @csrf
            <button type="submit" class="flex items-center gap-1 group {{ $post->likes->contains('user_id', auth()->id()) ? 'text-red-500' : 'text-gray-500 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400' }} transition-colors">
                <div class="p-2 rounded-full group-hover:bg-red-50 dark:group-hover:bg-red-900/20 transition-colors">
                    <svg class="w-5 h-5" fill="{{ $post->likes->contains('user_id', auth()->id()) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </div>
                <span class="text-sm">{{ $post->likes->count() }}</span>
            </button>
        </form>

        <!-- Bookmark -->
        <form method="POST" action="{{ route('bookmarks.toggle', $post) }}" class="flex items-center gap-1">
            @csrf
            <button type="submit" class="flex items-center gap-1 group {{ $post->is_bookmarked ? 'text-blue-500' : 'text-gray-500 dark:text-gray-400 hover:text-blue-500 dark:hover:text-blue-400' }} transition-colors">
                <div class="p-2 rounded-full group-hover:bg-blue-50 dark:group-hover:bg-blue-900/20 transition-colors">
                    <svg class="w-5 h-5" fill="{{ $post->is_bookmarked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                </div>
            </button>
        </form>
    </div>

    <!-- Comments Section -->
    <div x-show="commentOpen" class="mt-3 border-t border-gray-200 dark:border-gray-700 pt-3" style="display: none;">
        <form method="POST" action="{{ route('posts.comments.store', $post) }}">
            @csrf
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    @if (auth()->user()->avatar)
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <textarea name="content" rows="2" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-blue-500 dark:focus:border-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 rounded-xl shadow-sm resize-none" placeholder="{{ __('Write a comment...') }}" required></textarea>
                    <div class="mt-2 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-full font-semibold text-sm transition-colors">
                            {{ __('Comment') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if ($post->comments->isNotEmpty())
            <div class="mt-4 space-y-3">
                @foreach ($post->comments as $comment)
                    @if($comment->user)
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <a href="{{ route('profile.show', $comment->user->username) }}">
                                @if ($comment->user->avatar)
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($comment->user->avatar) }}" alt="{{ $comment->user->name }}">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold">
                                        {{ substr($comment->user->name, 0, 1) }}
                                    </div>
                                @endif
                            </a>
                        </div>
                        <div class="flex-1 bg-gray-100 dark:bg-gray-900 rounded-2xl px-4 py-2">
                            <div class="flex items-center gap-2 mb-1">
                                <a href="{{ route('profile.show', $comment->user->username) }}" class="font-bold text-sm text-gray-900 dark:text-gray-100 hover:underline">{{ $comment->user->name }}</a>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $comment->content }}</p>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
        </div>
    </div>
</article>
