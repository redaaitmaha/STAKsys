<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="stak-unread-url" content="{{ auth()->check() ? route('messages.unread-count') : '' }}">
        <meta name="stak-viewer" data-channel="app.user.{{ auth()->id() }}" content="">
        <title>{{ config('app.name', 'STAK') }} — @yield('title', 'Dashboard')</title>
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
    <body data-sidebar-size="collapsed">
        <!-- Topbar -->
        <div class="topbar d-print-none">
            <div class="container-xxl">
                <nav class="topbar-custom d-flex justify-content-between" id="topbar-custom">
                    <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                        <li>
                            <button class="nav-link mobile-menu-btn nav-icon" id="togglemenu" onclick="toggleSidebar()" aria-label="Toggle sidebar menu" aria-expanded="false" aria-controls="startbarCollapse">
                                <i class="icofont-navigation-menu"></i>
                            </button>
                        </li>
                        <li class="mx-3 welcome-text">
                            <h3 class="mb-0 fw-bold text-truncate fs-14">
                                Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 18 ? 'Afternoon' : 'Evening') }}, {{ Auth::user()->name }}!
                            </h3>
                        </li>
                    </ul>
                    <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                        <li class="hide-phone app-search">
                            <button type="button" onclick="openCommandPalette()" class="btn btn-light border-0 d-flex align-items-center gap-2 top-search py-1" style="font-size:13px; color:#6c757d;" aria-label="Search (opens command palette)">
                                <i class="icofont-search"></i>
                                <span>Search...</span>
                                <kbd class="stak-kbd">⌘K</kbd>
                            </button>
                        </li>
                        <li class="topbar-item">
                            <button type="button" class="nav-link nav-icon bg-transparent border-0" id="light-dark-mode" onclick="toggleTheme()" aria-label="Toggle dark mode">
                                <i class="icofont-moon light-mode" aria-hidden="true"></i>
                                <i class="icofont-sun dark-mode" aria-hidden="true"></i>
                            </button>
                        </li>
                        <li class="topbar-item">
                            <x-notifications
                                :notifications="$staxNotifications"
                                :unreadCount="$staxUnreadCount"
                                :unreadMessages="$unreadMessages ?? 0"
                            />
                        </li>
                        <li class="topbar-item">
                            <div class="dropdown topbar-item">
                                <a class="nav-link arrow-none nav-icon dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                                    <img src="{{ Auth::user()->avatarUrl() }}" alt="user" class="thumb-lg rounded-circle" />
                                </a>
                                <div class="dropdown-menu dropdown-menu-end py-0">
                                    <div class="d-flex align-items-center dropdown-item py-2 bg-secondary-subtle">
                                        <div class="flex-shrink-0">
                                            <img src="{{ Auth::user()->avatarUrl() }}" alt="avatar" class="thumb-md rounded-circle" />
                                        </div>
                                        <div class="flex-grow-1 ms-2 text-truncate align-self-center">
                                            <h6 class="my-0 fw-medium text-body fs-13">{{ Auth::user()->name }}</h6>
                                            <small class="text-muted mb-0">{{ Auth::user()->email }}</small>
                                        </div>
                                    </div>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="icofont-ui-user fs-18 me-1 align-text-bottom"></i> Profile
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="icofont-logout fs-18 me-1 align-text-bottom"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Startbar (sidebar) -->
        <div class="startbar-overlay d-print-none" onclick="toggleSidebar()" aria-hidden="true"></div>
        <div class="startbar d-print-none">
            <div class="brand">
                <a href="{{ route('dashboard') }}" class="logo">
                    <x-stak-logo variant="full_color_dark_wordmark" height="40" class="stak-brand-logo stak-brand-logo-full stak-brand-logo-on-light" />
                    <x-stak-logo variant="full_color" height="40" class="stak-brand-logo stak-brand-logo-full stak-brand-logo-on-dark" />
                    <x-stak-logo variant="icon_color" height="40" class="stak-brand-logo stak-brand-logo-icon" />
                </a>
            </div>
            <div class="startbar-menu">
                <div class="startbar-collapse" id="startbarCollapse">
                    <div class="d-flex align-items-start flex-column w-100">
                        <ul class="navbar-nav mb-auto w-100">
                            <li class="menu-label"><span>Workspace</span></li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                                    <i class="menu-icon icofont-dashboard"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('projects.index') }}" class="nav-link @if(request()->routeIs('projects.*')) active @endif">
                                    <i class="menu-icon icofont-briefcase"></i>
                                    <span>Projects</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('tasks.index') }}" class="nav-link @if(request()->routeIs('tasks.*')) active @endif">
                                    <i class="menu-icon icofont-tasks"></i>
                                    <span>Tasks</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('calendar.index') }}" class="nav-link @if(request()->routeIs('calendar.*')) active @endif">
                                    <i class="menu-icon icofont-ui-calendar"></i>
                                    <span>Calendar</span>
                                </a>
                            </li>

                            <li class="menu-label mt-2"><span>Client-Facing</span></li>
                            <li class="nav-item">
                                <a href="{{ route('clients.index') }}" class="nav-link @if(request()->routeIs('clients.*')) active @endif">
                                    <i class="menu-icon icofont-users"></i>
                                    <span>Clients</span>
                                </a>
                            </li>
                            <li class="nav-item position-relative">
                                <a href="{{ route('messages.index') }}" class="nav-link @if(request()->routeIs('messages.*')) active @endif">
                                    <i class="menu-icon icofont-envelope"></i>
                                    <span>Messages</span>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto nav-unread-badge"
                                          data-message-badge
                                          @if (($unreadMessages ?? 0) === 0) style="display: none;" @endif>
                                        {{ ($unreadMessages ?? 0) > 99 ? '99+' : ($unreadMessages ?? 0) }}
                                    </span>
                                </a>
                            </li>

                            <li class="menu-label mt-2"><span>Finance</span></li>
                            <li class="nav-item">
                                <a href="{{ route('invoices.index') }}" class="nav-link @if(request()->routeIs('invoices.*')) active @endif">
                                    <i class="menu-icon icofont-bill"></i>
                                    <span>Invoices</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('payments.index') }}" class="nav-link @if(request()->routeIs('payments.*')) active @endif">
                                    <i class="menu-icon icofont-credit-card"></i>
                                    <span>Payments</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="page-content">
                <div class="container-xxl">
                    @isset($header)
                        <div class="page-title-box">
                            <div class="row align-items-center">
                                <div class="col">
                                    {{ $header }}
                                </div>
                            </div>
                        </div>
                    @endisset

                    {{ $slot }}
                </div>

                <footer class="footer text-center text-sm-start d-print-none">
                    <div class="container-xxl">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-0 rounded-bottom-0">
                                    <div class="card-body">
                                        <p class="text-muted mb-0">&copy; {{ date('Y') }} STAK — Minimalist CRM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <x-toast />
        <x-command-palette />
        <x-ui.delete-confirm description="This action cannot be undone." />

        <script>
            window.__stakFlash = @json(session('toast'));

            function toggleSidebar() {
                const body = document.body;
                const current = body.getAttribute('data-sidebar-size');
                const next = current === 'default' ? 'collapsed' : 'default';
                body.setAttribute('data-sidebar-size', next);
                document.getElementById('togglemenu')?.setAttribute('aria-expanded', next === 'default' ? 'true' : 'false');
            }

            function toggleTheme() {
                const html = document.documentElement;
                const current = html.getAttribute('data-bs-theme');
                const next = current === 'light' ? 'dark' : 'light';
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

            function openCommandPalette() {
                window.dispatchEvent(new CustomEvent('open-command-palette'));
            }
        </script>
    </body>
</html>