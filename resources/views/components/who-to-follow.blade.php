{{-- Who to Follow Component --}}
<div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-4" x-data="{ users: [] }" x-init="
    fetch('/api/users/top')
        .then(res => res.json())
        .then(data => users = data)
">
    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ __('Who to follow') }}</h2>
    
    <div class="space-y-3">
        <template x-for="user in users" :key="user.id">
            <div class="flex items-center justify-between py-2">
                <a :href="`/profile/${user.username}`" @click.prevent="navigateTo(`/profile/${user.username}`, 'profile.show')" class="flex items-center gap-3 flex-1 min-w-0">
                    <template x-if="user.avatar">
                        <img :src="`/storage/${user.avatar}`" :alt="user.name" class="w-10 h-10 rounded-full object-cover">
                    </template>
                    <template x-if="!user.avatar">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-lg" x-text="user.name.charAt(0)"></div>
                    </template>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-gray-900 dark:text-gray-100 truncate" x-text="user.name"></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate" x-text="`@${user.username}`"></p>
                    </div>
                </a>
                
                <button 
                    @click="toggleFollow(user.id, user)"
                    :class="user.is_following ? 'bg-transparent border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-red-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20' : 'bg-blue-500 hover:bg-blue-600 text-white'"
                    class="px-4 py-1.5 rounded-full font-semibold text-sm transition-colors flex-shrink-0"
                    x-text="user.is_following ? '{{ __('Following') }}' : '{{ __('Follow') }}'">
                </button>
            </div>
        </template>
    </div>
    
    <a href="{{ route('search.index') }}" @click.prevent="navigateTo('{{ route('search.index') }}', 'search.index')" class="block mt-4 text-blue-500 hover:text-blue-600 text-sm">
        {{ __('Show more') }}
    </a>
</div>

<script>
function toggleFollow(userId, user) {
    fetch(`/users/${userId}/follow`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        user.is_following = data.is_following;
    });
}
</script>
