<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){
            var s = localStorage.getItem('theme');
            if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches))
                document.documentElement.classList.add('dark');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Components — Lis Component System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans flex items-center justify-center min-h-screen">
    <div class="max-w-lg mx-auto text-center px-4">
        <div class="flex items-center justify-center gap-2 mb-6">
            <a href="/" class="flex h-10 w-10 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-sm font-bold text-white shadow-sm">L</a>
            <span class="text-lg font-semibold">Component Atlas</span>
        </div>
        <h1 class="text-3xl font-bold tracking-tight">🧩 34 Components</h1>
        <p class="mt-3 text-sm text-base-content/60 leading-relaxed">
            Buttons, Cards, Modals, Alerts, Tabs, Accordions, Inputs, Charts, and more —<br>
            all with interactive demos and copyable code.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="/components-demo" class="rounded-field bg-primary px-6 py-3 text-sm font-medium text-primary-content hover:bg-primary/80 transition-all shadow-sm">Browse All Components →</a>
            <a href="/docs" class="rounded-field border border-base-300 bg-base-100 px-6 py-3 text-sm font-medium text-base-content/70 hover:bg-base-200 transition-all">Read Documentation</a>
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-2 text-xs text-base-content/40">
            <span class="rounded-selector bg-base-200 px-2.5 py-1">🔘 x-button</span>
            <span class="rounded-selector bg-base-200 px-2.5 py-1">🃏 x-card</span>
            <span class="rounded-selector bg-base-200 px-2.5 py-1">📊 x-line-chart</span>
            <span class="rounded-selector bg-base-200 px-2.5 py-1">💬 x-modal</span>
            <span class="rounded-selector bg-base-200 px-2.5 py-1">📑 x-tabs</span>
            <span class="rounded-selector bg-base-200 px-2.5 py-1">+29 more</span>
        </div>
    </div>
</body>
</html>