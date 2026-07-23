@extends('layouts.public', ['title' => 'Shubham International Hospital — Coming Soon'])

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10">
        <div class="absolute -top-40 -right-40 h-[500px] w-[500px] rounded-full bg-brand-500/5 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-[400px] w-[400px] rounded-full bg-brand-500/5 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 h-[300px] w-[300px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-500/5 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 pb-20 pt-16 sm:px-6 sm:pb-28 sm:pt-24 lg:px-8 lg:pb-36 lg:pt-32">
        <div class="mx-auto max-w-3xl text-center">

            <div class="animate-fade-in-down">
                <span class="mt-6 badge-pill border border-brand-500/30 bg-brand-500/5 text-sm font-medium text-brand-500">
                    <span class="relative flex h-3 w-3">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-brand-500"></span>
                    </span>
                    Coming Soon — Launching This Year
                </span>
            </div>

            <h1 class="font-display mt-8 text-4xl font-semibold tracking-tight text-neutral-900 sm:text-5xl md:text-6xl lg:text-7xl">
                Your Health,
                <span class="text-brand-500">Our Mission</span>
            </h1>

            <p class="mt-6 text-lg leading-relaxed text-neutral-500 sm:text-xl">
                Shubham International Hospital is building a world-class digital experience
                to make healthcare accessible, transparent, and compassionate.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="mailto:shubhamintlhospital@gmail.com" class="btn btn-primary btn-lg w-full sm:w-auto">
                    <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Get Notified
                </a>
                <a href="{{ route('services') }}" class="btn btn-outline btn-lg w-full sm:w-auto">
                    <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                    Explore Services
                </a>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="relative -mt-10 pb-16 sm:-mt-16 sm:pb-24">
    <div class="container-page">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

            @php $stats = [
                ['200+', 'Expert Doctors', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['50+', 'Departments', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['10K+', 'Happy Patients', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['24/7', 'Emergency Care', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ]; @endphp

            @foreach ($stats as [$value, $label, $icon])
                <div class="card card-hover rounded-2xl border border-neutral-200/80 bg-white p-6 text-center shadow-sm dark:bg-surface">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500/10 text-brand-500">
                        <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                        </svg>
                    </div>
                    <h3 class="font-display mt-4 text-2xl font-bold text-neutral-900">{{ $value }}</h3>
                    <p class="mt-1 text-sm text-neutral-500">{{ $label }}</p>
                </div>
            @endforeach

        </div>
    </div>
</section>

{{-- SERVICES PREVIEW --}}
<section id="services" class="bg-white py-20 sm:py-28 dark:bg-neutral-100">
    <div class="container-page">
        <div class="mx-auto max-w-2xl text-center">
            <span class="badge-pill border border-brand-500/30 bg-brand-500/5 text-sm font-medium text-brand-500">
                <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
                Our Services
            </span>
            <h2 class="font-display mt-4 text-3xl font-semibold tracking-tight text-neutral-900 sm:text-4xl">Comprehensive Healthcare</h2>
            <p class="mt-4 text-lg text-neutral-500">From routine checkups to advanced surgeries, we offer a full spectrum of medical services under one roof.</p>
        </div>

        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @php
                $services = [
                    ['Cardiology', 'Advanced cardiac care with experienced cardiologists and modern diagnostics.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                    ['Neurology', 'Expert neurological care for brain, spine, and nervous system disorders.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['Orthopedics', 'Complete musculoskeletal care with minimally invasive surgical options.', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['Pediatrics', 'Specialized healthcare for infants, children, and adolescents.', 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
                    ['Diagnostics', 'State-of-the-art imaging and lab services with quick turnaround.', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['Emergency Care', 'Round-the-clock emergency services with rapid response teams.', 'M13 10V3L4 14h7v7l9-11h-7z'],
                ];
            @endphp

            @foreach ($services as [$name, $desc, $icon])
                <div class="card card-hover card-glass>
                    <div class="icon-box bg-brand-500 text-white">
                        <svg class="h-7 w-7" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                        </svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-neutral-900">{{ $name }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-500">{{ $desc }}</p>
                    <a href="{{ route('services') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-brand-500 transition-colors hover:text-brand-600">
                        Learn more
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endforeach

        </div>
    </div>
</section>

{{-- NEWSLETTER --}}
<section class="bg-neutral-100 py-20 sm:py-28 dark:bg-neutral-100">
    <div class="container-page">
        <div class="cta-banner">
            <div class="absolute -top-20 -right-20 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-20 -left-20 h-48 w-48 rounded-full border border-white/10"></div>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-white sm:text-4xl">Stay Updated</h2>
            <p class="mt-4 text-base text-white/80 sm:text-lg">Be the first to know when we launch. Subscribe for updates and exclusive early access.</p>
            <div class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row">
                <a href="mailto:shubhamintlhospital@gmail.com" class="btn bg-white text-brand-600 hover:bg-neutral-100 focus-visible:ring-white flex-1 font-medium">
                    <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Get In Touch
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
