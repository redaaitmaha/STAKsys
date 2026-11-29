<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'STAK') }} — @yield('title', 'Authentication')</title>
        <script>
            (function () {
                var theme = localStorage.getItem('stak-theme');
                if (theme === 'dark' || theme === 'light') {
                    document.documentElement.setAttribute('data-bs-theme', theme);
                }
            })();
        </script>
        {{-- app.scss is imported by app.js; listing it here too shipped the whole stylesheet twice (~338 KB per page). --}}
        @vite(['resources/scss/icons.scss', 'resources/js/app.js'])
        {{-- Self-hosted Be Vietnam Pro (latin, 4 weights, ~87 KB total).
             Preloaded so first paint has the real font instead of a swap-in. --}}
        <link rel="preload" href="/fonts/be-vietnam-pro-400.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/be-vietnam-pro-600.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="/fonts/be-vietnam-pro.css">
        {{-- Icon font (IcoFont, 56-glyph subset): 9 KB, preloaded so
             navigation icons render on first paint instead of popping in. --}}
        <link rel="preload" href="/fonts/icofont-subset.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="/fonts/icofont.css">
        <link rel="icon" type="image/svg+xml" href="{{ asset(config('logos.icon_color')) }}">
        <link rel="apple-touch-icon" href="{{ asset(config('logos.icon_color')) }}">
    </head>
    <body>
        <div class="container-xxl">
            <div class="row vh-100 d-flex justify-content-center">
                <div class="col-12 align-self-center">
                    <div class="card-body">
                        <div class="row">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>