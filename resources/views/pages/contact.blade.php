@extends('layouts.public', ['title' => 'Shubham International Hospital — Contact Us'])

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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Get in Touch
        </span>
        <h1 class="font-display mt-4 text-4xl font-semibold tracking-tight text-neutral-900 sm:text-5xl">Contact Us</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-neutral-500">We're here to help. Whether you need to book an appointment, have a question about our services, or want to reach a specific department — don't hesitate to get in touch.</p>
    </div>
</section>

{{-- CONTACT --}}
<section class="pb-20 sm:pb-28">
    <div class="container-page">
        <div class="mt-14 grid gap-12 lg:grid-cols-2">

            {{-- Contact Info --}}
            <div>
                <h2 class="font-display text-2xl font-semibold text-neutral-900">Get In Touch</h2>
                <p class="mt-2 text-neutral-500">Fill out the form and our team will get back to you within 24 hours.</p>

                <div class="mt-8 space-y-6">

                    @php $contacts = [
                        ['Address', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', '123 Healthcare Avenue, Medical District,<br>New Delhi — 110001, India'],
                        ['Phone', 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'Emergency: <a href="tel:+919999999999" class="font-medium text-brand-500 hover:text-brand-600">+91 99999 99999</a><br>Reception: <a href="tel:+911234567890" class="font-medium text-brand-500 hover:text-brand-600">+91 12345 67890</a>'],
                        ['Email', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', '<a href="mailto:shubhamintlhospital@gmail.com" class="font-medium text-brand-500 hover:text-brand-600">shubhamintlhospital@gmail.com</a>'],
                        ['Working Hours', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'Emergency: <span class="font-medium text-green-600">24/7</span><br>OPD: Mon — Sat, 9:00 AM — 7:00 PM<br>Sunday: 10:00 AM — 2:00 PM'],
                    ]; @endphp

                    @foreach ($contacts as [$title, $icon, $detail])
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-500/10 text-brand-500">
                                <svg class="h-6 w-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-display font-semibold text-neutral-900">{{ $title }}</h3>
                                <p class="mt-1 text-sm text-neutral-500">{!! $detail !!}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- Contact Form --}}
            <div class="card rounded-2xl border border-neutral-200/80 bg-white p-8 shadow-sm dark:bg-surface">
                <h2 class="font-display text-xl font-semibold text-neutral-900">Send Us a Message</h2>

                <form action="mailto:shubhamintlhospital@gmail.com" method="get" enctype="text/plain" class="mt-6 space-y-5">

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-600">Full Name</label>
                            <input type="text" id="name" name="name" required
                                class="form-input form-field" />
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-neutral-700 dark:text-neutral-600">Email Address</label>
                            <input type="email" id="email" name="email" required
                                class="form-input form-field" />
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-neutral-700 dark:text-neutral-600">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            class="form-input form-field" />
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-neutral-700 dark:text-neutral-600">Subject</label>
                        <select id="subject" name="subject"
                            class="form-select form-field">
                            <option value="">Select a topic...</option>
                            <option value="appointment">Book an Appointment</option>
                            <option value="inquiry">General Inquiry</option>
                            <option value="feedback">Feedback / Complaint</option>
                            <option value="billing">Billing / Insurance</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-neutral-700 dark:text-neutral-600">Message</label>
                        <textarea id="message" name="message" rows="4" required
                            class="form-textarea form-field"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-full justify-center">
                        <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Send Message
                    </button>

                </form>
            </div>

        </div>
    </div>
</section>

@endsection
