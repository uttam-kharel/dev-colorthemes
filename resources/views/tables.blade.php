<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){var s=localStorage.getItem('theme-class');if(s&&s!=='light'){s.split(' ').forEach(function(c){document.documentElement.classList.add(c);});}else if(window.matchMedia('(prefers-color-scheme:dark)').matches){document.documentElement.classList.add('dark');}})();
        var currentTheme='';
        function setTheme(name){var html=document.documentElement;html.className='';currentTheme=name;if(name&&name!=='light'){html.classList.add(name);if(document.getElementById('dm-toggle')&&document.getElementById('dm-toggle').dataset.dark==='true'){html.classList.add('dark');}}localStorage.setItem('theme-class',html.className);}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Data Tables — Lis Design System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        .action-dd {position:relative;}.action-dd .dd-menu{display:none;position:absolute;right:0;top:100%;z-index:50;min-width:10rem;}.action-dd.open .dd-menu{display:block;}.action-dd .dd-backdrop{display:none;position:fixed;inset:0;z-index:40;}.action-dd.open .dd-backdrop{display:block;}.sort-icon{opacity:0;transition:opacity 0.15s;}th:hover .sort-icon{opacity:0.4;}th .sort-icon.active{opacity:1;}.row-expand{display:none;}.row-expand.open{display:table-row;}@media(max-width:768px){.table-card-view thead{display:none;}.table-card-view tbody,.table-card-view tr,.table-card-view td{display:block;}.table-card-view tr{border:1px solid var(--color-base-300);border-radius:var(--radius-box);padding:1rem;margin-bottom:0.75rem;background:var(--color-base-100);}.table-card-view td{padding:0.375rem 0;border:none;display:flex;justify-content:space-between;font-size:0.8125rem;}.table-card-view td::before{content:attr(data-label);font-weight:600;color:var(--color-base-content);opacity:0.6;}}.badge-count{display:inline-flex;align-items:center;justify-content:center;min-width:1.25rem;height:1.25rem;border-radius:9999px;padding:0 0.375rem;font-size:0.6875rem;font-weight:600;}.toast-notif{position:fixed;bottom:1.5rem;left:50%;z-index:999;transform:translateX(-50%);border-radius:var(--radius-selector);padding:0.625rem 1.25rem;font-size:0.8125rem;font-weight:500;box-shadow:var(--shadow-dropdown);transition:opacity 0.3s,transform 0.3s;opacity:0;pointer-events:none;}.toast-notif.show{opacity:1;pointer-events:auto;}
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    <div id="toast" class="toast-notif bg-neutral text-neutral-content"></div>

    <header class="sticky top-0 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</a>
                <span class="text-sm font-semibold">Data Tables</span>
                <span class="hidden text-xs text-base-content/40 sm:inline">· Interactive · Sortable · Filterable</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/playground" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Playground</a>
                <a href="/docs" class="rounded-field px-3 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 hover:text-base-content">Docs</a>
                <span class="text-base-content/20">|</span>
                <button onclick="var t=document.getElementById('dm-toggle');var d=t.dataset;d.dark=d.dark==='true'?'false':'true';document.documentElement.classList.toggle('dark');localStorage.setItem('theme-class',document.documentElement.className);t.textContent=t.textContent==='🌙'?'☀️':'🌙'" id="dm-toggle" data-dark="false" class="rounded-field px-2 py-1 text-xs transition-colors hover:bg-base-200" aria-label="Toggle dark mode">🌙</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary">Tables</span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Interactive Data Tables</h1>
            <p class="mt-2 max-w-2xl text-sm text-base-content/60">Sortable columns, search & filter, row action dropdowns, bulk selection, inline expansion, responsive card view, and live row counters. Uses your current theme from the <a href="/playground" class="text-primary hover:underline">Playground</a>.</p>
        </div>

        {{-- THEME PICKER BAR --}}
        <div class="mb-8 flex flex-wrap items-center gap-2 rounded-box border border-base-200 bg-base-100 p-3 shadow-card">
            <span class="text-xs font-medium text-base-content/60">🎨 Theme:</span>
            <select onchange="setTheme(this.value)" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                <option value="">Default (Light)</option>
                <option value="dark">Dark</option>
                <option value="sepia">Sepia</option>
                <option value="hospital">Hospital</option>
                <option value="midnight">Midnight</option>
                <option value="tokyo">Tokyo Night</option>
            </select>
            <span class="mx-1 text-base-content/20">|</span>
            <button id="theme-random-btn" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content/60 transition-colors hover:bg-base-200">🎲 Random</button>
            <span class="ml-auto text-xs text-base-content/30" id="row-count">48 rows</span>
        </div>

        {{-- ===== SEARCH & FILTER BAR ===== --}}
        <div class="mb-6 flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-base-content/30">🔍</span>
                <input type="text" id="table-search" placeholder="Search name, email, role…" class="w-full rounded-field border border-base-300 bg-base-100 py-2.5 pl-9 pr-4 text-xs text-base-content outline-none transition-colors placeholder:text-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="flex items-center gap-2">
                <select id="role-filter" class="rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Roles</option>
                    <option value="Admin">Admin</option>
                    <option value="Editor">Editor</option>
                    <option value="Viewer">Viewer</option>
                    <option value="Manager">Manager</option>
                </select>
                <select id="status-filter" class="rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Pending">Pending</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button onclick="resetFilters()" class="rounded-field border border-base-300 bg-base-100 px-3 py-2.5 text-xs text-base-content/50 transition-colors hover:bg-base-200">↺ Reset</button>
        </div>

        {{-- ===== BULK ACTIONS BAR ===== --}}
        <div id="bulk-bar" class="mb-4 hidden items-center gap-3 rounded-box border border-primary/30 bg-primary/5 px-4 py-2.5">
            <span class="text-xs font-medium text-primary"><span id="selected-count">0</span> selected</span>
            <button onclick="bulkAction('delete')" class="rounded-field border border-error/30 bg-error/5 px-3 py-1.5 text-xs text-error transition-colors hover:bg-error/10">🗑 Delete</button>
            <button onclick="bulkAction('export')" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content/60 transition-colors hover:bg-base-200">📥 Export</button>
            <button onclick="bulkAction('status')" class="rounded-field border border-base-300 bg-base-100 px-3 py-1.5 text-xs text-base-content/60 transition-colors hover:bg-base-200">✅ Mark Active</button>
            <button onclick="clearSelection()" class="ml-auto text-xs text-base-content/30 hover:text-base-content/60">✕ Clear</button>
        </div>

        {{-- ===== TABLE: Standard ===== --}}
        <div class="overflow-x-auto rounded-box border border-base-200 shadow-card">
            <table class="w-full text-xs" id="main-table">
                <thead>
                    <tr class="border-b border-base-200 bg-base-200/50 text-left">
                        <th class="w-10 px-4 py-3"><input type="checkbox" id="select-all" onchange="toggleAll()" class="h-4 w-4 rounded border-base-300 text-primary focus:ring-primary/30"></th>
                        <th class="cursor-pointer px-4 py-3 font-medium text-base-content/70 transition-colors hover:text-base-content" onclick="sortTable(1)">Name <span class="sort-icon" data-col="1">↕</span></th>
                        <th class="cursor-pointer px-4 py-3 font-medium text-base-content/70 transition-colors hover:text-base-content" onclick="sortTable(2)">Email <span class="sort-icon" data-col="2">↕</span></th>
                        <th class="cursor-pointer px-4 py-3 font-medium text-base-content/70 transition-colors hover:text-base-content" onclick="sortTable(3)">Role <span class="sort-icon" data-col="3">↕</span></th>
                        <th class="cursor-pointer px-4 py-3 font-medium text-base-content/70 transition-colors hover:text-base-content" onclick="sortTable(4)">Department <span class="sort-icon" data-col="4">↕</span></th>
                        <th class="px-4 py-3 font-medium text-base-content/70">Status</th>
                        <th class="w-20 px-4 py-3 text-right font-medium text-base-content/70">Actions</th>
                    </tr>
                </thead>
                <tbody id="table-body"></tbody>
            </table>
        </div>

        {{-- ===== PAGINATION ===== --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs text-base-content/40">Rows per page:</span>
                <select id="per-page" onchange="renderTable()" class="rounded-field border border-base-300 bg-base-100 px-2 py-1.5 text-xs text-base-content outline-none">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </div>
            <div class="flex items-center gap-1" id="pagination"></div>
        </div>

        {{-- ===== TABLE STYLES PREVIEW ===== --}}
        <section class="mt-12">
            <h2 class="text-lg font-semibold">📐 Table Variants</h2>
            <p class="mt-1 text-xs text-base-content/50">Use the same data with different table styles — just swap wrapper classes.</p>

            <div class="mt-5 grid gap-8 lg:grid-cols-2">
                {{-- Striped --}}
                <div>
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Striped</span>
                    <div class="mt-2 overflow-x-auto rounded-box border border-base-200">
                        <table class="w-full text-xs">
                            <thead><tr class="border-b border-base-200 bg-base-200/50 text-left"><th class="px-3 py-2.5 font-medium text-base-content/70">Name</th><th class="px-3 py-2.5 font-medium text-base-content/70">Role</th><th class="px-3 py-2.5 font-medium text-base-content/70">Status</th></tr></thead>
                            <tbody><tr class="border-b border-base-200"><td class="px-3 py-2.5">Alice Chen</td><td class="px-3 py-2.5"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Admin</span></td><td class="px-3 py-2.5"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td></tr><tr class="border-b border-base-200 bg-base-200/30"><td class="px-3 py-2.5">Bob Smith</td><td class="px-3 py-2.5"><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Editor</span></td><td class="px-3 py-2.5"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td></tr><tr class="border-b border-base-200"><td class="px-3 py-2.5">Carol Davis</td><td class="px-3 py-2.5"><span class="rounded-selector bg-warning/10 px-2 py-0.5 text-[10px] text-warning">Viewer</span></td><td class="px-3 py-2.5"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-warning"></span>Pending</span></td></tr></tbody>
                        </table>
                    </div>
                </div>

                {{-- Bordered --}}
                <div>
                    <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Bordered</span>
                    <div class="mt-2 overflow-x-auto rounded-box border border-base-200">
                        <table class="w-full text-xs border-collapse">
                            <thead><tr class="bg-base-200/50"><th class="border border-base-200 px-3 py-2.5 font-medium text-base-content/70 text-left">Name</th><th class="border border-base-200 px-3 py-2.5 font-medium text-base-content/70 text-left">Role</th><th class="border border-base-200 px-3 py-2.5 font-medium text-base-content/70 text-left">Status</th></tr></thead>
                            <tbody><tr><td class="border border-base-200 px-3 py-2.5">Alice Chen</td><td class="border border-base-200 px-3 py-2.5"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Admin</span></td><td class="border border-base-200 px-3 py-2.5"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td></tr><tr><td class="border border-base-200 px-3 py-2.5">Bob Smith</td><td class="border border-base-200 px-3 py-2.5"><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Editor</span></td><td class="border border-base-200 px-3 py-2.5"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== RESPONSIVE CARD VIEW PREVIEW ===== --}}
        <section class="mt-12">
            <h2 class="text-lg font-semibold">📱 Responsive Card View</h2>
            <p class="mt-1 text-xs text-base-content/50">On mobile (&lt;768px), tables switch to a card layout. Resize your browser to see it in action.</p>
            <div class="mt-3 overflow-x-auto rounded-box border border-base-200">
                <table class="table-card-view w-full text-xs">
                    <thead><tr class="border-b border-base-200 bg-base-200/50 text-left"><th class="px-4 py-3 font-medium text-base-content/70">Name</th><th class="px-4 py-3 font-medium text-base-content/70">Department</th><th class="px-4 py-3 font-medium text-base-content/70">Status</th><th class="px-4 py-3 font-medium text-base-content/70">Actions</th></tr></thead>
                    <tbody>
                        <tr class="border-b border-base-200"><td data-label="Name" class="px-4 py-3">Sarah Johnson</td><td data-label="Department" class="px-4 py-3">Engineering</td><td data-label="Status" class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-success"></span>Active</span></td><td data-label="Actions" class="px-4 py-3"><span class="text-primary text-[10px]">Edit · View</span></td></tr>
                        <tr class="border-b border-base-200"><td data-label="Name" class="px-4 py-3">Mike Peters</td><td data-label="Department" class="px-4 py-3">Marketing</td><td data-label="Status" class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px]"><span class="h-1.5 w-1.5 rounded-full bg-warning"></span>Pending</span></td><td data-label="Actions" class="px-4 py-3"><span class="text-primary text-[10px]">Edit · View</span></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-2 rounded-lg border border-accent/20 bg-accent/5 p-3">
                <p class="text-xs text-accent">💡 <span class="font-medium">Tip:</span> Add <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">.table-card-view</code> class to any table, and <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">data-label="Column"</code> to each <code class="rounded bg-accent/10 px-1 py-0.5 text-[10px]">&lt;td&gt;</code> for automatic responsive mode.</p>
            </div>
        </section>
    </main>

    <footer class="border-t border-base-200 bg-base-100/80">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-xs text-base-content/30 sm:px-6">
            <p>Lis Design System · Interactive Data Tables · 48 sample rows · Built with Tailwind CSS v4</p>
        </div>
    </footer>

    <script>
        // ─── Sample Data ────────────────────────────────────────────────────────
        var DATA = [
            {id:1,name:'Alice Chen',email:'alice@company.com',role:'Admin',dept:'Engineering',status:'Active',notes:'Team lead. Joined 2021.'},
            {id:2,name:'Bob Smith',email:'bob@company.com',role:'Editor',dept:'Marketing',status:'Active',notes:'Content manager.'},
            {id:3,name:'Carol Davis',email:'carol@company.com',role:'Viewer',dept:'Design',status:'Pending',notes:'Awaiting approval.'},
            {id:4,name:'David Lee',email:'david@company.com',role:'Manager',dept:'Engineering',status:'Active',notes:'Scrum master.'},
            {id:5,name:'Eva Martinez',email:'eva@company.com',role:'Admin',dept:'HR',status:'Inactive',notes:'On leave.'},
            {id:6,name:'Frank Wilson',email:'frank@company.com',role:'Editor',dept:'Content',status:'Active',notes:'Senior writer.'},
            {id:7,name:'Grace Kim',email:'grace@company.com',role:'Viewer',dept:'Sales',status:'Active',notes:'New hire.'},
            {id:8,name:'Henry Brown',email:'henry@company.com',role:'Manager',dept:'Finance',status:'Pending',notes:'Awaiting review.'},
            {id:9,name:'Iris Taylor',email:'iris@company.com',role:'Editor',dept:'Design',status:'Active',notes:'UI designer.'},
            {id:10,name:'Jack Anderson',email:'jack@company.com',role:'Viewer',dept:'Engineering',status:'Inactive',notes:'Contract ended.'},
            {id:11,name:'Kate Thomas',email:'kate@company.com',role:'Admin',dept:'Operations',status:'Active',notes:'Director.'},
            {id:12,name:'Leo Garcia',email:'leo@company.com',role:'Editor',dept:'Marketing',status:'Pending',notes:'Awaiting training.'},
            {id:13,name:'Mia Robinson',email:'mia@company.com',role:'Viewer',dept:'Support',status:'Active',notes:'Support agent.'},
            {id:14,name:'Noah Clark',email:'noah@company.com',role:'Manager',dept:'Engineering',status:'Active',notes:'Tech lead.'},
            {id:15,name:'Olivia Wright',email:'olivia@company.com',role:'Editor',dept:'Content',status:'Inactive',notes:'Maternity leave.'},
            {id:16,name:'Paul Hall',email:'paul@company.com',role:'Viewer',dept:'Sales',status:'Active',notes:'Sales rep.'},
            {id:17,name:'Quinn Allen',email:'quinn@company.com',role:'Admin',dept:'HR',status:'Active',notes:'HR manager.'},
            {id:18,name:'Rachel Young',email:'rachel@company.com',role:'Editor',dept:'Design',status:'Pending',notes:'Portfolio review.'},
            {id:19,name:'Sam King',email:'sam@company.com',role:'Viewer',dept:'Marketing',status:'Active',notes:'Intern.'},
            {id:20,name:'Tina Scott',email:'tina@company.com',role:'Manager',dept:'Finance',status:'Active',notes:'CFO.'},
            {id:21,name:'Uma Patel',email:'uma@company.com',role:'Editor',dept:'Engineering',status:'Active',notes:'Developer.'},
            {id:22,name:'Victor Adams',email:'victor@company.com',role:'Viewer',dept:'Support',status:'Inactive',notes:'Resigned.'},
            {id:23,name:'Wendy Baker',email:'wendy@company.com',role:'Admin',dept:'Operations',status:'Active',notes:'VP Operations.'},
            {id:24,name:'Xander Nelson',email:'xander@company.com',role:'Editor',dept:'Content',status:'Pending',notes:'Awaiting samples.'},
            {id:25,name:'Yara Hill',email:'yara@company.com',role:'Viewer',dept:'Design',status:'Active',notes:'Junior designer.'},
            {id:26,name:'Zack Green',email:'zack@company.com',role:'Manager',dept:'Sales',status:'Active',notes:'Sales director.'},
            {id:27,name:'Amy Carter',email:'amy@company.com',role:'Editor',dept:'Marketing',status:'Active',notes:'Campaign lead.'},
            {id:28,name:'Ben Mitchell',email:'ben@company.com',role:'Viewer',dept:'Engineering',status:'Active',notes:'QA engineer.'},
            {id:29,name:'Cindy Perez',email:'cindy@company.com',role:'Admin',dept:'Finance',status:'Inactive',notes:'Retired.'},
            {id:30,name:'Dan Turner',email:'dan@company.com',role:'Editor',dept:'Support',status:'Pending',notes:'Awaiting assignment.'},
            {id:31,name:'Ella Collins',email:'ella@company.com',role:'Viewer',dept:'HR',status:'Active',notes:'Recruiter.'},
            {id:32,name:'Finn Stewart',email:'finn@company.com',role:'Manager',dept:'Design',status:'Active',notes:'Creative director.'},
            {id:33,name:'Gina Morris',email:'gina@company.com',role:'Editor',dept:'Content',status:'Active',notes:'Copywriter.'},
            {id:34,name:'Hank Rogers',email:'hank@company.com',role:'Viewer',dept:'Operations',status:'Active',notes:'Logistics.'},
            {id:35,name:'Isla Reed',email:'isla@company.com',role:'Admin',dept:'Marketing',status:'Pending',notes:'Marketing director.'},
            {id:36,name:'Jake Cook',email:'jake@company.com',role:'Editor',dept:'Engineering',status:'Active',notes:'Frontend lead.'},
            {id:37,name:'Kira Bailey',email:'kira@company.com',role:'Viewer',dept:'Sales',status:'Active',notes:'Account manager.'},
            {id:38,name:'Liam Howard',email:'liam@company.com',role:'Manager',dept:'Engineering',status:'Inactive',notes:'On sabbatical.'},
            {id:39,name:'Maya Ward',email:'maya@company.com',role:'Editor',dept:'Design',status:'Active',notes:'UX researcher.'},
            {id:40,name:'Nate Torres',email:'nate@company.com',role:'Viewer',dept:'Support',status:'Pending',notes:'Awaiting training.'},
            {id:41,name:'Olive Fisher',email:'olive@company.com',role:'Admin',dept:'Operations',status:'Active',notes:'COO.'},
            {id:42,name:'Pete Cox',email:'pete@company.com',role:'Editor',dept:'Content',status:'Active',notes:'Video producer.'},
            {id:43,name:'Quincy Diaz',email:'quincy@company.com',role:'Viewer',dept:'Marketing',status:'Inactive',notes:'Contract ended.'},
            {id:44,name:'Rosa Edwards',email:'rosa@company.com',role:'Manager',dept:'HR',status:'Active',notes:'HR director.'},
            {id:45,name:'Steve Price',email:'steve@company.com',role:'Editor',dept:'Engineering',status:'Active',notes:'Backend dev.'},
            {id:46,name:'Tara Jenkins',email:'tara@company.com',role:'Viewer',dept:'Sales',status:'Pending',notes:'Awaiting approval.'},
            {id:47,name:'Ulysses Wells',email:'ulysses@company.com',role:'Admin',dept:'Finance',status:'Active',notes:'CPA.'},
            {id:48,name:'Vera Hayes',email:'vera@company.com',role:'Editor',dept:'Design',status:'Active',notes:'Illustrator.'}
        ];

        var filteredData = [];
        var currentPage = 1;
        var sortCol = -1;
        var sortAsc = true;
        var selected = {};

        function getFiltered() {
            var q = (document.getElementById('table-search')?.value || '').toLowerCase();
            var r = document.getElementById('role-filter')?.value || '';
            var s = document.getElementById('status-filter')?.value || '';
            return DATA.filter(function(row){
                if(q && row.name.toLowerCase().indexOf(q)===-1 && row.email.toLowerCase().indexOf(q)===-1 && row.role.toLowerCase().indexOf(q)===-1 && row.dept.toLowerCase().indexOf(q)===-1) return false;
                if(r && row.role !== r) return false;
                if(s && row.status !== s) return false;
                return true;
            });
        }

        function sortTable(col) {
            if(sortCol === col) { sortAsc = !sortAsc; }
            else { sortCol = col; sortAsc = true; }
            document.querySelectorAll('.sort-icon').forEach(function(el){el.classList.remove('active');el.textContent='↕';});
            var icons = document.querySelectorAll('.sort-icon[data-col="'+col+'"]');
            icons.forEach(function(el){el.classList.add('active');el.textContent=sortAsc?'↑':'↓';});
            var keys = ['','name','email','role','dept'];
            filteredData.sort(function(a,b){
                var va = (a[keys[col]]||'').toLowerCase();
                var vb = (b[keys[col]]||'').toLowerCase();
                return sortAsc ? (va > vb ? 1 : -1) : (va < vb ? 1 : -1);
            });
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            filteredData = getFiltered();
            var perPage = parseInt(document.getElementById('per-page')?.value || 10);
            var total = filteredData.length;
            var pages = Math.ceil(total / perPage) || 1;
            if(currentPage > pages) currentPage = pages;
            var start = (currentPage - 1) * perPage;
            var end = Math.min(start + perPage, total);
            var pageData = filteredData.slice(start, end);

            var tbody = document.getElementById('table-body');
            tbody.innerHTML = '';
            pageData.forEach(function(row){
                var statusDot = row.status === 'Active' ? 'bg-success' : (row.status === 'Pending' ? 'bg-warning' : 'bg-error/50');
                var roleClass = row.role === 'Admin' ? 'bg-primary/10 text-primary' : (row.role === 'Editor' ? 'bg-secondary/10 text-secondary' : 'bg-neutral/10 text-neutral');
                var checked = selected[row.id] ? 'checked' : '';
                var tr = document.createElement('tr');
                tr.className = 'border-b border-base-200 transition-colors hover:bg-base-200/20';
                tr.innerHTML = '<td class="px-4 py-3"><input type="checkbox" data-id="'+row.id+'" onchange="toggleRow('+row.id+')" '+checked+' class="h-4 w-4 rounded border-base-300 text-primary focus:ring-primary/30"></td>'
                    + '<td class="px-4 py-3"><div class="flex items-center gap-2"><div class="flex h-7 w-7 items-center justify-center rounded-full bg-primary/10 text-[10px] font-bold text-primary">'+row.name.charAt(0)+row.name.split(' ')[1].charAt(0)+'</div><div><span class="font-medium">'+row.name+'</span><span class="ml-2 text-[10px] text-base-content/30">#'+row.id+'</span></div></div></td>'
                    + '<td class="px-4 py-3 text-base-content/60">'+row.email+'</td>'
                    + '<td class="px-4 py-3"><span class="inline-block rounded-selector px-2 py-0.5 text-[10px] font-medium '+roleClass+'">'+row.role+'</span></td>'
                    + '<td class="px-4 py-3 text-base-content/60">'+row.dept+'</td>'
                    + '<td class="px-4 py-3"><span class="inline-flex items-center gap-1 text-[10px] font-medium"><span class="h-1.5 w-1.5 rounded-full '+statusDot+'"></span>'+row.status+'</span></td>'
                    + '<td class="px-4 py-3 text-right"><div class="action-dd" onclick="event.stopPropagation();this.classList.toggle(\'open\')"><button class="rounded-field px-2.5 py-1.5 text-[10px] text-base-content/40 transition-colors hover:bg-base-200 hover:text-base-content">⋯</button><div class="dd-menu rounded-box border border-base-200 bg-base-100 p-1 shadow-dropdown" onclick="event.stopPropagation()"><div class="dd-backdrop" onclick="this.parentElement.parentElement.classList.remove(\'open\')"></div><button onclick="toast(\'Editing '+row.name+'…\');this.closest(\'.action-dd\').classList.remove(\'open\')" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-[10px] text-base-content/70 transition-colors hover:bg-base-200">✏️ Edit</button><button onclick="toast(\'Viewing '+row.name+'…\');this.closest(\'.action-dd\').classList.remove(\'open\')" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-[10px] text-base-content/70 transition-colors hover:bg-base-200">👁 View</button><button onclick="toast(\'Duplicated '+row.name+'\');this.closest(\'.action-dd\').classList.remove(\'open\')" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-[10px] text-base-content/70 transition-colors hover:bg-base-200">📋 Duplicate</button><div class="my-1 border-t border-base-200"></div><button onclick="toast(\'Deleted '+row.name+'\');this.closest(\'.action-dd\').classList.remove(\'open\')" class="flex w-full items-center gap-2 rounded-field px-3 py-1.5 text-[10px] text-error transition-colors hover:bg-error/10">🗑 Delete</button></div></div></td>';
                tbody.appendChild(tr);
            });

            if(pageData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-12 text-center text-sm text-base-content/30">🔍 No matching rows found</td></tr>';
            }

            document.getElementById('row-count').textContent = total + ' rows';
            renderPagination(pages);
            updateBulkBar();
        }

        function renderPagination(pages) {
            var el = document.getElementById('pagination');
            el.innerHTML = '';
            var prev = document.createElement('button');
            prev.className = 'rounded-field px-2.5 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 '+(currentPage<=1?'opacity-30 pointer-events-none':'')+'';
            prev.textContent = '‹ Prev'; prev.onclick = function(){if(currentPage>1){currentPage--;renderTable();}};
            el.appendChild(prev);
            for(var i=1;i<=pages;i++){
                var btn = document.createElement('button');
                btn.className = 'rounded-field px-3 py-1.5 text-xs transition-colors '+(i===currentPage?'bg-primary/10 text-primary font-medium':'text-base-content/50 hover:bg-base-200')+'';
                btn.textContent = i;
                btn.onclick = (function(p){return function(){currentPage=p;renderTable();};})(i);
                if(i>=currentPage-2 && i<=currentPage+2) el.appendChild(btn);
                else if(i===pages) el.appendChild(btn);
                else if(i===1) el.appendChild(btn);
                else if(i===currentPage-3||i===currentPage+3){var dots=document.createElement('span');dots.className='px-1 text-xs text-base-content/20';dots.textContent='…';el.appendChild(dots);}
            }
            var next = document.createElement('button');
            next.className = 'rounded-field px-2.5 py-1.5 text-xs text-base-content/50 transition-colors hover:bg-base-200 '+(currentPage>=pages?'opacity-30 pointer-events-none':'')+'';
            next.textContent = 'Next ›'; next.onclick = function(){if(currentPage<pages){currentPage++;renderTable();}};
            el.appendChild(next);
        }

        function toggleAll() {
            var checked = document.getElementById('select-all').checked;
            filteredData.forEach(function(row){selected[row.id]=checked;});
            renderTable();
        }
        function toggleRow(id) {
            if(selected[id]) delete selected[id];
            else selected[id] = true;
            updateBulkBar();
            document.getElementById('select-all').checked = filteredData.length > 0 && filteredData.every(function(r){return selected[r.id];});
        }
        function clearSelection() {
            selected = {};
            document.getElementById('select-all').checked = false;
            updateBulkBar();
            document.querySelectorAll('#table-body input[type=checkbox]').forEach(function(cb){cb.checked=false;});
        }
        function updateBulkBar() {
            var count = Object.keys(selected).length;
            var bar = document.getElementById('bulk-bar');
            document.getElementById('selected-count').textContent = count;
            bar.style.display = count > 0 ? 'flex' : 'none';
        }
        function bulkAction(action) {
            var names = [];
            filteredData.forEach(function(r){if(selected[r.id]) names.push(r.name);});
            if(names.length===0) return;
            var msg = action==='delete'?'🗑 Deleted '+names.length+' rows':(action==='export'?'📥 Exported '+names.length+' rows':'✅ Marked '+names.length+' rows active');
            toast(msg);
            clearSelection();
        }
        function resetFilters() {
            document.getElementById('table-search').value = '';
            document.getElementById('role-filter').value = '';
            document.getElementById('status-filter').value = '';
            selected = {};
            document.getElementById('select-all').checked = false;
            currentPage = 1;
            sortCol = -1;
            document.querySelectorAll('.sort-icon').forEach(function(el){el.classList.remove('active');el.textContent='↕';});
            renderTable();
        }
        function toast(msg) {
            var t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(function(){t.classList.remove('show');},2000);
        }

        // ─── Random Theme ──────────────────────────────────────────────────
        document.getElementById('theme-random-btn')?.addEventListener('click',function(){
            var themes = ['','dark','sepia','hospital','midnight','tokyo','corporate-blue','healthcare-blue','forest-pine','ocean-deep','sunset-warm','creative-purple','tech-indigo','premium-gold','minimal-clean','retro-vintage','glass-morph','neon-glow','carbon-fiber','gradient-sunset'];
            var t = themes[Math.floor(Math.random()*themes.length)];
            setTheme(t);
            toast('🎲 Random theme: ' + (t||'Default'));
        });

        // ─── Init ───────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function(){renderTable();});
    </script>
    @include('partials.toast')
</body>
</html>
