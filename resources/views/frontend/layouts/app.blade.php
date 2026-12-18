<!DOCTYPE html>
<html lang="en" x-data="themeManager()" :class="{ 'dark': isDark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{--
    | SEO Meta Component
    | Each page passes its own $seo array from the controller.
    | If no $seo is passed, sensible defaults are used automatically.
    --}}
    <x-seo-meta
        :title="$seo['title']             ?? config('app.name')"
        :description="$seo['description'] ?? (config('app.tagline') ?: 'Explore stories, insights, and tutorials on ' . config('app.name') . '.')"
        :image="$seo['image']             ?? asset('images/og-default.jpg')"
        :url="$seo['url']                 ?? request()->url()"
        :type="$seo['type']               ?? 'website'"
        :author="$seo['author']           ?? null"
        :published-at="$seo['publishedAt'] ?? null"
    />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{--
| RSS Feed Autodiscovery
|
| These <link> tags tell browsers and RSS readers that a feed exists.
| When a user visits Synthia in a browser with an RSS extension installed,
| the extension automatically detects the feed and offers to subscribe.
| Without these tags, users have to manually find and enter the feed URL.
--}}
    <link rel="alternate"
          type="application/rss+xml"
          title="{{ config('app.name') }} — All Posts"
          href="{{ route('feed.index') }}">

    {{--
    | If we are on a category page, also advertise the category-specific feed.
    | $currentCategory is passed by the controller on category pages.
    --}}
    @isset($currentCategory)
        <link rel="alternate"
              type="application/rss+xml"
              title="{{ config('app.name') }} — {{ $currentCategory->name }}"
              href="{{ route('feed.category', $currentCategory->slug) }}">
    @endisset

    {{-- Tailwind via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
    {{-- Prevent flash of wrong theme --}}
    <script>
        (function () {
            const theme = localStorage.getItem('synthia-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    {{--
| JSON-LD Structured Data
| Injected per-page — only present when the controller passes these variables.
| Each @isset check prevents errors on pages that do not pass these variables.
--}}
    @isset($schemaWebsite)
        <script type="application/ld+json">
            {!! $schemaWebsite !!}
        </script>
    @endisset

    @isset($schemaBlogPost)
        <script type="application/ld+json">
            {!! $schemaBlogPost !!}
        </script>
    @endisset

    @isset($schemaBreadcrumb)
        <script type="application/ld+json">
            {!! $schemaBreadcrumb !!}
        </script>
    @endisset

    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        .font-body    { font-family: 'Inter', sans-serif; }
        *, *::before, *::after {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.2s ease;
        }
        .prose-content p  { margin-bottom: 1.25rem; line-height: 1.8; }
        .prose-content h2 { font-size: 1.5rem; font-weight: 700; margin: 2rem 0 1rem; font-family: 'Playfair Display', serif; }
        .prose-content h3 { font-size: 1.25rem; font-weight: 600; margin: 1.5rem 0 0.75rem; }
        .prose-content ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose-content ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose-content code { background: #f1f5f9; padding: 0.15rem 0.4rem; border-radius: 4px; font-size: 0.875rem; }
        .dark .prose-content code { background: #1e293b; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>

    <x-favicon />
</head>

<body class="font-body bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-200 antialiased">

{{-- HEADER --}}
@include('frontend.partials._header')

{{-- MAIN CONTENT --}}
<main class="min-h-screen">
{{--    {{ $slot }}--}}

    {{-- Flash error from admin panel redirect --}}

    @yield('content')
</main>

{{-- FOOTER --}}
@include('frontend.partials._footer')

{{-- Alpine.js dark mode manager --}}
<script>
    function themeManager() {
        return {
            /*
            | isDark drives the :class binding on <html>.
            | We read from localStorage on init so the preference
            | persists across page reloads.
            */
            isDark: localStorage.getItem('synthia-theme') === 'dark' ||
                (!localStorage.getItem('synthia-theme') &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches),

            toggle() {
                this.isDark = !this.isDark;
                // Persist the choice in localStorage
                localStorage.setItem('synthia-theme', this.isDark ? 'dark' : 'light');
            },
        };
    }
</script>

<x-toast />
<x-notification-toast />
</body>
</html>
