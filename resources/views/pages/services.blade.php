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
    <title>Services — Shubham International</title>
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
                <a href="/doctors" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Doctors</a>
                <a href="/departments" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Departments</a>
                <a href="/contact" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Contact</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Our Services</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Comprehensive <span class="text-primary">Healthcare</span> Services</h1>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-base-content/60">Providing world-class medical care with compassion, integrity, and excellence across multiple specialties.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-primary/10 text-2xl">❤️</div>
                <h3 class="mt-4 font-semibold">Cardiology</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Advanced cardiac care including diagnostics, interventional cardiology, and heart surgery with state-of-the-art equipment.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 12 Specialists</span><span>·</span><span>🕐 24/7 Emergency</span></div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-secondary/10 text-2xl">🧠</div>
                <h3 class="mt-4 font-semibold">Neurology</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Comprehensive neurological care for brain, spine, and nervous system disorders with advanced diagnostic technology.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 8 Specialists</span><span>·</span><span>🕐 Mon-Sat</span></div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-accent/10 text-2xl">🦴</div>
                <h3 class="mt-4 font-semibold">Orthopedics</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Expert care for bones, joints, and muscles including joint replacement, sports medicine, and trauma surgery.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 10 Specialists</span><span>·</span><span>🕐 Mon-Sat</span></div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-info/10 text-2xl">👶</div>
                <h3 class="mt-4 font-semibold">Pediatrics</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Complete healthcare for children from newborns to adolescents with a gentle, child-friendly approach.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 6 Specialists</span><span>·</span><span>🕐 24/7 Emergency</span></div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-success/10 text-2xl">👁️</div>
                <h3 class="mt-4 font-semibold">Ophthalmology</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Advanced eye care including cataract surgery, LASIK, glaucoma management, and pediatric eye care.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 5 Specialists</span><span>·</span><span>🕐 Mon-Sat</span></div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex h-14 w-14 items-center justify-center rounded-field bg-warning/10 text-2xl">🦷</div>
                <h3 class="mt-4 font-semibold">Dentistry</h3>
                <p class="mt-2 text-xs text-base-content/60 leading-relaxed">Complete dental care from routine checkups to cosmetic dentistry, orthodontics, and oral surgery.</p>
                <div class="mt-4 flex items-center gap-2 text-xs text-base-content/40"><span>👨‍⚕️ 4 Specialists</span><span>·</span><span>🕐 Mon-Sat</span></div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="mt-12 rounded-box bg-gradient-to-r from-primary/10 to-secondary/10 p-8 text-center border border-primary/20">
            <h2 class="text-xl font-bold">Need Emergency Care?</h2>
            <p class="mt-2 text-sm text-base-content/60">Our emergency department is open 24/7 with rapid response teams ready to help.</p>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <a href="/contact" class="rounded-field bg-primary px-6 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80 transition-colors">Contact Us</a>
                <a href="/doctors" class="rounded-field border border-base-300 bg-base-100 px-6 py-2.5 text-sm font-medium text-base-content hover:bg-base-200 transition-colors">Find a Doctor</a>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Shubham International · Comprehensive Healthcare Services · Built with ❤️</p>
        </div>
    </footer>

    @include('partials.toast')
</body>
</html>
