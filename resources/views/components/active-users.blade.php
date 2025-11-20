{{-- Active Users Component --}}
<div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-4" x-data="{ users: [] }" x-init="
    fetch('/api/users/active')
        .then(res => res.json())
        .then(data => users = data);
    setInterval(() => {
        fetch('/api/users/active')
            .then(res => res.json())
            .then(data => users = data);
    }, 30000);
">
    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ __('Active now') }}</h2>
    
    <template x-if="users.length === 0">
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('No active users') }}</p>
    </template>
    
    <div class="space-y-3">
        <template x-for="user in users" :key="user.id">
            <a :href="`/chat/${user.id}`" @click.prevent="navigateTo(`/chat/${user.id}`, 'chat.show')" class="flex items-center gap-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl p-2 -mx-2 transition-colors">
                <div class="relative">
                    <template x-if="user.avatar">
                        <img :src="`/storage/${user.avatar}`" :alt="user.name" class="w-12 h-12 rounded-full object-cover">
                    </template>
                    <template x-if="!user.avatar">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white font-bold text-lg" x-text="user.name.charAt(0)"></div>
                    </template>
                    {{-- Online indicator --}}
                    <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-gray-50 dark:border-gray-900 rounded-full"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm text-gray-900 dark:text-gray-100 truncate" x-text="user.name"></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate" x-text="`@${user.username}`"></p>
                </div>
            </a>
        </template>
    </div>
</div>
