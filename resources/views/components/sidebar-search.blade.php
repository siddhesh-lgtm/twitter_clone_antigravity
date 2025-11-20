{{-- Right Sidebar Search Component --}}
<div class="sticky top-0 py-2">
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <input 
            type="text" 
            x-data="{ query: '' }"
            x-model="query"
            @input.debounce.500ms="if(query) { navigateTo('/search?q=' + encodeURIComponent(query), 'search.index'); }"
            placeholder="{{ __('Search') }}" 
            class="w-full pl-11 pr-4 py-3 bg-gray-100 dark:bg-gray-900 border-0 rounded-full text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:bg-white dark:focus:bg-gray-800 transition-colors">
    </div>
</div>
