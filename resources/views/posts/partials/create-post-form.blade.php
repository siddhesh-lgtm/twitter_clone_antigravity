<div class="flex gap-3">
    {{-- User Avatar --}}
    <div class="flex-shrink-0">
        @if (auth()->user()->avatar)
            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-12 h-12 rounded-full object-cover">
        @else
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
        @endif
    </div>

    {{-- Form --}}
    <form method="post" action="{{ route('posts.store') }}" class="flex-1" enctype="multipart/form-data" x-data="{ hasMedia: false }">
        @csrf

        <div>
            <textarea
                id="post-content-input"
                name="content"
                class="w-full border-0 focus:ring-0 text-xl placeholder-gray-500 dark:placeholder-gray-400 bg-transparent dark:text-gray-100 resize-none"
                rows="3"
                placeholder="{{ __("What's happening?") }}"
            ></textarea>
            <x-input-error :messages="$errors->get('content')" class="mt-2" />
        </div>

        {{-- Media Upload --}}
        <div x-show="hasMedia" class="mt-2" style="display: none;">
            <input 
                id="media" 
                name="media" 
                type="file" 
                accept="image/*,video/*"
                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" 
            />
            <x-input-error :messages="$errors->get('media')" class="mt-2" />
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between pt-3 mt-3 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2">
                <button type="button" @click="hasMedia = !hasMedia" class="text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/20 p-2 rounded-full transition-colors" title="{{ __('Media') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </button>
            </div>

            <button type="submit" class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-full transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                {{ __('Post') }}
            </button>
        </div>

        @if (session('status') === 'Post created!')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-green-600 dark:text-green-400 mt-2"
            >{{ __('Posted.') }}</p>
        @endif
    </form>
</div>
