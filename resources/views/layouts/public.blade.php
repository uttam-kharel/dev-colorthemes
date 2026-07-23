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

    <title>@yield('title', 'Shubham International Hospital')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @php $route = request()->route() ? request()->route()->getName() : ''; @endphp

    {{-- Mobile sidebar --}}
    <div id="mobile-sidebar-overlay" class="mobile-sidebar-overlay" data-close-mobile-menu aria-hidden="true"></div>
    <div id="mobile-sidebar-panel" class="mobile-sidebar-panel" role="dialog" aria-modal="true" aria-label="Navigation menu">
        <div class="flex items-center justify-between border-b border-neutral-200/80 px-4 py-4 dark:border-neutral-200">
            <div class="flex items-center gap-3">
                <div class="brand-icon-sm">SI</div>
                <div>
                    <span class="footer-heading">Shubham International</span>
                    <span class="block text-xs font-medium text-neutral-500 -mt-0.5">Hospital</span>
                </div>
            </div>
            <button data-close-mobile-menu class="rounded-lg p-2 text-neutral-400 transition-colors hover:bg-neutral-200 hover:text-neutral-600 dark:hover:bg-neutral-200 dark:hover:text-neutral-600" aria-label="Close menu">
                <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav class="flex-1 space-y-1 p-4">
            @foreach ([['Home', 'home'], ['Services', 'services'], ['Doctors', 'doctors'], ['Departments', 'departments'], ['Contact', 'contact']] as [$label, $routeName])
                <a href="{{ route($routeName) }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-colors
                          {{ $route === $routeName ? 'text-brand-500 bg-brand-500/5' : 'text-neutral-600 hover:bg-brand-500/5 hover:text-brand-500 dark:text-neutral-500 dark:hover:text-brand-500' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="border-t border-neutral-200/80 p-4 dark:border-neutral-200">
            <a href="tel:+919999999999" class="flex items-center gap-2 text-sm text-neutral-500 transition-colors hover:text-brand-500">
                <svg class="h-4 w-4 shrink-0 text-brand-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                +91 99999 99999
            </a>
            <a href="mailto:shubhamintlhospital@gmail.com" class="mt-3 flex items-center gap-2 text-sm text-neutral-500 transition-colors hover:text-brand-500">
                <svg class="h-4 w-4 shrink-0 text-brand-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                shubhamintlhospital@gmail.com
            </a>
            <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-4 w-full justify-center">Book Appointment</a>
        </div>
    </div>

    {{-- Announcement bar --}}
    <div class="bg-brand-500 text-white text-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2 sm:px-6 lg:px-8">
            <span class="flex items-center gap-2">
                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8"/>
                </svg>
                <span class="hidden sm:inline">Emergency:</span>
                <a href="tel:+919999999999" class="font-medium underline-offset-2 hover:underline">+91 99999 99999</a>
            </span>
            <span class="flex items-center gap-4">
                <span class="hidden sm:flex items-center gap-1">
                    <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>24/7 Service</span>
                </span>
                <a href="mailto:shubhamintlhospital@gmail.com" class="underline-offset-2 hover:underline">shubhamintlhospital@gmail.com</a>
            </span>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-50 border-b border-neutral-200/80 bg-white/80 backdrop-blur-lg dark:border-neutral-200 dark:bg-neutral-100/80">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 text-white font-bold text-lg shadow-sm">SI</div>
                <div class="hidden sm:block">
                    <span class="heading-md">Shubham International</span>
                    <span class="block text-xs font-medium text-neutral-500 -mt-0.5">Hospital</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                @foreach ([['Home', 'home'], ['Services', 'services'], ['Doctors', 'doctors'], ['Departments', 'departments'], ['Contact', 'contact']] as [$label, $routeName])
                    <a href="{{ route($routeName) }}"
                       class="text-sm font-medium transition-colors
                              {{ $route === $routeName ? 'text-brand-500 hover:text-brand-600' : 'text-neutral-600 hover:text-neutral-900 dark:text-neutral-500 dark:hover:text-neutral-900' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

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

                <a href="{{ route('contact') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Book Appointment</a>

                <button data-toggle-mobile-menu class="md:hidden rounded-lg p-2 text-neutral-600 transition-colors hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-500 dark:hover:bg-neutral-200 dark:hover:text-neutral-700" aria-label="Toggle navigation menu">
                    <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    {{-- Page content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="border-t border-neutral-200/80 bg-white dark:border-neutral-200 dark:bg-neutral-100">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">

                <div>
                    <div class="flex items-center gap-3">
                        <div class="brand-icon-sm">SI</div>
                        <span class="font-display text-base font-semibold text-neutral-900">Shubham International</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-500">Dedicated to providing world-class healthcare with compassion, integrity, and excellence.</p>
                </div>

                <div>
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="mt-4 space-y-3">
                        @foreach ([['Home', 'home'], ['Services', 'services'], ['Doctors', 'doctors'], ['Departments', 'departments'], ['Contact', 'contact']] as [$label, $routeName])
                            <li><a href="{{ route($routeName) }}" class="footer-link">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Patient Resources</h4>
                    <ul class="mt-4 space-y-3">
                        <li><a href="{{ route('contact') }}" class="footer-link">Book Appointment</a></li>
                        <li><a href="#" class="footer-link">Health Records</a></li>
                        <li><a href="#" class="footer-link">Insurance & Billing</a></li>
                        <li><a href="#" class="footer-link">Patient Portal</a></li>
                        <li><a href="#" class="footer-link">FAQs</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Contact</h4>
                    <ul class="mt-4 space-y-3">
                        <li class="flex items-start gap-2 text-sm text-neutral-500">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>123 Healthcare Ave, Medical District, City — 110001</span>
                        </li>
                        <li class="flex items-center gap-2 text-sm text-neutral-500">
                            <svg class="h-4 w-4 shrink-0 text-brand-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:+919999999999" class="hover:text-brand-500">+91 99999 99999</a>
                        </li>
                        <li class="flex items-center gap-2 text-sm text-neutral-500">
                            <svg class="h-4 w-4 shrink-0 text-brand-500" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:shubhamintlhospital@gmail.com" class="hover:text-brand-500">shubhamintlhospital@gmail.com</a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="my-10 border-t border-neutral-200/80 dark:border-neutral-200"></div>

            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-sm text-neutral-500">&copy; {{ date('Y') }} Shubham International Hospital. All rights reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-sm text-neutral-400 transition-colors hover:text-brand-500">Privacy Policy</a>
                    <span class="text-neutral-300 dark:text-neutral-400">|</span>
                    <a href="#" class="text-sm text-neutral-400 transition-colors hover:text-brand-500">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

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
