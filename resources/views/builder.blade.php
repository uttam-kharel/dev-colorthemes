<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>(function(){var s=localStorage.getItem('theme');var d=document.documentElement;if(s==='dark'||(!s&&window.matchMedia('(prefers-color-scheme:dark)').matches))d.classList.add('dark');})();</script>
    <title>Theme Builder — Lis Design System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        input[type="range"] { -webkit-appearance: none; appearance: none; height: 6px; border-radius: 3px; outline: none; }
        input[type="range"]::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 16px; height: 16px; border-radius: 50%; background: var(--color-primary); cursor: pointer; border: 2px solid var(--color-base-100); box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
        input[type="range"]::-moz-range-thumb { width: 16px; height: 16px; border-radius: 50%; background: var(--color-primary); cursor: pointer; border: 2px solid var(--color-base-100); }
        .color-row { display: grid; grid-template-columns: 1fr 1fr 1fr auto; align-items: center; gap: 0.75rem; }
        .preview-card { min-height: 300px; }
        .output-panel { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; }
        .output-panel.is-open { max-height: 2000px; }
        .toast { animation: t-in 0.3s ease, t-out 0.3s ease 1.7s forwards; }
        @keyframes t-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes t-out { from { opacity: 1; } to { opacity: 0; } }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans">
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="/playground" class="flex items-center gap-2 text-sm font-semibold no-underline hover:text-primary">
                <span class="flex h-8 w-8 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">L</span>
                <span>Theme Builder</span>
            </a>
            <div class="flex items-center gap-3">
                <button id="dark-toggle" class="flex h-8 w-8 items-center justify-center rounded-field bg-base-200 text-base-content transition-colors hover:bg-base-300" aria-label="Toggle dark mode">
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <a href="/playground" class="text-xs text-base-content/50 hover:text-base-content">Playground</a>
                <a href="/docs" class="text-xs text-base-content/50 hover:text-base-content">Docs</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        {{-- Hero --}}
        <section class="text-center">
            <span class="inline-flex items-center gap-2 rounded-selector bg-primary/10 px-4 py-1.5 text-xs font-medium text-primary">🎨 Visual Theme Builder</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Build Your <span class="text-primary">Custom Theme</span></h1>
            <p class="mx-auto mt-3 max-w-xl text-sm text-base-content/60">Adjust colors visually with oklch sliders. Preview live on real UI. Download as a ready-to-use CSS file.</p>
        </section>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            {{-- LEFT: Controls --}}
            <div class="rounded-box border border-base-200 bg-base-100 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold">🎛 Color Controls</h2>
                    <button id="reset-btn" class="rounded-field px-2.5 py-1 text-[10px] text-base-content/50 transition-colors hover:bg-base-200">Reset</button>
                </div>
                <p class="mt-1 text-xs text-base-content/50">Tweak <code class="rounded bg-base-200 px-1 py-0.5">oklch(L C H)</code> values — preview updates live</p>
                <div class="mt-5 space-y-4" id="controls"></div>
                <div class="mt-6 flex gap-3">
                    <button id="apply-btn" class="flex-1 rounded-field bg-primary py-2.5 text-sm font-medium text-primary-content transition-all hover:bg-primary/80">Apply to Preview</button>
                    <button id="export-btn" class="rounded-field border border-base-300 bg-base-100 px-4 py-2.5 text-sm font-medium text-base-content transition-all hover:bg-base-200">📥 Export CSS</button>
                </div>
            </div>

            {{-- RIGHT: Preview --}}
            <div class="space-y-4 rounded-box border border-base-200 bg-base-100 p-6 shadow-sm preview-card">
                <h2 class="font-semibold">👁 Live Preview</h2>
                <p class="text-xs text-base-content/50">Your theme on real components</p>
                <div class="flex flex-wrap gap-2">
                    <button class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content">Primary</button>
                    <button class="rounded-field bg-secondary px-4 py-2 text-xs font-medium text-secondary-content">Secondary</button>
                    <button class="rounded-field bg-accent px-4 py-2 text-xs font-medium text-accent-content">Accent</button>
                    <button class="rounded-field bg-neutral px-4 py-2 text-xs font-medium text-neutral-content">Neutral</button>
                    <button class="rounded-field border border-base-300 bg-base-100 px-4 py-2 text-xs font-medium text-base-content">Outline</button>
                    <button class="rounded-field bg-error px-4 py-2 text-xs font-medium text-error-content">Error</button>
                </div>
                <div class="rounded-box border border-info/20 bg-info/10 p-3 text-xs text-info"><span class="font-medium">ℹ Info:</span> Your theme preview updates as you adjust colors.</div>
                <div class="rounded-box border border-base-200 bg-base-100 p-4 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-field bg-primary text-xs font-bold text-primary-content">T</div>
                    <p class="mt-2 text-sm font-semibold">Theme Preview Card</p>
                    <p class="mt-1 text-xs text-base-content/60">This card uses your custom colors in real-time.</p>
                    <div class="mt-3 flex gap-2"><span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] text-primary">Tag 1</span><span class="rounded-selector bg-secondary/10 px-2 py-0.5 text-[10px] text-secondary">Tag 2</span></div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-primary-content">JD</div>
                    <div><p class="text-xs font-medium">Preview Works</p><p class="text-[10px] text-base-content/50">With your tokens</p></div>
                </div>
            </div>
        </div>

        {{-- Export Panel --}}
        <div class="output-panel mt-6" id="output-panel">
            <div class="rounded-box border border-base-200 bg-base-100 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold">📄 Generated Theme CSS</h3>
                    <button id="copy-output" class="rounded-field bg-primary px-3 py-1.5 text-[10px] font-medium text-primary-content">Copy to Clipboard</button>
                </div>
                <p class="mt-1 text-[10px] text-base-content/40">Save as <code>my-custom-theme.css</code> and import in your project.</p>
                <pre class="mt-3 overflow-x-auto rounded-field bg-base-200/50 p-4 text-xs" id="output-css"><code></code></pre>
            </div>
        </div>
    </main>

    <div id="toast" class="toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown opacity-0" style="display:none"></div>

<script>
// ─── Default color values (from tokens/colors.css) ─────────────────────
const DEFAULT = {
    primary:        [62, 0.20, 48],
    secondary:      [52, 0.19, 275],
    accent:         [58, 0.16, 178],
    neutral:        [38, 0.025, 258],
    info:           [55, 0.17, 258],
    success:        [52, 0.16, 162],
    warning:        [68, 0.17, 76],
    error:          [56, 0.22, 22]
};

const COLORS = ['primary','secondary','accent','neutral','info','success','warning','error'];
let colors = JSON.parse(JSON.stringify(DEFAULT));

// ─── Build controls ─────────────────────────────────────────────────────
function buildControls() {
    const container = document.getElementById('controls');
    container.innerHTML = '';
    COLORS.forEach(name => {
        const [l, c, h] = colors[name];
        const oklch = `oklch(${l}% ${c} ${h})`;
        const div = document.createElement('div');
        div.className = 'rounded-field border border-base-200 bg-base-100 p-3';
        div.innerHTML = `
            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm border border-base-200" style="background:${oklch}"></span>
                <span class="text-xs font-medium capitalize">${name}</span>
                <span class="ml-auto text-[10px] text-base-content/40 font-mono">${oklch}</span>
            </div>
            <div class="color-row mt-2">
                <label class="text-[10px] text-base-content/50">L <span class="font-mono">${l.toFixed(0)}</span>
                    <input type="range" min="0" max="100" step="1" value="${l}" data-color="${name}" data-part="0" class="w-full mt-0.5 bg-base-200 accent-primary">
                </label>
                <label class="text-[10px] text-base-content/50">C <span class="font-mono">${c.toFixed(3)}</span>
                    <input type="range" min="0" max="0.35" step="0.005" value="${c}" data-color="${name}" data-part="1" class="w-full mt-0.5 bg-base-200 accent-primary">
                </label>
                <label class="text-[10px] text-base-content/50">H <span class="font-mono">${h.toFixed(0)}°</span>
                    <input type="range" min="0" max="360" step="1" value="${h}" data-color="${name}" data-part="2" class="w-full mt-0.5 bg-base-200 accent-primary">
                </label>
            </div>
        `;
        container.appendChild(div);
    });
}

// ─── Apply theme via CSS custom properties on a wrapper div ─────────────
function applyPreview() {
    const preview = document.querySelector('.preview-card');
    COLORS.forEach(name => {
        const [l, c, h] = colors[name];
        preview.style.setProperty(`--color-${name}`, `oklch(${l}% ${c} ${h})`);
        // content color: lighter or darker based on lightness
        const cL = l > 60 ? Math.max(l - 50, 8) : Math.min(l + 50, 95);
        preview.style.setProperty(`--color-${name}-content`, `oklch(${cL}% ${Math.min(c, 0.1)} ${h})`);
    });
    preview.style.setProperty('--color-base-100', `oklch(99% 0.004 258)`);
    preview.style.setProperty('--color-base-200', `oklch(95% 0.008 258)`);
    preview.style.setProperty('--color-base-300', `oklch(90% 0.012 258)`);
    preview.style.setProperty('--color-base-content', `oklch(18% 0.018 258)`);
}

// ─── Generate CSS output ────────────────────────────────────────────────
function generateCSS() {
    let css = `/* ─── Custom theme generated by Lis Theme Builder ─── */\n`;
    css += `@layer base {\n`;
    css += `    .custom-theme {\n`;
    COLORS.forEach(name => {
        const [l, c, h] = colors[name];
        // content color
        const cL = l > 60 ? Math.max(l - 50, 8) : Math.min(l + 50, 95);
        css += `        --color-${name}: oklch(${l}% ${c} ${h});\n`;
        css += `        --color-${name}-content: oklch(${cL}% ${Math.min(c, 0.1).toFixed(3)} ${h});\n`;
    });
    css += `        --color-base-100: oklch(99% 0.004 258);\n`;
    css += `        --color-base-200: oklch(95% 0.008 258);\n`;
    css += `        --color-base-300: oklch(90% 0.012 258);\n`;
    css += `        --color-base-content: oklch(18% 0.018 258);\n`;
    css += `        --radius-selector: 0.5rem;\n`;
    css += `        --radius-field: 0.3125rem;\n`;
    css += `        --radius-box: 0.5rem;\n`;
    css += `        --border: 1px;\n`;
    css += `        --depth: 1;\n`;
    css += `        --noise: 0;\n`;
    css += `    }\n`;
    css += `}\n`;
    css += `\n/* Usage: <html class="custom-theme"> or <div class="custom-theme"> */\n`;
    return css;
}

// ─── Events ─────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    buildControls();
    applyPreview();

    // Range sliders
    document.getElementById('controls').addEventListener('input', function(e) {
        if (e.target.type === 'range') {
            const name = e.target.dataset.color;
            const part = parseInt(e.target.dataset.part);
            const val = parseFloat(e.target.value);
            colors[name][part] = val;
            // Update label
            const label = e.target.closest('label').querySelector('span.font-mono');
            if (label) {
                const fmt = part === 1 ? val.toFixed(3) : val.toFixed(0);
                label.textContent = fmt + (part === 2 ? '°' : '');
            }
            // Update swatch
            const swatch = e.target.closest('.rounded-field').querySelector('.h-3');
            if (swatch) swatch.style.background = `oklch(${colors[name][0]}% ${colors[name][1]} ${colors[name][2]})`;
            // Update oklch text
            const oklchSpan = e.target.closest('.rounded-field').querySelector('.text-base-content\\/40');
            if (oklchSpan) oklchSpan.textContent = `oklch(${colors[name][0].toFixed(0)}% ${colors[name][1].toFixed(3)} ${colors[name][2].toFixed(0)})`;
        }
    });

    // Apply button
    document.getElementById('apply-btn').addEventListener('click', applyPreview);

    // Reset
    document.getElementById('reset-btn').addEventListener('click', function() {
        colors = JSON.parse(JSON.stringify(DEFAULT));
        buildControls();
        applyPreview();
    });

    // Export
    document.getElementById('export-btn').addEventListener('click', function() {
        const css = generateCSS();
        document.getElementById('output-css').querySelector('code').textContent = css;
        document.getElementById('output-panel').classList.add('is-open');
        document.getElementById('output-panel').scrollIntoView({ behavior: 'smooth' });
    });

    // Copy
    document.getElementById('copy-output').addEventListener('click', function() {
        const code = document.getElementById('output-css').querySelector('code');
        navigator.clipboard.writeText(code.textContent).then(() => {
            const toast = document.getElementById('toast');
            toast.textContent = '✓ CSS copied to clipboard!';
            toast.style.display = 'block';
            toast.className = 'toast fixed bottom-6 left-1/2 z-50 -translate-x-1/2 rounded-selector bg-neutral px-5 py-2.5 text-xs font-medium text-neutral-content shadow-dropdown';
            setTimeout(() => { toast.style.display = 'none'; }, 2000);
        });
    });

    // Dark toggle
    document.getElementById('dark-toggle').addEventListener('click', function() {
        const html = document.documentElement;
        html.classList.toggle('dark');
        localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
    });
});
</script>
    @include('partials.toast')
</body>
</html>
