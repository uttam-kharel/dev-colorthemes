<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){var s=localStorage.getItem('theme-class');if(s&&s!=='light'){s.split(' ').forEach(function(c){document.documentElement.classList.add(c);});}else if(window.matchMedia('(prefers-color-scheme:dark)').matches){document.documentElement.classList.add('dark');}})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Contact Us — Shubham International</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">SI</a>
                <span class="text-sm font-semibold">Shubham International</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/services" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Services</a>
                <a href="/doctors" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Doctors</a>
                <a href="/departments" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Departments</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Contact</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Get In <span class="text-primary">Touch</span></h1>
            <p class="mx-auto mt-3 max-w-lg text-sm text-base-content/60">We're here to help. Reach out for appointments, inquiries, or emergency care.</p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            {{-- Contact Form --}}
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm">
                <h2 class="font-semibold">📝 Send Us a Message</h2>
                <p class="text-xs text-base-content/50 mt-1">We'll respond within 24 hours</p>
                <form class="mt-6 space-y-4" onsubmit="event.preventDefault(); toast('Message sent successfully! We will contact you soon.'); this.reset();">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="block text-xs font-medium text-base-content/70 mb-1">Full Name <span class="text-error">*</span></label><input type="text" required placeholder="John Doe" class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                        <div><label class="block text-xs font-medium text-base-content/70 mb-1">Email <span class="text-error">*</span></label><input type="email" required placeholder="john@example.com" class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    </div>
                    <div><label class="block text-xs font-medium text-base-content/70 mb-1">Phone</label><input type="tel" placeholder="+1 (555) 123-4567" class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    <div><label class="block text-xs font-medium text-base-content/70 mb-1">Subject</label><select class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20"><option>General Inquiry</option><option>Appointment Booking</option><option>Medical Records</option><option>Insurance & Billing</option><option>Feedback</option><option>Emergency</option></select></div>
                    <div><label class="block text-xs font-medium text-base-content/70 mb-1">Message <span class="text-error">*</span></label><textarea rows="4" required placeholder="How can we help you?" class="w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20 resize-y"></textarea></div>
                    <button type="submit" class="rounded-field bg-primary px-6 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80 transition-colors w-full sm:w-auto">Send Message →</button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="space-y-6">
                <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm">
                    <h2 class="font-semibold">📍 Visit Us</h2>
                    <div class="mt-4 space-y-4">
                        <div class="flex items-start gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-lg">📍</span><div><p class="text-sm font-medium">Address</p><p class="text-xs text-base-content/60">123 Healthcare Avenue, Medical District, City 123456</p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-secondary/10 text-lg">📞</span><div><p class="text-sm font-medium">Phone</p><p class="text-xs text-base-content/60">Emergency: <strong class="text-error">+1 (555) 911-0000</strong></p><p class="text-xs text-base-content/60">Reception: +1 (555) 123-4567</p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent/10 text-lg">✉️</span><div><p class="text-sm font-medium">Email</p><p class="text-xs text-base-content/60">info@shubhaminternational.com</p><p class="text-xs text-base-content/60">appointments@shubhaminternational.com</p></div></div>
                        <div class="flex items-start gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-info/10 text-lg">🕐</span><div><p class="text-sm font-medium">Hours</p><p class="text-xs text-base-content/60">Mon - Sat: 8:00 AM - 8:00 PM</p><p class="text-xs text-base-content/60">Sunday: 10:00 AM - 4:00 PM</p><p class="text-xs text-base-content/60">Emergency: 24/7</p></div></div>
                    </div>
                </div>

                {{-- Map Placeholder --}}
                <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                    <div class="h-48 bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center text-base-content/30">
                        <div class="text-center"><span class="text-3xl">🗺️</span><p class="mt-2 text-xs">Map Integration Here</p><p class="text-[10px] text-base-content/20">Google Maps / OpenStreetMap</p></div>
                    </div>
                </div>

                {{-- Social --}}
                <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                    <h3 class="text-sm font-semibold">Follow Us</h3>
                    <div class="mt-3 flex gap-3">
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-base-200 text-base-content/60 hover:bg-primary hover:text-primary-content transition-all text-sm" title="Facebook">f</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-base-200 text-base-content/60 hover:bg-primary hover:text-primary-content transition-all text-sm" title="Twitter">𝕏</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-base-200 text-base-content/60 hover:bg-primary hover:text-primary-content transition-all text-sm" title="Instagram">📷</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-base-200 text-base-content/60 hover:bg-primary hover:text-primary-content transition-all text-sm" title="LinkedIn">in</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-base-200 text-base-content/60 hover:bg-primary hover:text-primary-content transition-all text-sm" title="YouTube">▶</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Shubham International · Contact Us · 24/7 Emergency Services</p>
        </div>
    </footer>

    <script>
    function toast(msg) {
        if(window.Alpine) { window.Alpine.store('app').addToast(msg, 'success'); }
    }
    </script>

    @include('partials.toast')
</body>
</html>
