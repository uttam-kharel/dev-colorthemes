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
    <title>Pricing — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .pricing-card { transition: transform 0.3s, box-shadow 0.3s; }
        .pricing-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.1); }
        .pricing-popular { transform: scale(1.05); }
        .pricing-popular:hover { transform: scale(1.05) translateY(-4px); }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Pricing</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/examples" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Examples</a>
                <a href="/components" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Components</a>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme-class',d.className);" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-20">
        <div class="text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Pricing</span>
            <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">Simple, <span class="text-primary">Transparent</span> Pricing</h1>
            <p class="mx-auto mt-3 max-w-xl text-base text-base-content/60">Choose the plan that fits your needs. No hidden fees. Upgrade or cancel anytime.</p>
            <div class="mt-6 inline-flex items-center gap-3 rounded-field bg-base-200 p-1">
                <button id="monthly-btn" class="rounded-field bg-base-100 px-4 py-2 text-xs font-medium text-base-content shadow-sm" onclick="toggleBilling('monthly')">Monthly</button>
                <button id="yearly-btn" class="rounded-field px-4 py-2 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content" onclick="toggleBilling('yearly')">Yearly <span class="rounded-selector bg-success/10 px-1.5 py-0.5 text-[10px] text-success">Save 20%</span></button>
            </div>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3 items-start">
            {{-- Starter --}}
            <div class="pricing-card rounded-box border border-base-200 bg-base-100 p-8 shadow-card">
                <h3 class="text-lg font-semibold">Starter</h3>
                <p class="mt-1 text-xs text-base-content/50">For individuals getting started</p>
                <div class="mt-6 flex items-baseline gap-1">
                    <span class="text-4xl font-bold">$<span class="price">19</span></span>
                    <span class="text-xs text-base-content/40">/month</span>
                </div>
                <ul class="mt-6 space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">5 projects</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">10GB storage</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Basic analytics</span></li>
                    <li class="flex items-center gap-2"><span class="text-base-content/20">✕</span> <span class="text-base-content/40">Priority support</span></li>
                    <li class="flex items-center gap-2"><span class="text-base-content/20">✕</span> <span class="text-base-content/40">Advanced features</span></li>
                </ul>
                <button class="mt-8 w-full rounded-field border border-base-300 bg-base-100 py-3 text-sm font-medium text-base-content transition-all hover:bg-base-200">Get Started</button>
            </div>

            {{-- Professional (Popular) --}}
            <div class="pricing-card pricing-popular rounded-box border-2 border-primary bg-base-100 p-8 shadow-lg">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Professional</h3>
                    <span class="rounded-selector bg-primary px-3 py-1 text-[10px] font-medium text-primary-content">Most Popular</span>
                </div>
                <p class="mt-1 text-xs text-base-content/50">For growing teams and businesses</p>
                <div class="mt-6 flex items-baseline gap-1">
                    <span class="text-4xl font-bold">$<span class="price">49</span></span>
                    <span class="text-xs text-base-content/40">/month</span>
                </div>
                <ul class="mt-6 space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Unlimited projects</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">50GB storage</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Advanced analytics</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Priority email support</span></li>
                    <li class="flex items-center gap-2"><span class="text-base-content/20">✕</span> <span class="text-base-content/40">API access</span></li>
                </ul>
                <button class="mt-8 w-full rounded-field bg-primary py-3 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Start Free Trial</button>
            </div>

            {{-- Enterprise --}}
            <div class="pricing-card rounded-box border border-base-200 bg-base-100 p-8 shadow-card">
                <h3 class="text-lg font-semibold">Enterprise</h3>
                <p class="mt-1 text-xs text-base-content/50">For large organizations</p>
                <div class="mt-6 flex items-baseline gap-1">
                    <span class="text-4xl font-bold">$<span class="price">149</span></span>
                    <span class="text-xs text-base-content/40">/month</span>
                </div>
                <ul class="mt-6 space-y-3 text-sm">
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Everything in Pro</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">500GB storage</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Custom integrations</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">24/7 phone support</span></li>
                    <li class="flex items-center gap-2"><span class="text-success">✓</span> <span class="text-base-content/70">Full API access</span></li>
                </ul>
                <button class="mt-8 w-full rounded-field bg-neutral py-3 text-sm font-medium text-neutral-content transition-all hover:bg-neutral/80">Contact Sales</button>
            </div>
        </div>

        {{-- Feature Comparison Table --}}
        <section class="mt-16">
            <h2 class="text-center text-lg font-semibold">📊 Feature Comparison</h2>
            <div class="mt-6 overflow-x-auto rounded-box border border-base-200">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-base-200 bg-base-200/50 text-left text-base-content/60">
                            <th class="px-5 py-3 font-medium">Feature</th>
                            <th class="px-5 py-3 font-medium text-center">Starter</th>
                            <th class="px-5 py-3 font-medium text-center bg-primary/5">Professional</th>
                            <th class="px-5 py-3 font-medium text-center">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-200">
                        <tr><td class="px-5 py-3 text-base-content/70">Projects</td><td class="px-5 py-3 text-center">5</td><td class="px-5 py-3 text-center bg-primary/5 font-medium">Unlimited</td><td class="px-5 py-3 text-center">Unlimited</td></tr>
                        <tr><td class="px-5 py-3 text-base-content/70">Storage</td><td class="px-5 py-3 text-center">10GB</td><td class="px-5 py-3 text-center bg-primary/5 font-medium">50GB</td><td class="px-5 py-3 text-center">500GB</td></tr>
                        <tr><td class="px-5 py-3 text-base-content/70">Team Members</td><td class="px-5 py-3 text-center">1</td><td class="px-5 py-3 text-center bg-primary/5 font-medium">5</td><td class="px-5 py-3 text-center">Unlimited</td></tr>
                        <tr><td class="px-5 py-3 text-base-content/70">Analytics</td><td class="px-5 py-3 text-center">Basic</td><td class="px-5 py-3 text-center bg-primary/5 font-medium">Advanced</td><td class="px-5 py-3 text-center">Custom</td></tr>
                        <tr><td class="px-5 py-3 text-base-content/70">Support</td><td class="px-5 py-3 text-center">Email</td><td class="px-5 py-3 text-center bg-primary/5 font-medium">Priority</td><td class="px-5 py-3 text-center">24/7 Phone</td></tr>
                        <tr><td class="px-5 py-3 text-base-content/70">API Access</td><td class="px-5 py-3 text-center text-base-content/30">—</td><td class="px-5 py-3 text-center bg-primary/5 text-base-content/30">—</td><td class="px-5 py-3 text-center font-medium">✓</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- FAQ Teaser --}}
        <section class="mt-16 text-center">
            <p class="text-sm text-base-content/60">Have questions? Check our <a href="/faq" class="text-primary hover:underline">FAQ</a> or <a href="/contact" class="text-primary hover:underline">contact us</a>.</p>
        </section>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Pricing Page · Lis Design System · 3 tiers · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        function toggleBilling(type) {
            var monthly = document.getElementById('monthly-btn');
            var yearly = document.getElementById('yearly-btn');
            var prices = document.querySelectorAll('.price');
            if(type === 'monthly') {
                monthly.className = 'rounded-field bg-base-100 px-4 py-2 text-xs font-medium text-base-content shadow-sm';
                yearly.className = 'rounded-field px-4 py-2 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content';
                prices.forEach(function(p,i){p.textContent = ['19','49','149'][i];});
            } else {
                yearly.className = 'rounded-field bg-base-100 px-4 py-2 text-xs font-medium text-base-content shadow-sm';
                monthly.className = 'rounded-field px-4 py-2 text-xs font-medium text-base-content/60 transition-colors hover:text-base-content';
                prices.forEach(function(p,i){p.textContent = ['15','39','119'][i];});
            }
        }
    </script>
    @include('partials.toast')
</body>
</html>
