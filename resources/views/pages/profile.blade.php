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
    <title>Profile — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .profile-tab { transition: all 0.2s; }
        .profile-tab.active { background: var(--color-primary); color: var(--color-primary-content); }
        .profile-section { display: none; }
        .profile-section.active { display: block; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Profile</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/pricing" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Pricing</a>
                <a href="/gallery" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Gallery</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        {{-- Profile Header --}}
        <div class="rounded-box border border-base-200 bg-base-100 p-6 sm:p-8 shadow-card">
            <div class="flex flex-col items-center gap-4 sm:flex-row sm:gap-6">
                <div class="relative">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-primary text-2xl font-bold text-primary-content">JD</div>
                    <span class="absolute bottom-1 right-1 h-4 w-4 rounded-full border-2 border-base-100 bg-success"></span>
                </div>
                <div class="text-center sm:text-left flex-1">
                    <h1 class="text-xl font-bold">Jane Doe</h1>
                    <p class="text-sm text-base-content/60">Senior UX Designer at Design Co.</p>
                    <div class="mt-2 flex flex-wrap justify-center sm:justify-start gap-3 text-xs text-base-content/50">
                        <span>✉ jane@example.com</span>
                        <span>📍 San Francisco, CA</span>
                        <span>🎂 Joined Dec 2024</span>
                    </div>
                </div>
                <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80">Edit Profile</button>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold">142</p><p class="text-xs text-base-content/50">Projects</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold">2.8k</p><p class="text-xs text-base-content/50">Followers</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold">56</p><p class="text-xs text-base-content/50">Articles</p></div>
            <div class="rounded-box border border-base-200 bg-base-100 p-4 text-center shadow-sm"><p class="text-2xl font-bold">98%</p><p class="text-xs text-base-content/50">Satisfaction</p></div>
        </div>

        {{-- Tabs + Content --}}
        <div class="mt-8 flex flex-wrap gap-1">
            <button class="profile-tab active rounded-field px-4 py-2 text-xs font-medium bg-primary text-primary-content" onclick="switchTab(this,'tab-about')">About</button>
            <button class="profile-tab rounded-field px-4 py-2 text-xs font-medium text-base-content/60 hover:text-base-content" onclick="switchTab(this,'tab-activity')">Activity</button>
            <button class="profile-tab rounded-field px-4 py-2 text-xs font-medium text-base-content/60 hover:text-base-content" onclick="switchTab(this,'tab-settings')">Settings</button>
            <button class="profile-tab rounded-field px-4 py-2 text-xs font-medium text-base-content/60 hover:text-base-content" onclick="switchTab(this,'tab-security')">Security</button>
        </div>

        {{-- About --}}
        <div id="tab-about" class="profile-section active mt-6 space-y-4">
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <h3 class="font-semibold">📝 Bio</h3>
                <p class="mt-2 text-sm text-base-content/70 leading-relaxed">Senior UX Designer with 8+ years of experience creating intuitive digital products. Passionate about design systems, accessibility, and data-driven design. Currently leading the design system initiative at Design Co., helping teams ship consistent, accessible user interfaces.</p>
            </div>
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <h3 class="font-semibold">🛠 Skills</h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">UX Design</span>
                    <span class="rounded-selector bg-secondary/10 px-3 py-1 text-xs font-medium text-secondary">Design Systems</span>
                    <span class="rounded-selector bg-accent/10 px-3 py-1 text-xs font-medium text-accent">Figma</span>
                    <span class="rounded-selector bg-info/10 px-3 py-1 text-xs font-medium text-info">Prototyping</span>
                    <span class="rounded-selector bg-success/10 px-3 py-1 text-xs font-medium text-success">User Research</span>
                    <span class="rounded-selector bg-warning/10 px-3 py-1 text-xs font-medium text-warning">Accessibility</span>
                    <span class="rounded-selector bg-neutral/10 px-3 py-1 text-xs font-medium text-neutral">Tailwind CSS</span>
                </div>
            </div>
        </div>

        {{-- Activity --}}
        <div id="tab-activity" class="profile-section mt-6">
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <h3 class="font-semibold">⏱ Recent Activity</h3>
                <div class="mt-4 space-y-4">
                    <div class="flex items-start gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs">📝</span><div><p class="text-sm font-medium">Published new article</p><p class="text-xs text-base-content/50">The Power of Design Tokens · 2 hours ago</p></div></div>
                    <div class="flex items-start gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-secondary/10 text-xs">⭐</span><div><p class="text-sm font-medium">Completed project milestone</p><p class="text-xs text-base-content/50">Theme Builder v2.0 · 1 day ago</p></div></div>
                    <div class="flex items-start gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent/10 text-xs">🤝</span><div><p class="text-sm font-medium">Joined new team</p><p class="text-xs text-base-content/50">Design Systems Guild · 3 days ago</p></div></div>
                    <div class="flex items-start gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-success/10 text-xs">✓</span><div><p class="text-sm font-medium">Completed accessibility audit</p><p class="text-xs text-base-content/50">All components now WCAG 2.1 compliant · 5 days ago</p></div></div>
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div id="tab-settings" class="profile-section mt-6">
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <h3 class="font-semibold">⚙ Profile Settings</h3>
                <div class="mt-4 space-y-4">
                    <div><label class="text-xs font-medium text-base-content/70">Display Name</label><input type="text" value="Jane Doe" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    <div><label class="text-xs font-medium text-base-content/70">Email</label><input type="email" value="jane@example.com" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></div>
                    <div><label class="text-xs font-medium text-base-content/70">Bio</label><textarea rows="3" class="mt-1 w-full rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">Senior UX Designer...</textarea></div>
                    <div class="flex items-center justify-between"><span class="text-sm text-base-content/70">Email notifications</span><label class="relative cursor-pointer"><input type="checkbox" checked class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></label></div>
                    <button class="rounded-field bg-primary px-5 py-2.5 text-sm font-medium text-primary-content hover:bg-primary/80">Save Changes</button>
                </div>
            </div>
        </div>

        {{-- Security --}}
        <div id="tab-security" class="profile-section mt-6">
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <h3 class="font-semibold">🔒 Security</h3>
                <div class="mt-4 space-y-4">
                    <div class="flex items-center justify-between"><div><p class="text-sm font-medium">Password</p><p class="text-xs text-base-content/50">Last changed 30 days ago</p></div><button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Change</button></div>
                    <div class="flex items-center justify-between"><div><p class="text-sm font-medium">Two-Factor Authentication</p><p class="text-xs text-base-content/50">Add an extra layer of security</p></div><label class="relative cursor-pointer"><input type="checkbox" class="peer sr-only"><div class="h-6 w-11 rounded-full bg-base-300 transition-colors peer-checked:bg-primary"></div><div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-5"></div></label></div>
                    <div class="flex items-center justify-between"><div><p class="text-sm font-medium">Active Sessions</p><p class="text-xs text-base-content/50">2 active sessions</p></div><button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200">Manage</button></div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-5xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Profile Page · Lis Design System · 4 tabs · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        function switchTab(btn, tabId) {
            document.querySelectorAll('.profile-tab').forEach(function(t){t.classList.remove('active','bg-primary','text-primary-content');t.className='profile-tab rounded-field px-4 py-2 text-xs font-medium text-base-content/60 hover:text-base-content';});
            btn.classList.add('active','bg-primary','text-primary-content');
            document.querySelectorAll('.profile-section').forEach(function(s){s.classList.remove('active');});
            document.getElementById(tabId).classList.add('active');
        }
    </script>
    @include('partials.toast')
</body>
</html>
