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
    <title>Departments — Shubham International</title>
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
                <a href="/contact" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Contact</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Departments</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Our <span class="text-primary">Departments</span></h1>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-base-content/60">State-of-the-art medical departments staffed by expert healthcare professionals.</p>
        </div>

        {{-- Stats Bar --}}
        <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-primary">12</p><p class="text-xs text-base-content/50 mt-1">Departments</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-secondary">45+</p><p class="text-xs text-base-content/50 mt-1">Specialists</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-accent">5000+</p><p class="text-xs text-base-content/50 mt-1">Patients/Year</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold text-success">98%</p><p class="text-xs text-base-content/50 mt-1">Satisfaction</p></div>
        </div>

        {{-- Department List --}}
        <div class="mt-10 space-y-4">
            <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                <button onclick="toggleDept(this)" class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-base-200/50">
                    <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-lg">❤️</span><div><span class="font-semibold">Cardiology Department</span><p class="text-xs text-base-content/50 mt-0.5">12 Specialists · 24/7 Emergency Care</p></div></div>
                    <span class="text-base-content/30 text-sm transition-transform">▼</span>
                </button>
                <div class="dept-content overflow-hidden transition-all" style="max-height:0">
                    <div class="px-6 pb-4 text-sm text-base-content/60 leading-relaxed border-t border-base-200 pt-4">
                        <p>Our cardiology department offers comprehensive cardiac care including diagnostics, interventional procedures, heart surgery, and rehabilitation. Equipped with the latest cath labs and imaging technology.</p>
                        <div class="mt-3 flex flex-wrap gap-2"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">ECG</span><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Echocardiogram</span><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Angioplasty</span><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Heart Surgery</span></div>
                    </div>
                </div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                <button onclick="toggleDept(this)" class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-base-200/50">
                    <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary/10 text-lg">🧠</span><div><span class="font-semibold">Neurology Department</span><p class="text-xs text-base-content/50 mt-0.5">8 Specialists · Advanced Neuro Imaging</p></div></div>
                    <span class="text-base-content/30 text-sm transition-transform">▼</span>
                </button>
                <div class="dept-content overflow-hidden transition-all" style="max-height:0">
                    <div class="px-6 pb-4 text-sm text-base-content/60 leading-relaxed border-t border-base-200 pt-4">
                        <p>Comprehensive neurological care for brain, spine, and nervous system disorders. Features advanced MRI, CT, and EEG technology with a dedicated stroke unit.</p>
                        <div class="mt-3 flex flex-wrap gap-2"><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Stroke Care</span><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Epilepsy</span><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Neurosurgery</span></div>
                    </div>
                </div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                <button onclick="toggleDept(this)" class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-base-200/50">
                    <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent/10 text-lg">🦴</span><div><span class="font-semibold">Orthopedics Department</span><p class="text-xs text-base-content/50 mt-0.5">10 Specialists · Joint Replacement Center</p></div></div>
                    <span class="text-base-content/30 text-sm transition-transform">▼</span>
                </button>
                <div class="dept-content overflow-hidden transition-all" style="max-height:0">
                    <div class="px-6 pb-4 text-sm text-base-content/60 leading-relaxed border-t border-base-200 pt-4">
                        <p>Expert orthopedic care including joint replacement, sports medicine, trauma surgery, and rehabilitation. Modern operating theaters with minimally invasive techniques.</p>
                        <div class="mt-3 flex flex-wrap gap-2"><span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] text-accent">Joint Replacement</span><span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] text-accent">Sports Medicine</span><span class="rounded-selector bg-accent/10 px-2 py-0.5 text-[10px] text-accent">Spine Surgery</span></div>
                    </div>
                </div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                <button onclick="toggleDept(this)" class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-base-200/50">
                    <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-info/10 text-lg">👶</span><div><span class="font-semibold">Pediatrics Department</span><p class="text-xs text-base-content/50 mt-0.5">6 Specialists · Child-Friendly Environment</p></div></div>
                    <span class="text-base-content/30 text-sm transition-transform">▼</span>
                </button>
                <div class="dept-content overflow-hidden transition-all" style="max-height:0">
                    <div class="px-6 pb-4 text-sm text-base-content/60 leading-relaxed border-t border-base-200 pt-4">
                        <p>Complete pediatric care from newborns to adolescents with a warm, child-friendly approach. Includes NICU, pediatric ICU, and child development services.</p>
                        <div class="mt-3 flex flex-wrap gap-2"><span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] text-info">NICU</span><span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] text-info">Vaccinations</span><span class="rounded-selector bg-info/10 px-2 py-0.5 text-[10px] text-info">Development</span></div>
                    </div>
                </div>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 overflow-hidden shadow-sm">
                <button onclick="toggleDept(this)" class="flex w-full items-center justify-between px-6 py-4 text-left transition-colors hover:bg-base-200/50">
                    <div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-success/10 text-lg">🔬</span><div><span class="font-semibold">Diagnostic Imaging</span><p class="text-xs text-base-content/50 mt-0.5">Advanced Radiology & Imaging Services</p></div></div>
                    <span class="text-base-content/30 text-sm transition-transform">▼</span>
                </button>
                <div class="dept-content overflow-hidden transition-all" style="max-height:0">
                    <div class="px-6 pb-4 text-sm text-base-content/60 leading-relaxed border-t border-base-200 pt-4">
                        <p>State-of-the-art diagnostic imaging with MRI, CT scans, X-ray, ultrasound, and mammography. All services with rapid reporting and digital storage.</p>
                        <div class="mt-3 flex flex-wrap gap-2"><span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">MRI</span><span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">CT Scan</span><span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">Ultrasound</span><span class="rounded-selector bg-success/10 px-2 py-0.5 text-[10px] text-success">X-Ray</span></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Shubham International · 12 Departments · Excellence in Healthcare</p>
        </div>
    </footer>

    <script>
    function toggleDept(btn) {
        var content = btn.nextElementSibling;
        var icon = btn.querySelector('span:last-child');
        var isOpen = content.style.maxHeight !== '0px' && content.style.maxHeight !== '';
        document.querySelectorAll('.dept-content').forEach(function(c){ if(c !== content) c.style.maxHeight = '0'; });
        document.querySelectorAll('.rounded-box button span:last-child').forEach(function(s){ if(s.parentElement !== btn) s.style.transform = ''; });
        content.style.maxHeight = isOpen ? '0' : content.scrollHeight + 'px';
        if(icon) icon.style.transform = isOpen ? '' : 'rotate(180deg)';
    }
    </script>

    @include('partials.toast')
</body>
</html>
