<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Chat with') }} {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col h-[600px]">
                <!-- Messages Area -->
                <div class="flex-1 p-6 overflow-y-auto space-y-4" id="messages-container">
                    @foreach ($messages as $message)
                        <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs md:max-w-md lg:max-w-lg px-4 py-2 rounded-lg {{ $message->sender_id === auth()->id() ? 'bg-indigo-500 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100' }}">
                                @if($message->type === 'text')
                                    <p>{{ $message->content }}</p>
                                @elseif($message->type === 'image')
                                    <img src="{{ asset('storage/' . $message->file_path) }}" class="rounded-lg max-h-64" loading="lazy">
                                    @if($message->content) <p class="mt-1">{{ $message->content }}</p> @endif
                                @elseif($message->type === 'video')
                                    <video controls class="rounded-lg max-h-64">
                                        <source src="{{ asset('storage/' . $message->file_path) }}">
                                    </video>
                                    @if($message->content) <p class="mt-1">{{ $message->content }}</p> @endif
                                @endif
                                <div class="flex justify-between items-center mt-1 space-x-2">
                                    <span class="text-xs opacity-75">{{ $message->created_at->format('H:i') }}</span>
                                    @if($message->sender_id === auth()->id())
                                        <span class="text-xs opacity-75">
                                            @if($message->is_read)
                                                <svg class="w-3 h-3 inline" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                                            @else
                                                <svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Input Area -->
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    <form method="post" action="{{ route('chat.store', $user) }}" enctype="multipart/form-data" class="flex space-x-4 items-center">
                        @csrf
                        <label class="cursor-pointer text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            <input type="file" name="file" class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0].name">
                        </label>
                        <span id="file-name" class="text-xs text-gray-500 truncate max-w-[100px]"></span>
                        
                        <input type="text" name="content" class="flex-1 rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500" placeholder="{{ __('Type a message...') }}" autofocus>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            {{ __('Send') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Scroll to bottom on load
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    </script>
</x-app-layout>
