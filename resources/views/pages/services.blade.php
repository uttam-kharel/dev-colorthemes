@extends('layouts.public', ['title' => 'Shubham International Hospital — Services'])

@section('content')

{{-- PAGE HEADER --}}
<section class="page-header bg-white dark:bg-neutral-100">
    <div class="absolute inset-0 -z-10">
        <div class="absolute -top-40 -right-40 h-[400px] w-[400px] rounded-full bg-brand-500/5 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-[300px] w-[300px] rounded-full bg-brand-500/5 blur-3xl"></div>
    </div>
    <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
        <span class="badge-pill border border-brand-500/30 bg-brand-500/5 text-sm font-medium text-brand-500">
            <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            Our Services
        </span>
        <h1 class="font-display mt-4 text-4xl font-semibold tracking-tight text-neutral-900 sm:text-5xl">Comprehensive Medical Services</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-neutral-500">From routine checkups to advanced surgeries, we offer a full spectrum of medical services with state-of-the-art technology.</p>
    </div>
</section>

{{-- SERVICES LIST --}}
<section class="pb-20 sm:pb-28">
    <div class="container-page">
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @php
                $services = [
                    ['Cardiology', 'bg-red-500', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'Advanced cardiac care with experienced cardiologists, modern diagnostics, and comprehensive treatment plans for all heart conditions.'],
                    ['Neurology', 'bg-purple-500', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'Expert neurological care for brain, spine, and nervous system disorders using cutting-edge diagnostic technologies.'],
                    ['Orthopedics', 'bg-amber-500', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'Complete musculoskeletal care from sports injuries to joint replacements with minimally invasive surgical options.'],
                    ['Pediatrics', 'bg-pink-500', 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4', 'Specialized healthcare for infants, children, and adolescents in a warm, child-friendly environment.'],
                    ['Diagnostics', 'bg-cyan-500', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'State-of-the-art diagnostic imaging and laboratory services with accurate results and quick turnaround times.'],
                    ['Emergency Care', 'bg-rose-500', 'M13 10V3L4 14h7v7l9-11h-7z', 'Round-the-clock emergency services with rapid response teams, fully equipped ambulances, and dedicated trauma care.'],
                    ['Ophthalmology', 'bg-indigo-500', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z', 'Comprehensive eye care including cataract surgery, glaucoma management, LASIK, and pediatric eye examinations.'],
                    ['Dentistry', 'bg-teal-500', 'M12 9v2m0 0v2m0-2h2m-2 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z', 'Complete dental care from routine cleanings to advanced cosmetic and restorative procedures for the whole family.'],
                    ['Pulmonology', 'bg-sky-500', 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605', 'Expert diagnosis and treatment of respiratory conditions including asthma, COPD, sleep disorders, and lung diseases.'],
                ];
            @endphp

            @foreach ($services as [$name, $color, $icon, $desc])
                <div class="card card-hover card-glass">
                    <div class="icon-box {{ $color }} text-white">
                        <svg class="h-7 w-7" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                        </svg>
                    </div>
                    <h3 class="font-display mt-6 text-lg font-semibold text-neutral-900">{{ $name }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-500">{{ $desc }}</p>
                </div>
            @endforeach

        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container-page">
        <div class="cta-banner">
            <div class="absolute -top-20 -right-20 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-20 -left-20 h-48 w-48 rounded-full border border-white/10"></div>
            <h2 class="font-display text-3xl font-semibold tracking-tight text-white sm:text-4xl">Need Personalized Care?</h2>
            <p class="mt-4 text-base text-white/80 sm:text-lg">Our team of experts is here to help. Schedule a consultation today.</p>
            <div class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row">
                <a href="{{ route('contact') }}" class="btn bg-white text-brand-600 hover:bg-neutral-100 focus-visible:ring-white flex-1 font-medium">Contact Us</a>
            </div>
        </div>
    </div>
</section>

@endsection
