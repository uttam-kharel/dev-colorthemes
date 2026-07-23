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
    <title>Our Doctors — Shubham International</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .doctor-card { transition: transform 0.2s, box-shadow 0.2s; }
        .doctor-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.08); }
    </style>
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
                <a href="/departments" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Departments</a>
                <a href="/contact" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Contact</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Our Team</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Meet Our <span class="text-primary">Specialists</span></h1>
            <p class="mx-auto mt-3 max-w-xl text-sm text-base-content/60">Highly qualified doctors with years of experience dedicated to providing the best medical care.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary cursor-pointer" onclick="filterDoctors('all',this)">All</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterDoctors('cardiology',this)">Cardiology</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterDoctors('neurology',this)">Neurology</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterDoctors('orthopedics',this)">Orthopedics</span>
                <span class="rounded-selector bg-base-200 px-3 py-1 text-xs font-medium text-base-content/60 cursor-pointer hover:bg-base-300" onclick="filterDoctors('pediatrics',this)">Pediatrics</span>
            </div>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" id="doctors-grid">
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="cardiology">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-primary/10 text-2xl font-bold text-primary">DC</div>
                    <h3 class="mt-4 font-semibold">Dr. David Chen</h3>
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary mt-1">Cardiology</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, FACC — 18 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Specializes in interventional cardiology and heart failure management.</p>
                    <button onclick="toast('Appointment requested with Dr. David Chen')" class="mt-4 w-full rounded-field bg-primary py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">Book Appointment</button>
                </div>
            </div>
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="neurology">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-secondary/10 text-2xl font-bold text-secondary">SP</div>
                    <h3 class="mt-4 font-semibold">Dr. Sarah Patel</h3>
                    <span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] font-medium text-secondary mt-1">Neurology</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, PhD — 15 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Expert in stroke treatment, epilepsy management, and neurodegenerative disorders.</p>
                    <button onclick="toast('Appointment requested with Dr. Sarah Patel')" class="mt-4 w-full rounded-field bg-secondary py-2 text-xs font-medium text-secondary-content hover:bg-secondary/80 transition-colors">Book Appointment</button>
                </div>
            </div>
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="orthopedics">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-accent/10 text-2xl font-bold text-accent">MJ</div>
                    <h3 class="mt-4 font-semibold">Dr. Marcus Johnson</h3>
                    <span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] font-medium text-accent mt-1">Orthopedics</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, FACS — 20 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Specializes in joint replacement, sports medicine, and trauma surgery.</p>
                    <button onclick="toast('Appointment requested with Dr. Marcus Johnson')" class="mt-4 w-full rounded-field bg-accent py-2 text-xs font-medium text-accent-content hover:bg-accent/80 transition-colors">Book Appointment</button>
                </div>
            </div>
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="pediatrics">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-info/10 text-2xl font-bold text-info">EM</div>
                    <h3 class="mt-4 font-semibold">Dr. Emily Martinez</h3>
                    <span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] font-medium text-info mt-1">Pediatrics</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, FAAP — 12 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★☆</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Dedicated to children's health with a gentle, family-centered approach.</p>
                    <button onclick="toast('Appointment requested with Dr. Emily Martinez')" class="mt-4 w-full rounded-field bg-info py-2 text-xs font-medium text-info-content hover:bg-info/80 transition-colors">Book Appointment</button>
                </div>
            </div>
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="cardiology">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-success/10 text-2xl font-bold text-success">AK</div>
                    <h3 class="mt-4 font-semibold">Dr. Anita Kumar</h3>
                    <span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] font-medium text-success mt-1">Cardiology</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, FACC — 14 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Expert in pediatric cardiology and non-invasive cardiac imaging.</p>
                    <button onclick="toast('Appointment requested with Dr. Anita Kumar')" class="mt-4 w-full rounded-field bg-success py-2 text-xs font-medium text-success-content hover:bg-success/80 transition-colors">Book Appointment</button>
                </div>
            </div>
            <div class="doctor-card rounded-box border border-base-200 bg-base-100 p-6 shadow-sm" data-dept="neurology">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-warning/10 text-2xl font-bold text-warning">RW</div>
                    <h3 class="mt-4 font-semibold">Dr. Robert Williams</h3>
                    <span class="rounded-selector bg-warning/10 px-2 py-0.5 text-[10px] font-medium text-warning mt-1">Neurology</span>
                    <p class="mt-2 text-xs text-base-content/60">MD, FAAN — 22 years experience</p>
                    <div class="mt-3 flex items-center gap-1 text-[10px] text-warning">★★★★★</div>
                    <p class="mt-3 text-xs text-base-content/50 leading-relaxed">Specializes in neurosurgery, brain tumors, and spinal cord disorders.</p>
                    <button onclick="toast('Appointment requested with Dr. Robert Williams')" class="mt-4 w-full rounded-field bg-warning py-2 text-xs font-medium text-warning-content hover:bg-warning/80 transition-colors">Book Appointment</button>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Shubham International · 45+ Specialists · Committed to Excellence</p>
        </div>
    </footer>

    <script>
    function filterDoctors(category, btn) {
        document.querySelectorAll('[class*=\"rounded-selector\"][class*=\"cursor-pointer\"]').forEach(function(t){
            t.classList.remove('bg-primary/10','text-primary');
            t.classList.add('bg-base-200','text-base-content/60');
        });
        if(btn) { btn.classList.remove('bg-base-200','text-base-content/60'); btn.classList.add('bg-primary/10','text-primary'); }
        document.querySelectorAll('#doctors-grid > div').forEach(function(card){
            if(category === 'all') card.style.display = '';
            else card.style.display = card.dataset.dept === category ? '' : 'none';
        });
    }
    function toast(msg) {
        if(window.Alpine) { window.Alpine.store('app').addToast(msg, 'primary'); }
        else { alert(msg); }
    }
    </script>

    @include('partials.toast')
</body>
</html>
