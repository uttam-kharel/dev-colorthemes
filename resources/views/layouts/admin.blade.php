<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    {{-- Dark mode: prevent flash --}}
    <script>
        (function() {
            var stored = localStorage.getItem('dark-mode');
            if (stored === 'true' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
    </style>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin />
    <title>@yield('title', 'Admin — Shubham International Hospital')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50 dark:bg-neutral-100">

    {{-- Admin sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">SI</span>
            <span class="brand-text">Shubham Admin</span>
        </div>
        <nav class="sidebar-nav">
            <span class="sidebar-label">Main</span>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link @if(request()->routeIs('admin.dashboard')) is-active @endif">
                <svg class="link-icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <a href="#" class="sidebar-link">
                <svg class="link-icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Appointments
            </a>
            <a href="#" class="sidebar-link">
                <svg class="link-icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Doctors
            </a>
            <a href="#" class="sidebar-link">
                <svg class="link-icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Departments
            </a>

            <span class="sidebar-label">System</span>
            <a href="#" class="sidebar-link">
                <svg class="link-icon" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="user-avatar">A</span>
                <div>
                    <div class="text-sm font-medium text-white">Admin</div>
                    <div class="text-xs text-neutral-400">admin@hospital.com</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main content area --}}
    <div class="ml-[var(--spacing-sidebar)] min-h-screen">
        {{-- Top bar --}}
        <header class="sticky top-0 z-30 flex items-center justify-between border-b border-neutral-200/80 bg-white/80 px-6 py-3 backdrop-blur-lg dark:border-neutral-200 dark:bg-neutral-100/80">
            <h1 class="heading-md">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                <button id="dark-toggle"
                    class="dark-toggle"
                    aria-label="Toggle dark mode">
                    <svg class="hidden dark:block h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg class="block dark:hidden h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="footer-link">View Site</a>
            </div>
        </header>

        {{-- Page content --}}
        <main class="p-6">
            @yield('content')
        </main>
    </div>

    {{-- Dark mode toggle script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggle = document.getElementById('dark-toggle');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var html = document.documentElement;
                    var isDark = html.classList.toggle('dark');
                    localStorage.setItem('dark-mode', isDark);
                });
            }
        });
    </script>

</body>
</html>
