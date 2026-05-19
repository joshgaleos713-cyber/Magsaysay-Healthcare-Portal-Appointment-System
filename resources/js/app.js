import './bootstrap';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const reverbKey = import.meta.env.VITE_REVERB_APP_KEY;

if (reverbKey) {
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: reverbKey,
        wsHost: import.meta.env.VITE_REVERB_HOST || '127.0.0.1',
        wsPort: import.meta.env.VITE_REVERB_PORT || 8080,
        wssPort: import.meta.env.VITE_REVERB_PORT || 8080,
        forceTLS: false,
        enabledTransports: ['ws', 'wss'],
        authorizer: (channel, options) => {
            return {
                authorize: (socketId, callback) => {
                    window.axios.post('/broadcasting/auth', {
                        socket_id: socketId,
                        channel_name: channel.name
                    })
                    .then(response => {
                        callback(false, response.data);
                    })
                    .catch(error => {
                        callback(true, error);
                    });
                }
            };
        },
    });
}

// Notification dropdown functionality
window.NotificationManager = {
    init() {
        this.setupDropdown();
        this.notifications = [];
    },

    setupDropdown() {
        const notificationBtn = document.getElementById('notification-btn');
        const notificationDropdown = document.getElementById('notification-dropdown');

        if (notificationBtn && notificationDropdown) {
            notificationBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                notificationDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
                    notificationDropdown.classList.add('hidden');
                }
            });
        }
    },

    addNotification(notification) {
        this.notifications.unshift(notification);
        this.updateBadge();
        this.updateDropdown();
    },

    updateBadge() {
        const badge = document.getElementById('notification-badge');
        const unreadCount = this.notifications.filter(n => !n.read).length;

        if (badge) {
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    },

    updateDropdown() {
        const notificationList = document.getElementById('notification-list');
        if (!notificationList) return;

        if (this.notifications.length === 0) {
            notificationList.innerHTML = '<div class="p-4 text-center text-slate-500 text-sm">No new notifications</div>';
            return;
        }

        notificationList.innerHTML = this.notifications.slice(0, 10).map(notification => `
            <div class="p-3 border-b border-slate-100 hover:bg-slate-50 cursor-pointer ${!notification.read ? 'bg-blue-50' : ''}"
                 onclick="window.NotificationManager.markAsRead(${notification.id})">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">${notification.title}</p>
                        <p class="text-sm text-slate-600 mt-1">${notification.message}</p>
                        <p class="text-xs text-slate-400 mt-1">${this.formatTime(notification.timestamp)}</p>
                    </div>
                    <div class="ml-2">
                        <div class="w-2 h-2 rounded-full ${notification.type === 'success' ? 'bg-green-500' :
                                                          notification.type === 'error' ? 'bg-red-500' :
                                                          notification.type === 'warning' ? 'bg-yellow-500' :
                                                          'bg-blue-500'}"></div>
                    </div>
                </div>
            </div>
        `).join('');
    },

    markAsRead(id) {
        const notification = this.notifications.find(n => n.id === id);
        if (notification) {
            notification.read = true;
            this.updateBadge();
            this.updateDropdown();
        }
    },

    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;

        if (diff < 60000) return 'Just now';
        if (diff < 3600000) return `${Math.floor(diff / 60000)}m ago`;
        if (diff < 86400000) return `${Math.floor(diff / 3600000)}h ago`;
        return date.toLocaleDateString();
    }
};

// Real-time messaging functionality
window.RealTimeMessaging = {
    init() {
        window.NotificationManager.init();
        this.setupMessageListeners();
        this.setupNotificationListeners();
    },

    setupMessageListeners() {
        // Listen for new messages if user is logged in
        const userId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');
        if (userId && window.Echo) {
            window.Echo.private(`messages.${userId}`)
                .listen('.message.sent', (e) => {
                    this.handleNewMessage(e.message);
                });
        }
    },

    setupNotificationListeners() {
        const userId = document.querySelector('meta[name="user-id"]')?.getAttribute('content');

        // Listen for user-specific notifications
        if (userId && window.Echo) {
            window.Echo.private(`user.${userId}`)
                .listen('.appointment.updated', (e) => {
                    this.showNotification(e.message, 'appointment');
                })
                .listen('.prescription.updated', (e) => {
                    this.showNotification(e.message, 'prescription');
                })
                .listen('.notification.sent', (e) => {
                    this.showNotification(e.message, e.type || 'info');
                });
        }

        // Listen for admin notifications
        const isAdmin = document.querySelector('meta[name="is-admin"]')?.getAttribute('content');
        if (isAdmin === 'true' && window.Echo) {
            window.Echo.private('admin.notifications')
                .listen('.appointment.updated', (e) => {
                    this.showNotification(e.message, 'appointment');
                })
                .listen('.prescription.updated', (e) => {
                    this.showNotification(e.message, 'prescription');
                })
                .listen('.notification.sent', (e) => {
                    this.showNotification(e.message, e.type || 'info');
                });
        }
    },

    handleNewMessage(message) {
        // Update message counts and show notification
        this.updateMessageCounts();
        this.showNotification(`New message from ${message.sender.name}`, 'message');

        // If on messages page, update the UI
        if (window.location.pathname.includes('/messages')) {
            this.refreshMessages();
        }
    },

    updateMessageCounts() {
        // Update message badges in navigation
        const badge = document.getElementById('message-badge');
        if (badge) {
            const currentCount = parseInt(badge.textContent || '0');
            badge.textContent = currentCount + 1;
            badge.classList.remove('hidden');
        }
    },

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${
            type === 'success' ? 'bg-green-500' :
            type === 'error' ? 'bg-red-500' :
            type === 'warning' ? 'bg-yellow-500' :
            type === 'appointment' ? 'bg-blue-500' :
            type === 'prescription' ? 'bg-purple-500' :
            type === 'message' ? 'bg-indigo-500' : 'bg-gray-500'
        } text-white`;

        notification.innerHTML = `
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium">${message}</p>
                </div>
                <button class="ml-4 text-white hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    },

    refreshMessages() {
        // Refresh message list if on messages page
        const messagesContainer = document.getElementById('messagesContainer');
        if (messagesContainer) {
            location.reload(); // Simple refresh for now
        }
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // init real-time messaging
    window.RealTimeMessaging.init();

    const portalSidebar = document.querySelector('[data-portal-sidebar]');
    const portalSidebarToggle = document.querySelector('[data-sidebar-toggle]');

    if (portalSidebar && portalSidebarToggle) {
        const storageKey = portalSidebar.dataset.sidebarStorageKey || 'portal-sidebar-expanded';
        const applySidebarState = (isExpanded) => {
            portalSidebar.classList.toggle('is-expanded', isExpanded);
            portalSidebarToggle.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
            portalSidebarToggle.setAttribute('title', isExpanded ? 'Collapse sidebar' : 'Expand sidebar');
            portalSidebarToggle.setAttribute('aria-label', isExpanded ? 'Collapse sidebar' : 'Expand sidebar');
        };

        applySidebarState(localStorage.getItem(storageKey) === 'true');

        portalSidebarToggle.addEventListener('click', () => {
            const isExpanded = !portalSidebar.classList.contains('is-expanded');
            localStorage.setItem(storageKey, isExpanded ? 'true' : 'false');
            applySidebarState(isExpanded);
        });
    }

    // mobile menu toggle
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('menu-open-icon');
    const closeIcon = document.getElementById('menu-close-icon');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            const isOpen = !mobileMenu.classList.contains('hidden');
            menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (openIcon && closeIcon) {
                openIcon.classList.toggle('hidden', isOpen);
                closeIcon.classList.toggle('hidden', !isOpen);
            }
        });
    }

    // Reveal elements after DOM is ready so observer can attach
    const revealElements = document.querySelectorAll('.reveal');
    document.body.classList.add('reveal-ready');

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                rootMargin: '0px 0px -12% 0px',
                threshold: 0.12,
            }
        );

        revealElements.forEach((element) => {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach((element) => {
            element.classList.add('show');
        });
    }
});
