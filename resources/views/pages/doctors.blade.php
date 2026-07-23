@extends('layouts.public', ['title' => 'Shubham International Hospital — Our Doctors'])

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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Our Team
        </span>
        <h1 class="font-display mt-4 text-4xl font-semibold tracking-tight text-neutral-900 sm:text-5xl">Meet Our Expert Doctors</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-neutral-500">Our team of highly qualified and experienced medical professionals is dedicated to providing the highest standard of care.</p>
    </div>
</section>

{{-- DOCTORS GRID --}}
<section class="pb-20 sm:pb-28">
    <div class="container-page">
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @php
                $doctors = [
                    ['Dr. Rajesh Sharma', 'Cardiology', 'bg-red-500', '25+ years', 'Renowned cardiologist specializing in interventional cardiology and heart failure management.'],
                    ['Dr. Priya Patel', 'Neurology', 'bg-purple-500', '18+ years', 'Expert neurologist with advanced training in stroke treatment and neurodegenerative disorders.'],
                    ['Dr. Amit Verma', 'Orthopedics', 'bg-amber-500', '20+ years', 'Leading orthopedic surgeon specializing in joint replacements and sports medicine.'],
                    ['Dr. Sneha Gupta', 'Pediatrics', 'bg-pink-500', '15+ years', 'Compassionate pediatrician dedicated to child health and developmental care.'],
                    ['Dr. Vikram Singh', 'Ophthalmology', 'bg-indigo-500', '22+ years', 'Experienced eye surgeon specializing in cataract, LASIK, and retinal procedures.'],
                    ['Dr. Ananya Reddy', 'Dentistry', 'bg-teal-500', '12+ years', 'Skilled dentist offering comprehensive care from preventive to cosmetic dentistry.'],
                    ['Dr. Sunil Mehta', 'Pulmonology', 'bg-sky-500', '19+ years', 'Senior pulmonologist specializing in respiratory diseases and sleep medicine.'],
                    ['Dr. Kavita Joshi', 'Gynecology', 'bg-rose-500', '16+ years', 'Dedicated gynecologist providing comprehensive women\'s health services.'],
                    ['Dr. Arjun Nair', 'General Surgery', 'bg-cyan-500', '24+ years', 'Highly skilled general surgeon with expertise in minimally invasive and laparoscopic surgeries.'],
                ];
            @endphp

            @foreach ($doctors as [$name, $specialty, $color, $exp, $desc])
                <div class="card card-hover card-glass">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full {{ $color }} text-white text-xl font-bold shadow-sm transition-transform group-hover:scale-110">
                        {{ implode('', array_map(fn($n) => $n[0], explode(' ', $name))) }}
                    </div>
                    <h3 class="font-display mt-5 text-lg font-semibold text-neutral-900">{{ $name }}</h3>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-medium text-brand-500">{{ $specialty }}</span>
                    <span class="ml-2 text-xs font-medium text-neutral-400 dark:text-neutral-500">{{ $exp }}</span>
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
            <h2 class="font-display text-3xl font-semibold tracking-tight text-white sm:text-4xl">Looking for a Specialist?</h2>
            <p class="mt-4 text-base text-white/80 sm:text-lg">Book an appointment with any of our expert doctors today.</p>
            <div class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row">
                <a href="{{ route('contact') }}" class="btn bg-white text-brand-600 hover:bg-neutral-100 focus-visible:ring-white flex-1 font-medium">Book Appointment</a>
            </div>
        </div>
    </div>
</section>

@endsection
