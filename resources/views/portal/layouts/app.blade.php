<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="stak-unread-url" content="{{ auth('client')->check() ? route('portal.messages.unread-count') : '' }}">
        <meta name="stak-viewer" data-channel="app.client.{{ auth('client')->id() }}" content="">
        <title>{{ config('app.name', 'STAK') }} — @yield('title', 'Client Portal')</title>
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
    </head>
    <body>
        @php
            $portalClient = auth('client')->user();
            $portalUnread = $portalUnread ?? 0;
        @endphp

        {{-- Portal topbar: brand on the left, account actions on the right --}}
        <div class="topbar d-print-none">
            <div class="container-xxl">
                <nav class="topbar-custom d-flex justify-content-between align-items-center" id="portal-topbar">
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('portal.dashboard') }}" class="d-flex align-items-center">
                            <x-stak-logo variant="full_color_dark_wordmark" height="34"
                                         class="stak-brand-logo stak-brand-logo-full stak-brand-logo-on-light" />
                            <x-stak-logo variant="full_color" height="34"
                                         class="stak-brand-logo stak-brand-logo-full stak-brand-logo-on-dark" />
                        </a>
                        <span class="badge bg-primary-subtle text-primary rounded-pill d-none d-sm-inline">Client Portal</span>
                    </div>

                    <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                        <li class="topbar-item">
                            <span class="nav-link nav-icon" role="button" id="light-dark-mode" onclick="toggleTheme()"
                                  title="Toggle light and dark mode">
                                <i class="icofont-moon light-mode"></i>
                                <i class="icofont-sun dark-mode"></i>
                            </span>
                        </li>
                        <li class="topbar-item">
                            <div class="dropdown">
                                <a class="nav-link arrow-none nav-icon dropdown-toggle d-flex align-items-center gap-2"
                                   data-bs-toggle="dropdown" role="button" aria-expanded="false">
                                    <img src="{{ $portalClient?->avatarUrl() }}" alt="" class="thumb-sm rounded-circle">
                                    <span class="d-none d-md-inline fs-13 text-body">{{ $portalClient?->name }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end py-0">
                                    <div class="d-flex align-items-center dropdown-item py-2 bg-secondary-subtle">
                                        <div class="flex-grow-1 text-truncate align-self-center">
                                            <h6 class="my-0 fw-medium text-body fs-13">{{ $portalClient?->name }}</h6>
                                            <small class="text-muted mb-0">{{ $portalClient?->email }}</small>
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('portal.logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="icofont-logout fs-18 me-1 align-text-bottom"></i> Log out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="page-wrapper">
            <div class="page-content" style="margin-left: 0;">
                <div class="container-xxl py-4">
                    <nav class="portal-nav mb-4">
                        <a href="{{ route('portal.dashboard') }}"
                           class="portal-nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
                            <i class="icofont-dashboard"></i> Dashboard
                        </a>
                        <a href="{{ route('portal.invoices.index') }}"
                           class="portal-nav-link {{ request()->routeIs('portal.invoices.*') ? 'active' : '' }}">
                            <i class="icofont-bill"></i> Invoices
                        </a>
                        <a href="{{ route('portal.messages.index') }}"
                           class="portal-nav-link {{ request()->routeIs('portal.messages.*') ? 'active' : '' }}">
                            <i class="icofont-envelope"></i> Messages
                            <span class="portal-unread-badge" data-message-badge
                                  @if ($portalUnread === 0) style="display: none;" @endif>
                                {{ $portalUnread > 99 ? '99+' : $portalUnread }}
                            </span>
                        </a>
                    </nav>

                    @yield('content')
                </div>

                <footer class="footer text-center text-sm-start d-print-none">
                    <div class="container-xxl">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-0 rounded-bottom-0">
                                    <div class="card-body">
                                        <p class="text-muted mb-0">
                                            &copy; {{ date('Y') }} {{ config('app.name', 'STAK') }} — Client Portal
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <x-toast />

        <script>
            window.__stakFlash = @json(session('toast'));

            function toggleTheme() {
                const html = document.documentElement;
                const next = html.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
                html.setAttribute('data-bs-theme', next);
                localStorage.setItem('stak-theme', next);
                syncThemeIcon(next);
            }

            function syncThemeIcon(theme) {
                document.querySelectorAll('#light-dark-mode .light-mode').forEach(el => el.style.display = theme === 'dark' ? 'none' : '');
                document.querySelectorAll('#light-dark-mode .dark-mode').forEach(el => el.style.display = theme === 'dark' ? '' : 'none');
            }

            document.addEventListener('DOMContentLoaded', function () {
                syncThemeIcon(document.documentElement.getAttribute('data-bs-theme'));
            });
        </script>
    </body>
</html>
