<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="adminThemeManager()"
      :class="{ 'dark': isDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ app(\App\Services\SettingsService::class)->get('site_name', config('app.name')) }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts (Vite + Tailwind + Alpine) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Prevent flash of wrong theme before Alpine boots --}}
    <script>
        (function () {
            const theme = localStorage.getItem('synthia-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <x-favicon />
</head>

<body class="font-sans antialiased bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 transition-colors duration-200">

<div x-cloak
     x-data="adminShell()"
     @keydown.escape.window="mobileOpen = false"
     class="flex h-screen overflow-hidden">

    {{-- Mobile Backdrop Overlay --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs lg:hidden">
    </div>

    {{-- ===================== SIDEBAR ===================== --}}
    {{-- Fixed on all breakpoints: slide-over drawer on <lg, collapsible rail with floating hover-expand on lg+ --}}
    <aside
        @mouseenter="onSidebarEnter()"
        @mouseleave="onSidebarLeave()"
        :class="[
            mobileOpen ? 'translate-x-0 w-64 shadow-2xl' : '-translate-x-full lg:translate-x-0',
            isExpanded ? 'lg:w-64' : 'lg:w-[4.5rem]',
            (desktopCollapsed && hoverExpanded) ? 'lg:shadow-2xl lg:shadow-slate-950/30' : ''
        ]"
        class="fixed inset-y-0 left-0 z-50 flex flex-col
               bg-white dark:bg-slate-900
               border-r border-slate-200/80 dark:border-slate-800
               transition-all duration-300 ease-in-out overflow-hidden">

        {{-- Brand / Logo --}}
        <div class="flex items-center justify-between h-16 px-4 border-b border-slate-200/80 dark:border-slate-800 flex-shrink-0">
            {{-- Expanded Logo --}}
            <div x-show="isExpanded || mobileOpen"
                 x-transition:enter="transition-opacity duration-200 delay-75"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="flex items-center min-w-0 overflow-hidden">
                <x-site-logo />
            </div>

            {{-- Collapsed Icon Mark (clean centered S. badge, never clips) --}}
            <a x-show="!isExpanded && !mobileOpen"
               href="{{ route('admin.dashboard') }}"
               title="{{ app(\App\Services\SettingsService::class)->get('site_name', config('app.name')) }}"
               class="mx-auto w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600
                      flex items-center justify-center shadow-sm shadow-indigo-500/30
                      text-white font-bold text-base tracking-tight select-none">
                S<span class="text-indigo-200">.</span>
            </a>

            {{-- Mobile Drawer Close Button --}}
            <button type="button"
                    @click="mobileOpen = false"
                    aria-label="Close menu"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white
                           hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav :class="(isExpanded || mobileOpen) ? 'sidebar-scroll px-2.5' : 'no-scrollbar px-0'"
             class="flex-1 py-4 space-y-1.5 overflow-y-auto overflow-x-hidden">
            @php
                $user = auth()->user();

                $trashedCount = 0;
                if ($user->can('delete own posts')) {
                    $trashedCount = $user->can('delete all posts')
                        ? \App\Models\Post::onlyTrashed()->count()
                        : \App\Models\Post::onlyTrashed()->where('user_id', auth()->id())->count();
                }

                $navItems = [
                    [
                        'href'       => route('admin.dashboard'),
                        'routeMatch' => ['admin.dashboard'],
                        'label'      => 'Dashboard',
                        'permission' => null,
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                    ],
                    [
                        'href'       => route('admin.posts.index'),
                        'routeMatch' => ['admin.posts.index', 'admin.posts.create', 'admin.posts.edit', 'admin.posts.show', 'admin.posts.revisions.*'],
                        'label'      => 'Posts',
                        'permission' => 'view posts',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    ],
                    [
                        'href'       => route('admin.posts.trash'),
                        'routeMatch' => ['admin.posts.trash'],
                        'label'      => 'Trash',
                        'permission' => 'delete own posts',
                        'role'       => null,
                        'badge'      => $trashedCount > 0 ? $trashedCount : null,
                        'icon'       => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                    ],
                    [
                        'href'       => route('admin.categories.index'),
                        'routeMatch' => ['admin.categories.*'],
                        'label'      => 'Categories',
                        'permission' => 'view categories',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                    ],
                    [
                        'href'       => route('admin.media.index'),
                        'routeMatch' => ['admin.media.*'],
                        'label'      => 'Media',
                        'permission' => 'access admin panel',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                    ],
                    [
                        'href'       => route('admin.tags.index'),
                        'routeMatch' => ['admin.tags.*'],
                        'label'      => 'Tags',
                        'permission' => 'view categories',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14',
                    ],
                    [
                        'href'       => route('admin.comments.index'),
                        'routeMatch' => ['admin.comments.*'],
                        'label'      => 'Comments',
                        'permission' => 'delete comments',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 11.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                    ],
                    [
                        'href'       => route('admin.users.index'),
                        'routeMatch' => ['admin.users.*'],
                        'label'      => 'Users',
                        'permission' => 'manage users',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                    ],
                    [
                        'href'       => route('admin.badges.index'),
                        'routeMatch' => ['admin.badges.*'],
                        'label'      => 'Badges',
                        'permission' => null,
                        'role'       => 'admin',
                        'badge'      => null,
                        'icon'       => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
                    ],
                    [
                        'href'       => route('admin.series.index'),
                        'routeMatch' => ['admin.series.*'],
                        'label'      => 'Series',
                        'permission' => 'access admin panel',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
                    ],
                    [
                        'href'       => route('admin.roles.index'),
                        'routeMatch' => ['admin.roles.*'],
                        'label'      => 'Roles',
                        'permission' => 'manage roles',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    ],
                    [
                        'href'       => route('admin.permissions.index'),
                        'routeMatch' => ['admin.permissions.*'],
                        'label'      => 'Permissions',
                        'permission' => 'manage roles',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z',
                    ],
                    [
                        'href'       => route('admin.activity.index'),
                        'routeMatch' => ['admin.activity.*'],
                        'label'      => 'Activity',
                        'permission' => 'manage users',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                    ],
                    [
                        'href'       => route('admin.export.index'),
                        'routeMatch' => ['admin.export.*'],
                        'label'      => 'Export',
                        'permission' => 'access admin panel',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    ],
                    [
                        'href'       => route('admin.moderation.index'),
                        'routeMatch' => ['admin.moderation.*'],
                        'label'      => 'Moderation',
                        'permission' => 'delete comments',
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    ],
                    [
                        'href'       => route('admin.settings.index'),
                        'routeMatch' => ['admin.settings.*'],
                        'label'      => 'Settings',
                        'permission' => null,
                        'role'       => 'admin',
                        'badge'      => null,
                        'icon'       => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
                    ],
                    [
                        'href'       => route('admin.profile.edit'),
                        'routeMatch' => ['admin.profile.*'],
                        'label'      => 'Profile',
                        'permission' => null,
                        'role'       => null,
                        'badge'      => null,
                        'icon'       => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                    ],
                ];
            @endphp

            @foreach($navItems as $item)
                @php
                    $show = true;
                    if (!empty($item['permission']) && !$user->can($item['permission'])) {$show = false;
                    }
                    if (!empty($item['role']) && !$user->hasRole($item['role'])) {$show = false;
                    }
                @endphp

                @if($show)
                    @php
                        $active = request()->routeIs(...$item['routeMatch']);
                    @endphp

                    <a href="{{ $item['href'] }}"
                       :title="(isExpanded || mobileOpen) ? '' : '{{ $item['label'] }}'"
                       :class="(isExpanded || mobileOpen) ? 'w-full px-3 py-2.5 gap-3 justify-start' : 'w-10 h-10 mx-auto p-0 gap-0 justify-center'"
                       class="group relative flex items-center rounded-xl text-sm font-medium transition-all duration-150
                              {{ $active
                                  ? 'bg-gradient-to-r from-indigo-600 to-indigo-500 text-white shadow-sm shadow-indigo-500/25'
                                  : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white' }}">

                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $item['icon'] }}"/>
                        </svg>

                        <span x-show="isExpanded || mobileOpen"
                              x-transition:enter="transition-opacity duration-200 delay-75"
                              x-transition:enter-start="opacity-0"
                              x-transition:enter-end="opacity-100"
                              class="whitespace-nowrap flex-1 truncate">
                            {{ $item['label'] }}
                        </span>

                        @if(!empty($item['badge']))
                            <span x-show="isExpanded || mobileOpen"
                                  class="ml-auto px-1.5 py-0.5 text-[11px] font-semibold rounded-full
                                         {{ $active
                                             ? 'bg-white/20 text-white'
                                             : 'bg-red-100 dark:bg-red-950 text-red-600 dark:text-red-400' }}">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        {{-- Bottom User Strip --}}
        <div class="flex-shrink-0 border-t border-slate-200/80 dark:border-slate-800 p-3">
            <div class="flex items-center min-w-0"
                 :class="(isExpanded || mobileOpen) ? 'gap-3' : 'justify-center'">
                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-950 border border-indigo-200 dark:border-indigo-800
                            flex items-center justify-center flex-shrink-0
                            text-xs font-bold text-indigo-700 dark:text-indigo-300 uppercase">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div x-show="isExpanded || mobileOpen"
                     x-transition:enter="transition-opacity duration-200 delay-75"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900 dark:text-white truncate">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ===================== MAIN AREA ===================== --}}
    <div :class="desktopCollapsed ? 'lg:pl-[4.5rem]' : 'lg:pl-64'"
         class="flex flex-col flex-1 min-w-0 overflow-hidden transition-[padding] duration-300 ease-in-out">

        {{-- Top Navbar --}}
        <header class="sticky top-0 z-30 flex items-center h-16 px-3 sm:px-6
                       bg-white/90 dark:bg-slate-900/90 backdrop-blur-md
                       border-b border-slate-200/80 dark:border-slate-800
                       gap-2 sm:gap-4 flex-shrink-0">

            {{-- Hamburger Toggle (Mobile Drawer + Desktop Rail Collapse) --}}
            <button type="button"
                    @click="toggleSidebar()"
                    aria-label="Toggle sidebar"
                    class="p-2 rounded-xl text-slate-500 dark:text-slate-400
                           hover:bg-slate-100 dark:hover:bg-slate-800
                           hover:text-slate-800 dark:hover:text-white
                           transition-colors duration-150 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page Title (truncates cleanly on mobile so icons never wrap) --}}
            <div class="flex-1 min-w-0 [&>p]:hidden sm:[&>p]:block [&>div>p]:hidden sm:[&>div>p]:block [&>h1]:truncate [&>h2]:truncate">
                @if (isset($header))
                    {{ $header }}
                @else
                    <h1 class="text-base sm:text-lg font-semibold text-slate-800 dark:text-white truncate">
                        {{ $title ?? 'Dashboard' }}
                    </h1>
                @endif
            </div>

            {{-- Right Action Controls --}}
            <div class="flex items-center gap-1 sm:gap-2 shrink-0">

                {{-- Dark Mode Toggle --}}
                <button type="button"
                        @click="toggle()"
                        class="p-2 rounded-xl text-slate-500 dark:text-slate-400
                               hover:bg-slate-100 dark:hover:bg-slate-800
                               hover:text-slate-800 dark:hover:text-white
                               transition-colors duration-150"
                        :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <svg x-show="!isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                {{-- Notifications --}}
                <x-notification-bell />

                {{-- User Dropdown --}}
                <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
                    <button type="button"
                            @click="open = !open"
                            class="flex items-center gap-2 p-1.5 sm:px-2.5 sm:py-1.5 rounded-xl text-sm font-medium
                                   text-slate-700 dark:text-slate-200
                                   hover:bg-slate-100 dark:hover:bg-slate-800
                                   transition-colors duration-150">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-950 border border-indigo-200 dark:border-indigo-800
                                    flex items-center justify-center
                                    text-xs font-bold text-indigo-700 dark:text-indigo-300 uppercase">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="hidden md:block max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                        <svg class="hidden sm:block w-4 h-4 text-slate-400 transition-transform duration-200"
                             :class="{ 'rotate-180': open }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1.5"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute right-0 mt-2.5 w-56 origin-top-right
                                bg-white dark:bg-slate-900
                                rounded-2xl border border-slate-200 dark:border-slate-800
                                shadow-xl shadow-slate-900/10 dark:shadow-slate-950/60
                                p-1.5 z-50">

                        {{-- Account Header --}}
                        <div class="px-3 py-2.5 mb-1 border-b border-slate-100 dark:border-slate-800">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <a href="{{ route('admin.profile.edit') }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm
                                  text-slate-700 dark:text-slate-300
                                  hover:bg-slate-100 dark:hover:bg-slate-800
                                  transition-colors duration-150">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profile
                        </a>

                        <a href="{{ route('home') }}"
                           target="_blank"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm
                                  text-slate-700 dark:text-slate-300
                                  hover:bg-slate-100 dark:hover:bg-slate-800
                                  transition-colors duration-150">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            View Site
                        </a>

                        <div class="border-t border-slate-100 dark:border-slate-800 my-1.5"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center gap-2.5 w-full px-3 py-2 rounded-xl text-sm font-medium
                                           text-red-600 dark:text-red-400
                                           hover:bg-red-50 dark:hover:bg-red-950/60
                                           transition-colors duration-150">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Scrollable Page Content --}}
        <main id="admin-main" class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6 bg-slate-50 dark:bg-slate-950">
            {{ $slot }}
        </main>
    </div>
</div>

{{-- Alpine Theme & Shell Controllers --}}
<script>
    function adminThemeManager() {
        return {
            isDark: localStorage.getItem('synthia-theme') === 'dark' ||
                (!localStorage.getItem('synthia-theme') &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches),

            toggle() {
                this.isDark = !this.isDark;
                localStorage.setItem('synthia-theme', this.isDark ? 'dark' : 'light');
            },
        };
    }

    function adminShell() {
        return {
            desktopCollapsed: localStorage.getItem('synthia-sidebar-collapsed') === 'true',
            hoverExpanded: false,
            mobileOpen: false,

            get isExpanded() {
                return !this.desktopCollapsed || this.hoverExpanded;
            },

            toggleSidebar() {
                if (window.innerWidth < 1024) {
                    this.mobileOpen = !this.mobileOpen;
                } else {
                    this.desktopCollapsed = !this.desktopCollapsed;
                    this.hoverExpanded = false;
                    localStorage.setItem('synthia-sidebar-collapsed', this.desktopCollapsed);
                }
            },

            onSidebarEnter() {
                if (window.innerWidth >= 1024 && this.desktopCollapsed) {
                    this.hoverExpanded = true;
                }
            },

            onSidebarLeave() {
                this.hoverExpanded = false;
            },
        };
    }
</script>

<x-toast />
<x-notification-toast />
</body>
</html>
