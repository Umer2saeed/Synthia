@auth
    @once
        <div x-data="synthiaLiveNotificationToasts({ userId: {{ auth()->id() }} })"
             x-init="init()"
             aria-live="polite"
             class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2.5 w-80 sm:w-96 pointer-events-none">

            <template x-for="toast in toasts" :key="toast.toastKey">
                <div x-show="toast.visible"
                     x-transition:enter="transform transition ease-out duration-300"
                     x-transition:enter-start="translate-x-10 translate-y-4 opacity-0"
                     x-transition:enter-end="translate-x-0 translate-y-0 opacity-100"
                     x-transition:leave="transform transition ease-in duration-200"
                     x-transition:leave-start="translate-x-0 opacity-100"
                     x-transition:leave-end="translate-x-10 opacity-0"
                     @mouseenter="pause(toast)"
                     @mouseleave="resume(toast)"
                     class="pointer-events-auto flex items-start gap-3 p-3.5 rounded-xl shadow-2xl
                    bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700">

                    {{-- Avatar or Bell Icon --}}
                    <template x-if="toast.avatar">
                        <img :src="toast.avatar" :alt="toast.actor_name"
                             class="w-10 h-10 rounded-full object-cover shrink-0 border border-gray-200 dark:border-gray-700">
                    </template>
                    <template x-if="!toast.avatar">
                        <div class="w-10 h-10 rounded-full shrink-0 flex items-center justify-center
                            bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                    </template>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-gray-900 dark:text-white leading-snug" x-text="toast.title"></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="toast.body"></p>
                        <div class="mt-2 flex items-center gap-3">
                            <a :href="toast.url"
                               @click="viewToast(toast)"
                               class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md
                              bg-indigo-600 hover:bg-indigo-700 text-white transition-colors">
                                View
                            </a>
                            <button type="button"
                                    @click="remove(toast)"
                                    class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                Dismiss
                            </button>
                        </div>
                    </div>

                    {{-- Close X --}}
                    <button type="button"
                            @click="remove(toast)"
                            aria-label="Close"
                            class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </template>
        </div>

        <script>
            window.synthiaLiveNotificationToasts = function ({ userId }) {
                return {
                    toasts: [],
                    seenIds: new Set(),
                    subscribed: false,

                    init() {
                        this.connectEcho(0);

                        // Resume auto-dismiss timers only when the user returns to this tab.
                        document.addEventListener('visibilitychange', () => {
                            if (!document.hidden) {
                                this.toasts.forEach(t => {
                                    if (t.visible && !t.timer) this.resume(t);
                                });
                            }
                        });
                    },

                    connectEcho(attempt) {
                        if (this.subscribed || !userId) return;

                        if (typeof window.Echo === 'undefined') {
                            if (attempt < 40) {
                                setTimeout(() => this.connectEcho(attempt + 1), 150);
                            }
                            return;
                        }

                        this.subscribed = true;

                        window.Echo.private(`App.Models.User.${userId}`)
                            .notification((n) => {
                                const id = n.id || `evt-${Date.now()}`;
                                if (this.seenIds.has(id)) return;
                                this.seenIds.add(id);

                                const item = {
                                    id,
                                    type:          n.type || 'general',
                                    title:         n.title || 'New notification',
                                    body:          n.body || '',
                                    url:           n.url || '/',
                                    avatar:        n.avatar || null,
                                    actor_name:    n.actor_name || 'Synthia',
                                    pending_count: n.pending_count ?? null,
                                    show_toast:    n.show_toast !== false,
                                    read_at:       null,
                                    created_at:    n.created_at || new Date().toISOString(),
                                    time_ago:      'Just now',
                                    is_today:      true,
                                };

                                window.dispatchEvent(new CustomEvent('synthia:notification-received', { detail: item }));

                                if (item.show_toast) {
                                    this.pushToast(item);
                                }
                            });
                    },

                    pushToast(item) {
                        if (this.toasts.length >= 4) {
                            this.remove(this.toasts[0]);
                        }

                        const toastKey = `${item.id}-${Date.now()}`;

                        this.toasts.push({
                            ...item,
                            toastKey,
                            visible: false,
                            timer: null,
                        });

                        const reactiveToast = this.toasts.find(t => t.toastKey === toastKey);

                        // Works reliably even when the receiving tab is in the background.
                        this.$nextTick(() => {
                            setTimeout(() => {
                                if (!reactiveToast) return;
                                reactiveToast.visible = true;
                                if (!document.hidden) {
                                    this.resume(reactiveToast);
                                }
                            }, 20);
                        });
                    },

                    pause(toast) {
                        if (toast.timer) {
                            clearTimeout(toast.timer);
                            toast.timer = null;
                        }
                    },

                    resume(toast) {
                        this.pause(toast);
                        toast.timer = setTimeout(() => this.remove(toast), 6000);
                    },

                    viewToast(toast) {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        fetch(`/notifications/${encodeURIComponent(toast.id)}/read`, {
                            method: 'POST',
                            keepalive: true,
                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        });
                        this.remove(toast);
                    },

                    remove(toast) {
                        this.pause(toast);
                        toast.visible = false;
                        setTimeout(() => {
                            this.toasts = this.toasts.filter(t => t.toastKey !== toast.toastKey);
                        }, 220);
                    },
                };
            };
        </script>
    @endonce
@endauth
