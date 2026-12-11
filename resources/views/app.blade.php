<!DOCTYPE html>
<html class="h-full" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'Studio Legale Avv. Giuseppe Inglese') }}</title>

        {{--
            Statistics tools (Google Analytics 4, Hotjar) are loaded ONLY after the
            visitor accepts statistics cookies in the consent banner
            (resources/js/Components/CookieBanner.vue). Nothing is loaded by default.
        --}}
        <script>
            window.siteConsentConfig = {
                gaId: @json(config('services.google_analytics.id')),
                hotjarId: @json(config('services.hotjar.id')),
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
