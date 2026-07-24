@php
$months = '["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]';
$revenueData = '[{"label":"Revenue 2024","data":[28,35,42,38,45,52,48,55,62,58,65,72],"color":"#6366f1","fill":true},{"label":"Revenue 2023","data":[20,25,30,28,35,38,35,42,45,40,48,52],"color":"#22c55e","fill":true}]';
$patientsData = '[{"label":"New Patients","data":[120,145,132,158,172,165,190,185,210,195,220,245],"color":"#6366f1"},{"label":"Returning","data":[200,215,198,230,245,238,260,255,280,270,290,310],"color":"#f59e0b"}]';
$deptLabels = '["Cardiology","Neurology","Pediatrics","Orthopedics","Radiology","Emergency"]';
$deptData = '[85,62,78,55,90,120]';
$deptColors = '["#6366f1","#22c55e","#f59e0b","#ef4444","#8b5cf6","#06b6d4"]';
$satisfactionLabels = '["Care Quality","Wait Time","Staff Friendliness","Cleanliness","Communication","Value"]';
$satisfactionData = '[{"label":"This Year","data":[92,78,88,95,85,80],"color":"#6366f1"},{"label":"Last Year","data":[85,72,82,90,78,75],"color":"#22c55e"}]';
$genderLabels = '["Male","Female","Children","Senior"]';
$genderData = '[320,380,180,120]';
$genderColors = '["#6366f1","#ec4899","#22c55e","#f59e0b"]';
$weeklyLabels = '["Mon","Tue","Wed","Thu","Fri","Sat","Sun"]';
$apptsData = '[{"label":"Appointments","data":[45,52,48,55,50,25,15],"color":"#6366f1"}]';
@endphp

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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Admin Dashboard — Lis Component System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 text-base-content font-sans min-h-screen">

    {{-- ===== TOP BAR ===== --}}
    <header class="sticky top-0 z-40 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
            <div class="flex items-center gap-3">
                <button class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors lg:hidden" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</a>
                <span class="text-sm font-semibold hidden sm:inline">Admin Dashboard</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="hidden sm:flex items-center gap-1 rounded-field bg-base-200 px-2.5 py-1 text-[10px] text-base-content/50">
                    <span data-clock class="font-mono"></span>
                </div>
                <button onclick="document.documentElement.classList.toggle('dark');localStorage.setItem('theme',document.documentElement.classList.contains('dark')?'dark':'light')"
                        class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/20 text-xs font-bold text-primary">AD</div>
            </div>
        </div>
    </header>

    {{-- ===== LAYOUT ===== --}}
    <div class="mx-auto flex max-w-7xl px-4 py-6 sm:px-6 lg:gap-6">

        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed left-0 top-14 z-30 h-[calc(100vh-3.5rem)] w-56 shrink-0 -translate-x-full border-r border-base-200 bg-base-100 p-3 transition-transform duration-300 lg:sticky lg:top-20 lg:h-[calc(100vh-5rem)] lg:translate-x-0 overflow-y-auto">
            <div class="space-y-0.5 text-xs">
                <div class="mb-2 px-3 text-[9px] font-semibold uppercase tracking-wider text-base-content/30">Menu</div>
                <a href="/admin" class="flex items-center gap-2.5 rounded-field bg-primary/10 px-3 py-2 text-primary font-medium">📊 Dashboard</a>
                <a href="/admin/analytics" class="flex items-center gap-2.5 rounded-field px-3 py-2 text-base-content/50 hover:bg-base-200 hover:text-base-content transition-colors">📈 Analytics</a>
                <a href="/admin/users" class="flex items-center gap-2.5 rounded-field px-3 py-2 text-base-content/50 hover:bg-base-200 hover:text-base-content transition-colors">👥 Users</a>
                <a href="/admin/settings" class="flex items-center gap-2.5 rounded-field px-3 py-2 text-base-content/50 hover:bg-base-200 hover:text-base-content transition-colors">⚙️ Settings</a>
                <div class="my-2 border-t border-base-200"></div>
                <a href="/docs" class="flex items-center gap-2.5 rounded-field px-3 py-2 text-base-content/50 hover:bg-base-200 hover:text-base-content transition-colors">📚 Documentation</a>
                <a href="/components-demo" class="flex items-center gap-2.5 rounded-field px-3 py-2 text-base-content/50 hover:bg-base-200 hover:text-base-content transition-colors">🧩 Components</a>
            </div>
        </aside>

        {{-- Main --}}
        <main class="min-w-0 flex-1 space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
                    <p class="text-sm text-base-content/50">Welcome back! Here's your practice overview.</p>
                </div>
                <div class="flex gap-2">
                    <button class="rounded-field border border-base-300 bg-base-100 px-3.5 py-2 text-xs font-medium text-base-content/70 hover:bg-base-200 transition-colors">📅 Last 30 Days</button>
                    <button class="rounded-field bg-primary px-3.5 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">+ New Report</button>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat title="Total Patients" value="1,284" icon="👥" color="primary" trend="12%" :trend-up="true" description="vs last month" />
                <x-stat title="Appointments" value="547" icon="📅" color="info" trend="8%" :trend-up="true" description="this week: 124" />
                <x-stat title="Revenue" value="$284K" icon="💰" color="success" trend="7.2%" :trend-up="true" description="+$18.5K vs last month" />
                <x-stat title="Cancellations" value="23" icon="⚠️" color="error" trend="3%" :trend-up="false" description="minimal impact" />
            </div>

            {{-- Charts Row 1 --}}
            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Revenue Chart --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div><h3 class="font-semibold text-sm">Revenue Overview</h3><p class="text-xs text-base-content/40">Monthly revenue comparison</p></div>
                        <span class="badge badge-soft-primary badge-sm">+38.5%</span>
                    </div>
                    <x-line-chart id="revenue-chart" :labels="$months" :datasets="$revenueData" height="280px" :fill="true" :show-legend="true" />
                </div>

                {{-- Patient Trends --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div><h3 class="font-semibold text-sm">Patient Trends</h3><p class="text-xs text-base-content/40">New vs returning patients</p></div>
                        <span class="badge badge-soft-success badge-sm">↑ 18%</span>
                    </div>
                    <x-line-chart id="patients-chart" :labels="$months" :datasets="$patientsData" height="280px" :show-legend="true" />
                </div>
            </div>

            {{-- Charts Row 2 --}}
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Department Distribution --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-sm mb-4">Department Visits</h3>
                    <x-bar-chart id="dept-chart" :labels="$deptLabels" :datasets="$deptData" height="250px" :show-legend="false" />
                </div>

                {{-- Patient Demographics --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-sm mb-4">Patient Demographics</h3>
                    <x-pie-chart id="gender-chart" :labels="$genderLabels" :data="$genderData" :colors="$genderColors" height="250px" :show-legend="true" />
                </div>

                {{-- Satisfaction Radar --}}
                <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-sm mb-4">Satisfaction Scores</h3>
                    <x-radar-chart id="satisfaction-chart" :labels="$satisfactionLabels" :datasets="$satisfactionData" height="250px" :show-legend="true" />
                </div>
            </div>

            {{-- Weekly Appointments --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div><h3 class="font-semibold text-sm">Weekly Appointments</h3><p class="text-xs text-base-content/40">Current week vs target</p></div>
                    <div class="flex gap-3 text-xs text-base-content/40">
                        <span class="flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full bg-[#6366f1]"></span> Actual</span>
                        <span class="flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full border-2 border-dashed border-[#f59e0b]"></span> Target</span>
                    </div>
                </div>
                <x-bar-chart id="weekly-chart" :labels="$weeklyLabels" :datasets="$apptsData" height="220px" />
            </div>

            {{-- Recent Activity Table --}}
            <div class="rounded-box border border-base-200/80 bg-base-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-base-200">
                    <div><h3 class="font-semibold text-sm">Recent Activity</h3><p class="text-xs text-base-content/40">Latest patient interactions</p></div>
                    <a href="#" class="text-xs text-primary hover:text-primary/70 transition-colors">View All →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-hover w-full text-xs">
                        <thead>
                            <tr class="text-left text-base-content/40">
                                <th class="px-5 py-3 font-medium">Patient</th>
                                <th class="px-5 py-3 font-medium">Action</th>
                                <th class="px-5 py-3 font-medium hidden sm:table-cell">Doctor</th>
                                <th class="px-5 py-3 font-medium hidden md:table-cell">Date</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-base-content/70">
                            <tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors">
                                <td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="JD" size="sm" /><span class="font-medium text-base-content">John Doe</span></div></td>
                                <td class="px-5 py-3">Checkup scheduled</td>
                                <td class="px-5 py-3 hidden sm:table-cell">Dr. Smith</td>
                                <td class="px-5 py-3 hidden md:table-cell">Today, 10:30 AM</td>
                                <td class="px-5 py-3"><x-badge color="success" size="sm">Confirmed</x-badge></td>
                            </tr>
                            <tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors">
                                <td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="JS" size="sm" /><span class="font-medium text-base-content">Jane Smith</span></div></td>
                                <td class="px-5 py-3">Lab Results</td>
                                <td class="px-5 py-3 hidden sm:table-cell">Dr. Johnson</td>
                                <td class="px-5 py-3 hidden md:table-cell">Yesterday</td>
                                <td class="px-5 py-3"><x-badge color="warning" size="sm">Pending</x-badge></td>
                            </tr>
                            <tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors">
                                <td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="RJ" size="sm" /><span class="font-medium text-base-content">Robert Johnson</span></div></td>
                                <td class="px-5 py-3">Prescription Renewal</td>
                                <td class="px-5 py-3 hidden sm:table-cell">Dr. Williams</td>
                                <td class="px-5 py-3 hidden md:table-cell">2 days ago</td>
                                <td class="px-5 py-3"><x-badge color="success" size="sm">Completed</x-badge></td>
                            </tr>
                            <tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors">
                                <td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="EW" size="sm" /><span class="font-medium text-base-content">Emily Wilson</span></div></td>
                                <td class="px-5 py-3">Follow-up Visit</td>
                                <td class="px-5 py-3 hidden sm:table-cell">Dr. Smith</td>
                                <td class="px-5 py-3 hidden md:table-cell">3 days ago</td>
                                <td class="px-5 py-3"><x-badge color="info" size="sm">In Progress</x-badge></td>
                            </tr>
                            <tr class="border-t border-base-200 hover:bg-base-100/50 transition-colors">
                                <td class="px-5 py-3"><div class="flex items-center gap-2"><x-avatar initials="MB" size="sm" /><span class="font-medium text-base-content">Michael Brown</span></div></td>
                                <td class="px-5 py-3">New Patient Intake</td>
                                <td class="px-5 py-3 hidden sm:table-cell">Dr. Johnson</td>
                                <td class="px-5 py-3 hidden md:table-cell">4 days ago</td>
                                <td class="px-5 py-3"><x-badge color="error" size="sm">Cancelled</x-badge></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Footer --}}
            <footer class="text-center text-[10px] text-base-content/30 py-4">
                <p>© 2026 Lis Component System. Built with Blade + Alpine.js + Chart.js</p>
            </footer>
        </main>
    </div>

{{-- Live clock is handled by app.js data-clock directive --}}

    @include('partials.toast')
</body>
</html>