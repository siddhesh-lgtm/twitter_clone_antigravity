<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white dark:bg-gray-900" x-data x-init="
        // Initialize SPA store
        Alpine.store('spa', {
            currentPage: '{{ request()->route()->getName() }}',
            loading: false,
            navigate(url, routeName) {
                if (this.loading) return;
                this.loading = true;
                this.currentPage = routeName;
                
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
'Accept': 'text/html'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.querySelector('#main-content');
                    
                    if (newContent) {
                        document.getElementById('main-content').innerHTML = newContent.innerHTML;
                        window.history.pushState({}, '', url);
                        window.scrollTo(0, 0);
                    }
                    this.loading = false;
                })
                .catch(() => {
                    this.loading = false;
                    window.location.href = url;
                });
            }
        });

        // Dark mode initialization
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    ">
        <div class="flex min-h-screen max-w-[1280px] mx-auto">
            {{-- Left Sidebar Navigation --}}
            <x-navigation-sidebar />

            {{-- Main Content Area --}}
            <main class="flex-1 ml-64 xl:ml-72 border-r border-gray-200 dark:border-gray-700 min-h-screen">
                <div id="main-content">
                    {{ $slot }}
                </div>
            </main>

            {{-- Right Sidebar --}}
            <aside class="w-80 xl:w-96 pl-6 pr-4 py-2 hidden lg:block">
                {{-- Search --}}
                <x-sidebar-search />

                <div class="mt-4 space-y-4">
                    {{-- Show Active Users only on chat pages --}}
                    @if(request()->route()->getName() === 'chat.index' || request()->route()->getName() === 'chat.show')
                        <x-active-users />
                    @endif

                    {{-- Who to Follow --}}
                    <x-who-to-follow />
                </div>
            </aside>
        </div>

        {{-- Toast Container --}}
        <div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

        {{-- Loading Indicator --}}
        <div x-show="$store.spa.loading" class="fixed top-0 left-0 right-0 h-1 bg-blue-500 z-50" style="display: none;">
            <div class="h-full bg-blue-600 animate-pulse"></div>
        </div>

        <script>
            function markNotificationRead(id) {
                fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    keepalive: true
                });
            }

            // Handle browser back/forward buttons
            window.addEventListener('popstate', function(e) {
                window.location.reload();
            });
        </script>
    </body>
</html>
