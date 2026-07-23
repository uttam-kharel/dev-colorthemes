@extends('layouts.admin', ['title' => 'Dashboard — Admin'])

@section('page-title', 'Dashboard')

@section('content')

{{-- Stats cards --}}
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
    @php $stats = [
        ['Total Appointments', '156', 'bg-brand-500/10 text-brand-500', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['Patients Today', '24', 'bg-green-500/10 text-green-600', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['Available Doctors', '18', 'bg-amber-500/10 text-amber-600', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['Pending Reports', '7', 'bg-red-500/10 text-red-600', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ]; @endphp

    @foreach ($stats as [$label, $value, $color, $icon])
        <div class="admin-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-500">{{ $label }}</p>
                    <p class="font-display mt-1 text-3xl font-bold text-neutral-900">{{ $value }}</p>
                </div>
                <div class="icon-box-sm {{ $color }}">
                    <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                    </svg>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Recent appointments table --}}
<div class="mt-8 admin-card">
    <h2 class="heading-md">Recent Appointments</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="table w-full">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-neutral-500">Patient</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-neutral-500">Doctor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-neutral-500">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-neutral-500">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200/80 dark:divide-neutral-200">
                @php $appointments = [
                    ['Rahul Sharma', 'Dr. Rajesh Sharma', '2026-07-25', 'Confirmed'],
                    ['Priya Singh', 'Dr. Priya Patel', '2026-07-25', 'Pending'],
                    ['Amit Kumar', 'Dr. Amit Verma', '2026-07-26', 'Confirmed'],
                    ['Sneha Gupta', 'Dr. Sneha Gupta', '2026-07-26', 'Checked In'],
                    ['Vikram Singh', 'Dr. Vikram Singh', '2026-07-27', 'Pending'],
                ]; @endphp

                @foreach ($appointments as [$patient, $doctor, $date, $status])
                    @php
                        $statusClass = match ($status) {
                            'Confirmed' => 'bg-green-500/10 text-green-600',
                            'Pending' => 'bg-amber-500/10 text-amber-600',
                            'Checked In' => 'bg-blue-500/10 text-blue-600',
                            default => 'bg-neutral-500/10 text-neutral-600',
                        };
                    @endphp
                    <tr class="transition-colors hover:bg-neutral-50 dark:hover:bg-brand-500/5">
                        <td class="px-4 py-3 text-sm font-medium text-neutral-900">{{ $patient }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-500">{{ $doctor }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-500">{{ $date }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center rounded-full {{ $statusClass }} px-2.5 py-0.5 text-xs font-medium">{{ $status }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Quick actions --}}
<div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <a href="#" class="card card-hover flex items-center gap-4 admin-card">
        <div class="icon-box-sm bg-brand-500/10 text-brand-500">
            <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-neutral-900">New Appointment</p>
            <p class="text-xs text-neutral-500">Schedule a patient visit</p>
        </div>
    </a>
    <a href="#" class="card card-hover flex items-center gap-4 admin-card">
        <div class="icon-box-sm bg-brand-500/10 text-brand-500">
            <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-neutral-900">Add Patient</p>
            <p class="text-xs text-neutral-500">Register a new patient</p>
        </div>
    </a>
    <a href="#" class="card card-hover flex items-center gap-4 admin-card">
        <div class="icon-box-sm bg-brand-500/10 text-brand-500">
            <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-neutral-900">View Reports</p>
            <p class="text-xs text-neutral-500">Medical records & reports</p>
        </div>
    </a>
</div>

@endsection
