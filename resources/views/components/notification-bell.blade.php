@auth
    @once
        <style>
            @keyframes synthiaBellSwing {
                0%, 100% { transform: rotate(0deg); }
                15%      { transform: rotate(16deg); }
                30%      { transform: rotate(-14deg); }
                45%      { transform: rotate(10deg); }
                60%      { transform: rotate(-8deg); }
                75%      { transform: rotate(4deg); }
            }
            .bell-swing {
                animation: synthiaBellSwing 0.85s ease-in-out;
                transform-origin: top center;
            }
        </style>
    @endonce

    <div x-data="synthiaNotificationBell({ initialUnread: {{ auth()->user()->unreadNotifications()->count() }} })"
         x-init="init()"
         @click.outside="open = false"
         @keydown.escape.window="open = false"
         class="relative">

        {{-- Bell Button --}}
        <button type="button"
                @click="toggle()"
                aria-label="Notifications"
                class="relative p-2 rounded-lg
                   text-gray-500 dark:text-gray-400
                   hover:bg-gray-100 dark:hover:bg-gray-800
                   transition-colors duration-150">
            <svg class="w-5 h-5" :class="{ 'bell-swing text-indigo-600 dark:text-indigo-400': ringing }"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>

            {{-- Unread Badge (99+ cap) --}}
            <span x-show="unreadCount > 0"
                  x-cloak
                  x-text="unreadCount > 99 ? '99+' : unreadCount"
                  class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1
                     flex items-center justify-center rounded-full
                     bg-indigo-600 text-white text-[10px] font-bold leading-none
                     ring-2 ring-white dark:ring-gray-900">
        </span>
        </button>

        {{-- Dropdown Panel --}}
        <div x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 mt-2 w-[calc(100vw-2rem)] sm:w-96 max-w-sm bg-white dark:bg-gray-900
                border border-gray-200 dark:border-gray-800 rounded-xl shadow-2xl
                overflow-hidden z-50">

            {{-- Header --}}
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 dark:border-gray-800">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Notifications</h3>
                    <span x-show="unreadCount > 0"
                          x-text="unreadCount"
                          class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full
                             bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400">
                </span>
                </div>
                <button type="button"
                        x-show="unreadCount > 0"
                        @click="markAllRead()"
                        class="text-xs font-medium text-indigo-600 dark:text-indigo-400
                           hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">
                    Mark all read
                </button>
            </div>

            {{-- List Container --}}
            <div class="sidebar-scroll max-h-[26rem] overflow-y-auto divide-y divide-gray-100 dark:divide-gray-800">

                {{-- Loading Skeleton --}}
                <template x-if="loading && items.length === 0">
                    <div class="p-6 text-center text-xs text-gray-400 dark:text-gray-500">
                        Loading notifications…
                    </div>
                </template>

                {{-- Empty State --}}
                <template x-if="!loading && items.length === 0">
                    <div class="p-8 text-center">
                        <svg class="w-8 h-8 mx-auto text-gray-300 dark:text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">You're all caught up</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">New activity will appear here live.</p>
                    </div>
                </template>

                {{-- Today Group --}}
                <template x-if="todayItems.length > 0">
                    <div>
                        <div class="px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider
                                bg-gray-50 dark:bg-gray-800/60 text-gray-400 dark:text-gray-500">
                            Today
                        </div>
                        <template x-for="item in todayItems" :key="item.id">
                            <div class="group flex items-start gap-3 px-4 py-3 transition-colors"
                                 :class="item.read_at ? 'bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800/60' : 'bg-indigo-50/50 dark:bg-indigo-950/30 hover:bg-indigo-50 dark:hover:bg-indigo-950/50'">
                                <template x-if="item.avatar">
                                    <img :src="item.avatar" :alt="item.actor_name"
                                         class="w-9 h-9 rounded-full object-cover shrink-0 border border-gray-200 dark:border-gray-700">
                                </template>
                                <template x-if="!item.avatar">
                                    <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center
                                            bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                </template>

                                <a :href="item.url" @click="openItem(item)" class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white leading-snug" x-text="item.title"></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="item.body"></p>
                                    <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-1" x-text="item.time_ago"></p>
                                </a>

                                <div class="flex flex-col items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            @click.stop="toggleRead(item)"
                                            :title="item.read_at ? 'Mark as unread' : 'Mark as read'"
                                            class="p-1 rounded hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                    <span class="block w-2 h-2 rounded-full"
                                          :class="item.read_at ? 'border border-gray-400 dark:border-gray-500' : 'bg-indigo-600 dark:bg-indigo-400'"></span>
                                    </button>
                                    <button type="button"
                                            @click.stop="dismiss(item)"
                                            title="Dismiss"
                                            class="p-1 rounded text-gray-400 hover:text-red-500 dark:hover:text-red-400
                                               opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                {{-- Earlier Group --}}
                <template x-if="earlierItems.length > 0">
                    <div>
                        <div class="px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider
                                bg-gray-50 dark:bg-gray-800/60 text-gray-400 dark:text-gray-500">
                            Earlier
                        </div>
                        <template x-for="item in earlierItems" :key="item.id">
                            <div class="group flex items-start gap-3 px-4 py-3 transition-colors"
                                 :class="item.read_at ? 'bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800/60' : 'bg-indigo-50/50 dark:bg-indigo-950/30 hover:bg-indigo-50 dark:hover:bg-indigo-950/50'">
                                <template x-if="item.avatar">
                                    <img :src="item.avatar" :alt="item.actor_name"
                                         class="w-9 h-9 rounded-full object-cover shrink-0 border border-gray-200 dark:border-gray-700">
                                </template>
                                <template x-if="!item.avatar">
                                    <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center
                                            bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                </template>

                                <a :href="item.url" @click="openItem(item)" class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white leading-snug" x-text="item.title"></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="item.body"></p>
                                    <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-1" x-text="item.time_ago"></p>
                                </a>

                                <div class="flex flex-col items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            @click.stop="toggleRead(item)"
                                            :title="item.read_at ? 'Mark as unread' : 'Mark as read'"
                                            class="p-1 rounded hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                    <span class="block w-2 h-2 rounded-full"
                                          :class="item.read_at ? 'border border-gray-400 dark:border-gray-500' : 'bg-indigo-600 dark:bg-indigo-400'"></span>
                                    </button>
                                    <button type="button"
                                            @click.stop="dismiss(item)"
                                            title="Dismiss"
                                            class="p-1 rounded text-gray-400 hover:text-red-500 dark:hover:text-red-400
                                               opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            {{-- Load More Footer --}}
            <div x-show="hasMore" class="border-t border-gray-100 dark:border-gray-800 p-2 text-center">
                <button type="button"
                        @click="loadMore()"
                        :disabled="loading"
                        class="w-full py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400
                           hover:bg-indigo-50 dark:hover:bg-gray-800 rounded-lg transition-colors disabled:opacity-50">
                    <span x-text="loading ? 'Loading…' : 'Load more'"></span>
                </button>
            </div>
        </div>
    </div>

    @once
        <script>
            window.synthiaNotificationBell = function ({ initialUnread = 0 }) {
                return {
                    open: false,
                    loaded: false,
                    loading: false,
                    ringing: false,
                    unreadCount: initialUnread,
                    items: [],
                    nextPage: 1,
                    hasMore: false,

                    get todayItems()   { return this.items.filter(i => i.is_today); },
                    get earlierItems() { return this.items.filter(i => !i.is_today); },

                    init() {
                        window.addEventListener('synthia:notification-received', (e) => {
                            this.handleIncoming(e.detail);
                        });
                        window.addEventListener('synthia:notification-count', (e) => {
                            if (typeof e.detail === 'number') this.unreadCount = e.detail;
                        });
                    },

                    csrf() {
                        return document.querySelector('meta[name="csrf-token"]')?.content || '';
                    },

                    async toggle() {
                        this.open = !this.open;
                        if (this.open && !this.loaded) {
                            await this.fetchPage(1, true);
                        }
                    },

                    async fetchPage(page = 1, replace = false) {
                        this.loading = true;
                        try {
                            const res = await fetch(`/notifications?page=${page}`, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            });
                            if (!res.ok) return;
                            const data = await res.json();

                            this.unreadCount = data.unread_count;
                            this.hasMore     = data.has_more;
                            this.nextPage    = data.next_page;
                            this.items       = replace ? data.items : [...this.items, ...data.items];
                            this.loaded      = true;
                        } finally {
                            this.loading = false;
                        }
                    },

                    loadMore() {
                        if (this.hasMore && this.nextPage) {
                            this.fetchPage(this.nextPage, false);
                        }
                    },

                    async handleIncoming(item) {
                        // Trigger bell swing animation immediately.
                        this.ringing = false;
                        this.$nextTick(() => {
                            this.ringing = true;
                            setTimeout(() => { this.ringing = false; }, 900);
                        });

                        // Grouped moderation notification replaces 1 row in DB — sync exact count from server.
                        if (item.type === 'pending_moderation') {
                            if (this.loaded) {
                                const existingIdx = this.items.findIndex(i => i.type === 'pending_moderation');
                                if (existingIdx !== -1) {
                                    this.items.splice(existingIdx, 1);
                                }
                                this.items.unshift(item);
                            }
                            await this.syncCount();
                            return;
                        }

                        // Individual notifications (comments, replies, approvals, followers, new posts).
                        if (!this.items.some(i => i.id === item.id)) {
                            if (this.loaded) this.items.unshift(item);
                            this.unreadCount++;
                        }
                    },

                    async syncCount() {
                        try {
                            const res = await fetch('/notifications?page=1', {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            this.unreadCount = data.unread_count;
                            if (this.loaded) {
                                this.items    = data.items;
                                this.hasMore  = data.hasMore ?? data.has_more;
                                this.nextPage = data.next_page;
                            }
                        } catch (_) {
                            // Ignore transient network hiccups during background sync.
                        }
                    },

                    openItem(item) {
                        if (!item.read_at) {
                            item.read_at = new Date().toISOString();
                            this.unreadCount = Math.max(0, this.unreadCount - 1);
                            fetch(`/notifications/${encodeURIComponent(item.id)}/read`, {
                                method: 'POST',
                                keepalive: true,
                                headers: { 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                            });
                        }
                    },

                    async toggleRead(item) {
                        const endpoint = item.read_at ? 'unread' : 'read';
                        const res = await fetch(`/notifications/${encodeURIComponent(item.id)}/${endpoint}`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        item.read_at     = data.read_at;
                        this.unreadCount = data.unread_count;
                    },

                    async markAllRead() {
                        const res = await fetch('/notifications/read-all', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                        });
                        if (!res.ok) return;
                        const now = new Date().toISOString();
                        this.items.forEach(i => { if (!i.read_at) i.read_at = now; });
                        this.unreadCount = 0;
                    },

                    async dismiss(item) {
                        const res = await fetch(`/notifications/${encodeURIComponent(item.id)}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': this.csrf(), 'Accept': 'application/json' },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        this.items       = this.items.filter(i => i.id !== item.id);
                        this.unreadCount = data.unread_count;
                    },
                };
            };
        </script>
    @endonce
@endauth
