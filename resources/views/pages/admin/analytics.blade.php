@php
$months = '["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]';
$pageviews = '[{"label":"Page Views","data":[1200,1900,1600,2200,2800,2500,3100,3500,2900,3300,3800,4200],"color":"#6366f1","fill":true}]';
$browsers = '["Chrome","Firefox","Safari","Edge","Other"]';
$browserData = '[45,22,18,10,5]';
$browserColors = '["#6366f1","#f59e0b","#06b6d4","#22c55e","#8b5cf6"]';
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>(function(){var s=localStorage.getItem('theme');if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme:dark)').matches))document.documentElement.classList.add('dark');})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<title>Analytics — Admin</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="bg-base-200 text-base-content font-sans min-h-screen">
<header class="sticky top-0 z-40 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg"><div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
<div class="flex items-center gap-3"><a href="/admin" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white">L</a><span class="text-sm font-semibold">Analytics</span></div>
<div class="flex items-center gap-2"><a href="/admin" class="text-xs text-base-content/50 hover:text-base-content transition-colors">← Dashboard</a>
<button onclick="document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 transition-colors"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg></button></div></div></header>
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6"><div class="grid gap-6 lg:grid-cols-2">
<div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm mb-4">Page Views</h3><x-line-chart id="pv-chart" :labels="$months" :datasets="$pageviews" height="280px" :fill="true" :show-legend="true" :smooth="true" /></div>
<div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm"><h3 class="font-semibold text-sm mb-4">Browser Distribution</h3><x-pie-chart id="browser-chart" :labels="$browsers" :data="$browserData" :colors="$browserColors" height="280px" :show-legend="true" /></div>
</div>
<div class="mt-6 grid gap-4 sm:grid-cols-4"><x-stat title="Visitors" value="24.5K" icon="👥" color="primary" trend="12%" :trend-up="true" /><x-stat title="Page Views" value="89.2K" icon="📄" color="info" trend="8%" :trend-up="true" /><x-stat title="Bounce Rate" value="32.1%" icon="📉" color="warning" trend="2%" :trend-up="false" /><x-stat title="Avg. Session" value="4m 32s" icon="⏱" color="success" trend="5%" :trend-up="true" /></div>
</div></body></html>