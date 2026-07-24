<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>(function(){var s=localStorage.getItem('theme');if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme:dark)').matches))document.documentElement.classList.add('dark');})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<title>Settings — Admin</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="bg-base-200 text-base-content font-sans min-h-screen">
<header class="sticky top-0 z-40 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg"><div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
<div class="flex items-center gap-3"><a href="/admin" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white">L</a><span class="text-sm font-semibold">Settings</span></div>
<div class="flex items-center gap-2"><a href="/admin" class="text-xs text-base-content/50 hover:text-base-content transition-colors">← Dashboard</a>
<button onclick="document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 transition-colors"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg></button></div></div></header>
<div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 space-y-6">
<div><h1 class="text-2xl font-bold">Settings</h1><p class="text-sm text-base-content/50">Manage application settings</p></div>
<div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm mb-4">General Settings</h3><div class="space-y-4">
<div class="flex items-center justify-between"><div><p class="text-xs font-medium">Site Name</p><p class="text-[10px] text-base-content/40">The name of your application</p></div><input type="text" value="Lis System" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs w-48 text-right" /></div>
<div class="flex items-center justify-between"><div><p class="text-xs font-medium">Maintenance Mode</p><p class="text-[10px] text-base-content/40">Disable public access to the site</p></div><x-input name="maintenance" type="toggle" /></div>
<div class="flex items-center justify-between"><div><p class="text-xs font-medium">Dark Mode Default</p><p class="text-[10px] text-base-content/40">Use dark mode as the default theme</p></div><x-input name="dark-default" type="toggle" /></div>
<div class="flex items-center justify-between"><div><p class="text-xs font-medium">Email Notifications</p><p class="text-[10px] text-base-content/40">Send email alerts for key events</p></div><x-input name="email-notif" type="toggle" checked /></div>
</div><div class="mt-6 flex justify-end gap-3"><button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium hover:bg-base-200 transition-colors">Cancel</button><button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">Save Settings</button></div></div>
<div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm mb-4">Danger Zone</h3><p class="text-xs text-base-content/50 mb-4">Actions here are irreversible. Proceed with caution.</p>
<div class="flex items-center justify-between p-3 rounded-lg border border-error/20 bg-error/5"><div><p class="text-xs font-medium text-error">Reset All Data</p><p class="text-[10px] text-base-content/40">This will delete all application data</p></div><button class="rounded-field bg-error px-4 py-2 text-xs font-medium text-error-content hover:bg-error/80 transition-colors">Reset</button></div></div>
</div></body></html>