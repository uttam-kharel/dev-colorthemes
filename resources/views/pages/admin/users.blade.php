@php $roles = ['Admin', 'Doctor', 'Nurse', 'Staff']; $statuses = ['Active', 'Pending', 'Inactive']; @endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>(function(){var s=localStorage.getItem('theme');if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme:dark)').matches))document.documentElement.classList.add('dark');})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<title>Users — Admin</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="bg-base-200 text-base-content font-sans min-h-screen">
<header class="sticky top-0 z-40 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg"><div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
<div class="flex items-center gap-3"><a href="/admin" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white">L</a><span class="text-sm font-semibold">Users</span></div>
<div class="flex items-center gap-2"><a href="/admin" class="text-xs text-base-content/50 hover:text-base-content transition-colors">← Dashboard</a>
<button onclick="document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')" class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 transition-colors"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg></button></div></div></header>
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
<div class="flex items-center justify-between mb-6"><div><h1 class="text-2xl font-bold">Users</h1><p class="text-sm text-base-content/50">Manage staff accounts</p></div><div class="flex gap-2"><button class="rounded-field border border-base-300 bg-base-100 px-3.5 py-2 text-xs font-medium hover:bg-base-200 transition-colors">+ Add User</button></div></div>
<div class="rounded-box border border-base-200/80 bg-base-100 shadow-sm overflow-hidden">
<div class="overflow-x-auto"><table class="table table-hover w-full text-xs"><thead><tr class="text-left text-base-content/40"><th class="px-5 py-3 font-medium">User</th><th class="px-5 py-3 font-medium hidden sm:table-cell">Role</th><th class="px-5 py-3 font-medium hidden md:table-cell">Email</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 font-medium hidden lg:table-cell">Actions</th></tr></thead>
<tbody class="text-base-content/70">
@foreach([['JD','John Doe','john@example.com','Admin','Active'],['JS','Jane Smith','jane@example.com','Doctor','Active'],['RJ','Robert Johnson','robert@example.com','Doctor','Pending'],['EW','Emily Wilson','emily@example.com','Nurse','Active'],['MB','Michael Brown','michael@example.com','Staff','Inactive'],['AK','Anna Kim','anna@example.com','Admin','Active']] as $u)
<tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors"><td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="{{ $u[0] }}" size="sm" /><span class="font-medium text-base-content">{{ $u[1] }}</span></div></td><td class="px-5 py-3 hidden sm:table-cell">{{ $u[3] }}</td><td class="px-5 py-3 hidden md:table-cell">{{ $u[2] }}</td><td class="px-5 py-3"><x-badge color="{{ $u[4] === 'Active' ? 'success' : ($u[4] === 'Pending' ? 'warning' : 'error') }}" size="sm">{{ $u[4] }}</x-badge></td><td class="px-5 py-3 hidden lg:table-cell"><button class="text-primary/60 hover:text-primary transition-colors">Edit</button></td></tr>
@endforeach
</tbody></table></div></div></div></body></html>