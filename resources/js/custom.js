document.addEventListener('DOMContentLoaded', function () {
    // Dark Mode Toggle
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

    if (themeToggleBtn) {
        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function () {
            // toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                // if NOT set via local storage previously
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    }
});

// Notifications
window.markAllNotificationsRead = function () {
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    }).then(response => {
        if (response.ok) {
            document.getElementById('notification-count').classList.add('hidden');
            loadNotifications(); // Reload list
        }
    });
}

window.markNotificationRead = function (id) {
    fetch(`/notifications/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    });
}

function loadNotifications() {
    const list = document.getElementById('notification-list');
    const countBadge = document.getElementById('notification-count');

    if (!list) return;

    fetch('/notifications/count')
        .then(res => res.json())
        .then(data => {
            if (data.count > 0) {
                countBadge.textContent = data.count;
                countBadge.classList.remove('hidden');
            } else {
                countBadge.classList.add('hidden');
            }
        });

    // Fetch recent notifications and render
    fetch('/notifications/recent')
        .then(res => res.json())
        .then(data => {
            list.innerHTML = data.html;
        })
        .catch(() => {
            list.innerHTML = '<div class="px-4 py-3 text-sm text-center text-gray-500 dark:text-gray-400">Error loading notifications</div>';
        });
}

// Poll for notifications every 30 seconds
setInterval(loadNotifications, 30000);
document.addEventListener('DOMContentLoaded', loadNotifications);
