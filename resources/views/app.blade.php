<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @php($meta = $page['props']['metaDefaults'] ?? [])
        {{--
            Server-rendered defaults for clients that do not run JavaScript
            (link previews on WhatsApp/Facebook/LinkedIn, some crawlers).
            Tags marked "inertia" are replaced by each page's <Head> in the browser.
        --}}
        <title inertia>{{ $meta['title'] ?? 'Studio Legale Avv. Giuseppe Inglese' }}</title>
        <meta name="description" content="{{ $meta['description'] ?? '' }}" inertia>
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:site_name" content="Studio Legale Avv. Giuseppe Inglese">
        <meta property="og:locale" content="it_IT">
        <meta property="og:type" content="website" inertia>
        <meta property="og:title" content="{{ $meta['title'] ?? 'Studio Legale Avv. Giuseppe Inglese' }}" inertia>
        <meta property="og:description" content="{{ $meta['description'] ?? '' }}" inertia>
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('genova.webp') }}">
        <meta name="twitter:card" content="summary_large_image">
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        {{--
            Google Analytics 4 is loaded ONLY after the
            visitor accepts statistics cookies in the consent banner
            (resources/js/Components/CookieBanner.vue). Nothing is loaded by default.
        --}}
        <script>
            window.siteConsentConfig = {
                gaId: @json(config('services.google_analytics.id')),
            };
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased theme-corporate h-full">
        @inertia
    </body>
</html>
