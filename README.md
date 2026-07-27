<div align="center">

# 🏥 Shubham International Hospital

**A Modern Laravel + Tailwind CSS v4 Hospital Website**

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-6-646CFF?logo=vite&logoColor=white)](https://vitejs.dev)
[![Poppins](https://img.shields.io/badge/Font-Poppins-FF69B4)](https://fonts.google.com/specimen/Poppins)

</div>

---

## 📖 Table of Contents

- [What Was Built](#-what-was-built)
- [Project Structure](#-project-structure)
- [CSS Architecture — Why Broken Into Multiple Files?](#-css-architecture--why-broken-into-multiple-files)
- [File-by-File Explanation](#-file-by-file-explanation)
  - [Theme Layer](#1-theme-layer-resourcescsstheme)
  - [Base Layer](#2-base-layer-resourcescssbase)
  - [Component Layer](#3-component-layer-resourcescsscomponents)
  - [Utility Layer](#4-utility-layer-resourcescssutilities)
  - [Theme Overrides](#5-theme-overrides-resourcescssthemes)
  - [Entry Point & Assets](#6-entry-point--assets)
- [How to Read Long Tailwind Class Strings Faster](#-how-to-read-long-tailwind-class-strings-faster)
- [How Dark Mode Works](#-how-dark-mode-works)
- [How the Mobile Sidebar Works](#-how-the-mobile-sidebar-works)
- [Blade Layouts](#-blade-layouts-public--admin)
- [Routes & Pages](#-routes--pages)
- [How to Create Your Own Theme](#-how-to-create-your-own-theme-custom-light--dark)
- [How to Achieve This Yourself (Step-by-Step)](#-how-to-achieve-this-yourself-step-by-step)
- [Documentation Links & Further Reading](#-documentation-links--further-reading)
- [Key Takeaways](#-key-takeaways)
- [Guides](#-guides)

---

## 🏗️ What Was Built

A full design system architecture for a hospital website using **Laravel 11** and **Tailwind CSS v4**, including:

| Feature | Description |
|---|---|
| **Design Tokens** | Colors, typography, spacing, shadows, animations — all in one place |
| **Base Styles** | Reset, globals, typography defaults for rich text |
| **UI Components** | Buttons, cards, forms, modals, tables, sidebar, header |
| **Dark Mode** | Class-based toggle with localStorage persistence |
| **5 Public Pages** | Home, Services, Doctors, Departments, Contact — all with routes |
| **Self-hosted Fonts** | Poppins loaded locally via `@font-face` |
| **@utility Shortcuts** | Custom utility classes to reduce repetitive class strings |
| **Shared Blade Layouts** | `layouts/public.blade.php` + `layouts/admin.blade.php` |
| **Admin Dashboard** | `/admin` route with stats cards, appointments table, quick actions |

---

## 📂 Project Structure

```
.
├── app/
│   ├── Http/Controllers/
│   │   ├── Controller.php
│   │   ├── PageController.php
│   │   └── ViewController.php
│   ├── Models/User.php
│   └── Providers/AppServiceProvider.php
│
├── bootstrap/
│   ├── app.php
│   └── providers.php
│
├── config/                              ← Laravel config (app, auth, cache, db, etc.)
│
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/                      ← Cache, jobs, users tables
│   ├── seeders/DatabaseSeeder.php
│   └── database.sqlite
│
├── public/
│   ├── index.php
│   └── .htaccess
│
├── resources/
│   ├── css/
│   │   ├── app.css                     ← Main entry (imports everything)
│   │   ├── font.css                    ← @font-face declarations for Poppins
│   │   ├── components.css
│   │   ├── print.css
│   │   ├── themes/
│   │   │   ├── index.css               ← Imports ALL theme files
│   │   │   ├── lis-{dark,sepia,hospital,midnight,tokyo}.css  ← Hand-crafted themes
│   │   │   ├── _all.css                ← 100 spectrum themes (generated)
│   │   │   ├── _pro.css                ← 71 professional themes (generated)
│   │   │   ├── _extra.css              ← 100+ extra themes (generated)
│   │   │   ├── generate-pro.php
│   │   │   └── generate-extra.php
│   │   ├── tokens/
│   │   │   ├── index.css               ← Imports all token files
│   │   │   ├── colors.css, typography.css
│   │   │   ├── spacing.css, shadows.css, border.css
│   │   └── utilities/depth.css
│   │
│   ├── fonts/
│   │   ├── Poppins-Regular.woff2
│   │   ├── Poppins-Medium.woff2
│   │   ├── Poppins-SemiBold.woff2
│   │   ├── Poppins-Bold.woff2
│   │   └── Poppins-ExtraBold.woff2
│   │
│   ├── js/app.js
│   │
│   └── views/
│       ├── builder.blade.php
│       ├── colors.blade.php
│       ├── components.blade.php
│       ├── components-demo.blade.php
│       ├── css-components.blade.php
│       ├── css-utilities.blade.php
│       ├── docs.blade.php
│       ├── examples.blade.php
│       ├── playground.blade.php
│       ├── routes-status.blade.php
│       ├── sitemap.blade.php
│       ├── tables.blade.php
│       ├── welcome.blade.php
│       ├── components/                  ← 44 UI component views
│       ├── pages/
│       │   ├── admin/                  ← {analytics, dashboard, settings, users}
│       │   ├── blog, changelog, contact, departments
│       │   ├── doctors, faq, gallery, pricing, profile, services
│       └── partials/
│           ├── codeblock.blade.php
│           ├── font-preload.blade.php   ← Preload hints for self-hosted fonts
│           └── toast.blade.php
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── tests/
│   ├── Feature/  {ExampleTest, RouteTest}
│   ├── Unit/ExampleTest.php
│   └── TestCase.php
│
├── Root files:
│   ├── .env, artisan, composer.json, package.json
│   ├── vite.config.js
│   ├── README.md
│   ├── SELFHOST-FONTS.md               ← Font self-hosting guide
│   └── THEME-SYSTEM.md                 ← 200+ theme system guide
```

---

## 🧠 CSS Architecture — Why Broken Into Multiple Files?

The CSS is split into multiple files following **ITCSS** (Inverted Triangle CSS) and **CUBE CSS** principles. Here's why:

### The Problem With One Big CSS File

```css
/* ❌ Bad - single 2000-line file */
.btn { ... }
h1 { ... }
.card { ... }
@media (prefers-color-scheme: dark) { ... }
.text-center { ... }
```

- Hard to find anything
- Everyone touches the same file → merge conflicts
- No clear separation of concerns
- Impossible to know what's safe to delete

### The Solution: Layer-Based Architecture

```
LESS SPECIFICITY ─────────────────────────────────────────► MORE SPECIFICITY
                    ┌──────────────────┐
                    │  1. THEME        │  ← Design tokens (variables)
                    │  (what values?)  │
                    ├──────────────────┤
                    │  2. BASE         │  ← Element defaults (h1, p, a)
                    │  (default look?) │
                    ├──────────────────┤
                    │  3. COMPONENTS   │  ← Reusable patterns (.btn, .card)
                    │  (what patterns?)│
                    ├──────────────────┤
                    │  4. UTILITIES    │  ← Helper classes (.scrollbar-thin)
                    │  (quick fixes?)  │
                    ├──────────────────┤
                    │  5. THEMES       │  ← Dark/light/hospital overrides
                    │  (what variant?) │
                    └──────────────────┘
```

### Benefits of this approach:

| Benefit | Why |
|---|---|
| **Single source of truth** | Change brand color once in `theme/colors.css`, it updates everywhere |
| **Separation of concerns** | Each file has one job. Easy to understand, easy to delete |
| **Team-friendly** | Multiple devs can edit different files without merge conflicts |
| **CSS variable driven** | Change a value in the theme layer, and components/base automatically adapt |
| **Dark mode ready** | `dark.css` redefines the same CSS variables → everything swaps seamlessly |
| **Scalable** | Add new components by creating a new file in `components/` and importing it in `app.css` |

---

## 📁 File-by-File Explanation

### 1. Theme Layer (`resources/css/theme/`)

These files define **design tokens** — the raw values that everything else references.

#### `theme/index.css`
The barrel file that imports all theme files. Think of it as a table of contents.

```css
@import './colors.css';
@import './typography.css';
@import './spacing.css';
@import './radius.css';
@import './shadows.css';
@import './animations.css';
```

#### `theme/colors.css`

Defines the **brand palette**, **neutral palette**, and **semantic colors** inside `@theme`.

```css
@theme {
    --color-brand-500: #0e7c7b;  /* Primary teal */
    --color-neutral-100: #f6faf9; /* Page background */
    --color-neutral-900: #0b2027; /* Heading color */
    --color-surface: #ffffff;     /* Card background */
}
```

**What this does:** Tailwind v4 automatically converts `--color-*` variables into utility classes like `bg-brand-500`, `text-neutral-900`, `border-surface`, etc. No need to manually configure `tailwind.config.js`.

**📚 Docs:** [Tailwind v4 — Theme Variables](https://tailwindcss.com/docs/theme)

#### `theme/typography.css`

Defines font families, type scale, font weights, and letter spacing.

```css
@theme {
    --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --font-display: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --text-4xl: 2.25rem;
    --font-weight-semibold: 600;
    --tracking-tight: -0.025em;
}
```

These generate classes like `font-sans`, `font-display`, `text-4xl`, `font-semibold`, `tracking-tight`.

#### `theme/animations.css`

Custom keyframes and animation shorthands:

```css
@theme {
    --animate-fade-in-down: fade-in-down 0.4s ease-out;
    --animate-slide-up: slide-up 0.35s ease-out;
    --animate-heartbeat: heartbeat 1.5s ease-in-out infinite;
}
```

Usage: `class="animate-fade-in-down"`, `class="animate-heartbeat"`

---

### 2. Base Layer (`resources/css/base/`)

These files set **default styles for bare HTML elements** inside `@layer base`.

#### `base/reset.css`

Tiny resets on top of Tailwind's built-in preflight:
- `-webkit-tap-highlight-color: transparent` (removes mobile tap flash)
- Global `:focus-visible` outline
- Image/Media max-width defaults

#### `base/globals.css`

Body defaults, selection color, scroll behavior:

```css
@layer base {
    body {
        font-family: var(--font-sans);
        font-size: var(--text-base);
        line-height: var(--text-base--line-height);
        color: var(--color-neutral-900);
        background-color: var(--color-neutral-100);
        min-height: 100dvh;
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
        transition: color 0.3s ease, background-color 0.3s ease;
    }
    ::selection {
        background-color: var(--color-brand-200);
        color: var(--color-brand-900);
    }
}
```

#### `base/typography.css`

Rich text defaults for headings, paragraphs, links, lists, blockquotes:

```css
@layer base {
    h1 { font-family: var(--font-display); font-size: var(--text-4xl); }
    a { color: var(--color-brand-500); }
    a:hover { color: var(--color-brand-600); text-decoration: underline; }
}
```

**💡 Why two `typography.css` files?**
- `theme/typography.css` = **raw values** (what sizes exist?)
- `base/typography.css` = **applied defaults** (how should `<h1>` look?)

---

### 3. Component Layer (`resources/css/components/`)

Reusable UI patterns inside `@layer components`.

#### `components/button.css`

Base `.btn` class with size and variant modifiers:

```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-secondary">Secondary</button>
<button class="btn btn-outline">Outline</button>
<button class="btn btn-ghost">Ghost</button>
<button class="btn btn-danger">Delete</button>
<button class="btn btn-sm">Small</button>
<button class="btn btn-lg">Large</button>
```

**Key features:**
- `display: inline-flex` with `gap: 0.5rem` for icon + text spacing
- `transition: all 0.2s ease` for smooth hover effects
- `:focus-visible` outline for keyboard navigation
- `:disabled` state with reduced opacity

**📚 Docs:** [Tailwind — Buttons](https://tailwindcss.com/docs/buttons)

#### `components/card.css`

```html
<div class="card">Basic card</div>
<div class="card card-hover">Card with hover lift effect</div>
```

#### `components/form.css`

```html
<input class="form-input" />
<select class="form-select">
<textarea class="form-textarea">
```

All styled with `transition-colors` and `focus:ring` for consistent form appearance.

#### `components/modal.css`
Modal overlay and dialog panel with backdrop blur.

#### `components/header.css`
Site header component styles.

#### `components/sidebar.css`
**Two things in one file:**
1. Admin panel sidebar (`.sidebar`, `.sidebar-link`, etc.) — the original component
2. Mobile offcanvas navigation (`.mobile-sidebar-overlay`, `.mobile-sidebar-panel`) — added later

#### `components/table.css`
Data table with striped rows and hover states.

---

### 4. Utility Layer (`resources/css/utilities/`)

Small, single-purpose helper classes.

#### `utilities/scrollbar.css`
Custom scrollbar styling (thin, branded scrollbar).

#### `utilities/text.css`
Text helper utilities (truncation, wrapping, etc.).

#### `utilities/helpers.css`
Miscellaneous utility classes.

#### `utilities/shortcuts.css` — ⚡ `@utility` Shortcuts

This file defines **custom Tailwind v4 utility classes** using the `@utility` directive. These collapse frequently-repeated class patterns into single, meaningful class names.

```css
@utility badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
}
```

**Before (7+ classes):**
```html
<span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/5 px-4 py-2 text-sm font-medium text-brand-500">
```

**After (3 classes + color variants):**
```html
<span class="badge-pill border border-brand-500/30 bg-brand-500/5 text-brand-500 text-sm font-medium">
```

| Shortcut | Replaces | Used In |
|---|---|---|
| `badge-pill` | `inline-flex items-center gap-2 rounded-full ... px-4 py-2` | Section badges on every page |
| `icon-box` | `flex h-14 w-14 items-center justify-center rounded-xl shadow-sm transition-transform group-hover:scale-110` | Service/department icon cards |
| `card-glass` | `rounded-2xl border border-neutral-200/80 bg-white p-8 shadow-sm dark:bg-surface` | Card grids (services, doctors, departments) |
| `page-header` | `relative overflow-hidden py-16 sm:py-24` | Top hero section on inner pages |
| `cta-section` | `py-16 sm:py-20` | Light background section before CTA |
| `cta-banner` | `relative mx-auto max-w-2xl overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center shadow-xl sm:px-14 sm:py-20` | Call-to-action banners |
| `dark-toggle` | `rounded-lg p-2 text-neutral-500 transition-colors hover:bg-neutral-200 ...` | Dark mode toggle button in both layouts |

**How `@utility` works in Tailwind v4:**
- Define once in a CSS file with `@utility name { ... }`
- Use `class="name"` in HTML — no JavaScript or config needed
- You can STILL add color/responsive variants alongside: `class="card-glass bg-white dark:bg-surface"`
- **📚 Docs:** [Tailwind v4 — `@utility`](https://tailwindcss.com/docs/functions-and-directives#utility)

---

### 5. Theme Overrides (`resources/css/themes/`)

#### `themes/dark.css`
The magic of dark mode. When `.dark` class is on `<html>`, ALL CSS variables are redefined:

```css
.dark {
    --color-brand-500: #2dd4bf;  /* Brighter teal for dark bg */
    --color-neutral-100: #0b2027; /* Dark background */
    --color-neutral-900: #f8fafc; /* Light text */
    --color-surface: #141a1e;     /* Dark card background */
}
```

**You don't need `dark:` variants for color tokens!** `bg-neutral-100` automatically becomes dark in dark mode because the variable changes.

**But you DO need `dark:` variants for hardcoded colors** like `bg-white` → needs `dark:bg-surface`.

#### `themes/light.css`
Light mode refinements (mostly empty since light is the default).

#### `themes/hospital.css`
Hospital-specific decorative patterns (medical cross background, hero overlays).

---

### 6. Entry Point & Assets

#### `app.css` — The Main Entry Point

The most important file. It imports everything in the correct **dependency order**:

```css
@import 'tailwindcss';          /* 1. Tailwind itself */
@custom-variant dark (...);      /* 2. Dark mode strategy */
@source '../views';              /* 3. Scan paths for classes */
@import './theme/index.css';     /* 4. Design tokens */
@import './base/reset.css';      /* 5. Base layer */
@import './base/globals.css';
@import './base/typography.css';
@import './components/button.css'; /* 6. Components */
@import './components/card.css';
@import './components/form.css';
@import './components/modal.css';
@import './components/header.css';
@import './components/sidebar.css';
@import './components/table.css';
@import './utilities/scrollbar.css';  /* 7. Utilities */
@import './utilities/text.css';
@import './utilities/helpers.css';
@import './utilities/shortcuts.css';  /* ⚡ @utility shortcuts */
@import './themes/light.css';      /* 8. Theme overrides */
@import './themes/dark.css';
@import './themes/hospital.css';
```

**Order matters because:**
- Theme must come first (components reference theme variables)
- Base comes before components (components override base defaults)
- Utilities come last (they should win specificity battles)
- Theme overrides come last (dark mode overrides everything)

#### `font.css`
Self-hosts Poppins via `@font-face`:

```css
@font-face {
    font-family: 'Poppins';
    src: url('../fonts/Poppins-Regular.woff2') format('woff2');
    font-weight: 400;
    font-display: swap; /* ⬅ Shows text immediately in fallback font */
}
```

**💡 `font-display: swap`** — prevents invisible text while font loads. Text renders in a system font first, then swaps to Poppins when loaded.

#### `vite.config.js`
Removed the `bunny()` font plugin since fonts are now self-hosted locally.

---

## 🧠 How to Read Long Tailwind Class Strings Faster

If you see a class string like:
```html
<div class="card card-hover group rounded-2xl border border-neutral-200/80 bg-white p-8 shadow-sm dark:bg-surface">
```

**Don't read it left-to-right.** Train your eyes to scan by the **6-Group System**:

```
┌────────────┬────────────────────────────────┬──────────────────────────┐
│ Group      │ What it controls               │ Example classes          │
├────────────┼────────────────────────────────┼──────────────────────────┤
│ 1. Layout  │ display, position, flex/grid   │ flex, grid, hidden,      │
│            │                                │ relative, absolute       │
│ 2. Sizing  │ width, height, padding, margin │ w-full, h-14, p-8, mt-4 │
│ 3. Styling │ colors, borders, shadows       │ bg-white, text-neutral,  │
│            │                                │ border, shadow-sm        │
│ 4. Typo.   │ font, size, weight, alignment  │ text-sm, font-semibold,  │
│            │                                │ text-center              │
│ 5. Behavior│ transitions, cursors, overflow │ transition-colors,       │
│            │                                │ hover:scale-110          │
│ 6. Variants│ responsive, states, dark mode  │ sm:, md:, hover:,        │
│            │                                │ dark:, group-hover:      │
└────────────┴────────────────────────────────┴──────────────────────────┘
```

### Scan by Group, Not by Word

```
Layout:     card card-hover group
Sizing:     rounded-2xl p-8
Styling:    border border-neutral-200/80 bg-white shadow-sm
Variants:   dark:bg-surface
```

**In one glance:** "It's a card with rounded corners and padding, light background with subtle border and shadow, and in dark mode the background switches."

### Read Variants Right-to-Left

```
dark:hover:bg-neutral-200
```

Read as: "When in **dark mode** AND **hovered**, set background."

The format: `{condition}:{property}-{value}`

### Build a Mental Shortcut Table

When we use `@utility` shortcuts (see above), you only have to learn a few:

| See | Think |
|---|---|
| `badge-pill` | "Section label pill" |
| `card-glass` | "Card with border + shadow + dark surface" |
| `icon-box` | "Colored icon container in a card" |
| `page-header` | "Top section with padding + overflow hidden" |
| `dark-toggle` | "Dark mode button with hover states" |

### The Golden Rule

**You don't need to read every class.** Spot the **exceptions** — what's different from the pattern. If most cards use `card card-hover card-glass` and one has `card card-hover card-glass !bg-red-50`, the `!bg-red-50` is the only thing worth reading.

Think of Tailwind classes as **CSS shorthand**: `p-8` means `padding: 2rem`, and `dark:bg-surface` replaces `@media (prefers-color-scheme: dark) { background-color: #141a1e; }`. Once you know the shorthand, the "long strings" become the most concise way to express styles.

---

## 🌙 How Dark Mode Works

### The Architecture

```
1. User clicks moon/sun icon
2. JavaScript toggles .dark class on <html>
3. Tailwind's @custom-variant dark activates
4. dark.css redefines ALL CSS variables
5. Every class using those variables auto-updates
```

### The Toggle Implementation

**Flash prevention** — an inline `<script>` in the `<head>` runs before the page renders:

```html
<script>
    (function() {
        const stored = localStorage.getItem('dark-mode');
        if (stored === 'true' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>
```

**The toggle button** swaps sun/moon icons using Tailwind's `dark:` variant:

```html
<button id="dark-toggle" aria-label="Toggle dark mode">
    <!-- Sun icon (shown in dark mode) -->
    <svg class="hidden dark:block h-5 w-5" aria-hidden="true">...</svg>
    <!-- Moon icon (shown in light mode) -->
    <svg class="block dark:hidden h-5 w-5" aria-hidden="true">...</svg>
</button>
```

**The toggle script** saves preference to `localStorage`:

```javascript
document.getElementById('dark-toggle').addEventListener('click', function() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dark-mode', isDark);
});
```

### Key Insight: CSS Variable Inheritance

The reason dark mode is so clean is **CSS variable inheritance**:

```css
/* Light mode (default): */
--color-neutral-100: #f6faf9;   /* light bg */
--color-neutral-900: #0b2027;   /* dark text */

/* Dark mode (.dark on <html>): */
--color-neutral-100: #0b2027;   /* dark bg */
--color-neutral-900: #f8fafc;   /* light text */
```

So `bg-neutral-100 text-neutral-900` adapts automatically — no `dark:` prefix needed!

**When DO you need `dark:` variants?**
- `bg-white` → `dark:bg-surface` (hardcoded color, not a variable)
- `border-neutral-200/80` → `dark:border-neutral-200` (opacity modifier in light mode)
- Any hardcoded Hex color or Tailwind color that isn't using your custom tokens

---

## 📱 How the Mobile Sidebar Works

### The CSS

```css
.mobile-sidebar-overlay {
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}
.mobile-sidebar-overlay.is-open {
    opacity: 1;
    pointer-events: auto;
}

.mobile-sidebar-panel {
    transform: translateX(100%);
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}
.mobile-sidebar-panel.is-open {
    transform: translateX(0);
}
```

### The JavaScript (`resources/js/app.js`)

```javascript
// Finds all [data-toggle-mobile-menu] buttons
// Adds is-open class to overlay + panel on click
// Closes on: X button, overlay click, Escape key
// Manages aria-expanded for accessibility
// Focus management: moves into panel on open, returns on close
```

### The HTML Structure

```html
<!-- Backdrop -->
<div id="mobile-sidebar-overlay"
     class="mobile-sidebar-overlay"
     data-close-mobile-menu
     aria-hidden="true"></div>

<!-- Panel -->
<div id="mobile-sidebar-panel"
     class="mobile-sidebar-panel"
     role="dialog"
     aria-modal="true"
     aria-label="Navigation menu">
    <!-- Brand header with X close button -->
    <!-- Navigation links (current page highlighted) -->
    <!-- Contact info + Book Appointment CTA -->
</div>
```

### Data Attribute API

| Attribute | Purpose |
|---|---|
| `data-toggle-mobile-menu` | Put on hamburger buttons to open the sidebar |
| `data-close-mobile-menu` | Put on X buttons and overlay to close |

---

## 🧩 Blade Layouts (Public + Admin)

Instead of repeating the HTML boilerplate (header, nav, footer, dark mode toggle, scripts) on every page, we extract those into **shared layouts** that pages "extend."

### How Layouts Work

```
┌─ layouts/public.blade.php ─────────────────────────────┐
│  <!DOCTYPE html>                                        │
│  <head>                                                  │
│    ★ Flash-prevention script (dark mode)                │
│    ★ prefers-reduced-motion style                       │
│    ★ Vite assets (@vite)                                 │
│    ★ <title>@yield('title')</title>                     │
│  </head>                                                 │
│  <body>                                                  │
│    ★ Mobile sidebar (overlay + panel)                   │
│    ★ Announcement bar (emergency contact)               │
│    ★ Sticky header with nav + dark toggle + hamburger   │
│    ╔═══════════════════════════════════════════════════╗ │
│    ║   @yield('content')  ← Each page fills this in  ║ │
│    ╚═══════════════════════════════════════════════════╝ │
│    ★ Footer with links, contact, copyright              │
│    ★ Dark mode toggle JavaScript                        │
│  </body>                                                 │
└──────────────────────────────────────────────────────────┘
```

### Public Page Example

A page that uses the public layout just needs its unique content:

```blade
{{-- resources/views/pages/services.blade.php --}}
@extends('layouts.public', ['title' => 'Our Services'])

{{-- This becomes the <title> tag content --}}
{{-- The 'title' variable is accessed via @yield('title') in the layout --}}

@section('content')
    {{-- Only the unique page HTML here --}}
    <section class="page-header bg-white dark:bg-neutral-100">
        <h1 class="text-4xl font-bold">Our Services</h1>
    </section>
    {{-- ... rest of the page ---}}
@endsection
```

### Admin Layout (`layouts/admin.blade.php`)

```
┌─ layouts/admin.blade.php ──────────────────────────────┐
│  <!DOCTYPE html>                                        │
│  <head>                                                  │
│    ★ Flash prevention + reduced-motion + Vite            │
│    ★ <title>@yield('title', 'Admin — ...')</title>      │
│  </head>                                                 │
│  <body class="bg-neutral-50 ...">                       │
│  ┌─ Sidebar ───────────────────────────────────────┐    │
│  │  SI · Shubham Admin                             │    │
│  │  🏠 Dashboard ← active state highlighted         │    │
│  │  📅 Appointments                                │    │
│  │  👥 Doctors                                     │    │
│  │  🏛️ Departments                                 │    │
│  │  ⚙️ Settings                                    │    │
│  │  ───────────────────                             │    │
│  │  👤 Admin · admin@hospital.com                  │    │
│  └─────────────────────────────────────────────────┘    │
│                                                         │
│  ml-[var(--spacing-sidebar)]                             │
│  ┌─ Top Bar ──────────────────────────────────────┐    │
│  │  Dashboard                    🌙  View Site →  │    │
│  └─────────────────────────────────────────────────┘    │
│  ╔═══════════════════════════════════════════════════╗  │
│  ║   @yield('content')  ← Admin page content       ║  │
│  ╚═══════════════════════════════════════════════════╝  │
│  </body>                                                │
└──────────────────────────────────────────────────────────┘
```

### Auto-Highlighting Navigation

Both layouts **automatically highlight the current page** in the nav:

```blade
@php $route = request()->route() ? request()->route()->getName() : ''; @endphp

@foreach ([['Home', 'home'], ['Services', 'services']] as [$label, $routeName])
    <a href="{{ route($routeName) }}"
       class="{{ $route === $routeName ? 'text-brand-500' : 'text-neutral-600' }}">
        {{ $label }}
    </a>
@endforeach
```

When the current route matches the link's route name, it gets `text-brand-500` — no JavaScript needed.

### Benefits

| Before (no layouts) | After (with layouts) |
|---|---|
| Each page is ~200-400 lines of full HTML | Each page is ~50-100 lines — just the unique content |
| Change header? Edit 5 files | Change header? Edit 1 file (`layouts/public.blade.php`) |
| Dark mode toggle declared 5 times | Dark mode toggle declared once in the layout |
| Easy to forget scripts/styles | Everything is included automatically |

---

## 🗺️ Routes & Pages

```php
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::controller(PageController::class)->group(function () {
    Route::get('/services', 'services')->name('services');
    Route::get('/doctors', 'doctors')->name('doctors');
    Route::get('/departments', 'departments')->name('departments');
    Route::get('/contact', 'contact')->name('contact');
});

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('pages.admin.dashboard');
    })->name('admin.dashboard');
});
```

### Controller (`app/Http/Controllers/PageController.php`)

```php
class PageController extends Controller
{
    public function services() { return view('pages.services'); }
    public function doctors() { return view('pages.doctors'); }
    public function departments() { return view('pages.departments'); }
    public function contact() { return view('pages.contact'); }
}
```

### Pages Available

| Route | View | Content |
|---|---|---|
| `/` | `welcome.blade.php` | Hero, stats cards, services preview, newsletter, footer |
| `/services` | `pages/services.blade.php` | 9 medical services with color-coded icon cards |
| `/doctors` | `pages/doctors.blade.php` | 9 doctor profiles with initials avatars and specialties |
| `/departments` | `pages/departments.blade.php` | 9 departments with bed counts and descriptions |
| `/contact` | `pages/contact.blade.php` | Contact form, address, phone, email, hours |
| `/admin` | `pages/admin/dashboard.blade.php` | Admin dashboard with stats, appointments table, quick actions |

---

## 🎨 How to Create Your Own Theme (Custom Light + Dark)

This project uses **CSS variable overrides** to switch between light and dark mode. The same approach works for creating completely custom themes (e.g., "Midnight Blue", "Sepia", "High Contrast").

### The Architecture

```
Theme = a set of CSS variable values
        ↓
Applies when a CSS class is present on <html>
        ↓
Every part of the UI that references those variables automatically updates
```

### Step 1: Define Your Theme Variables

Create a new file in `resources/css/themes/` — say `midnight.css`:

```css
/* resources/css/themes/midnight.css */
html.midnight {
    --color-brand-500: #60a5fa;       /* Blue primary */
    --color-brand-600: #3b82f6;
    --color-neutral-100: #0f172a;      /* Slate 900 - dark bg */
    --color-neutral-200: #1e293b;      /* Slate 800 - borders */
    --color-neutral-500: #94a3b8;      /* Slate 400 - body text */
    --color-neutral-900: #f8fafc;      /* Slate 50 - headings */
    --color-surface: #1e293b;          /* Card backgrounds */
    --color-brand-200: #3b82f680;      /* Selection highlight */
}
```

### Step 2: Import the Theme File

Add it to `app.css`:

```css
@import './themes/midnight.css';
```

### Step 3: Toggle the Theme

Add a button that switches the `class` on `<html>`:

```javascript
function setTheme(theme) {
    document.documentElement.className = theme;
    localStorage.setItem('theme', theme);
}

document.getElementById('theme-midnight').addEventListener('click', function() {
    setTheme('midnight');
});
```

### The Rule of Thumb

| If you define colors as… | You need… | Example |
|---|---|---|
| CSS variables (`--color-brand-500`) | **Nothing** — they auto-adapt | `bg-neutral-100` works in all themes |
| Hardcoded values (`bg-white`, `text-black`) | **Override for each theme** | `bg-white dark:bg-surface midnight:bg-slate-800` |
| Tailwind named colors (`bg-slate-100`) | **Override or use `:where()` scoping** | Depends on the color |

> 🎨 **Full theme system reference:** See [`THEME-SYSTEM.md`](./THEME-SYSTEM.md) — covers the 200+ theme architecture, OKLCH color space, PHP generators, and custom variant registration.

### CSS Variable Reference

Here's every variable you can override to create a theme:

```css
html.midnight {
    /* --- Brand palette --- */
    --color-brand-50:  ...;
    --color-brand-100: ...;
    --color-brand-200: ...;  /* Selection highlight */
    --color-brand-500: ...;  /* Primary buttons, links */
    --color-brand-600: ...;  /* Hover state */
    --color-brand-900: ...;  /* Dark brand text */

    /* --- Neutral palette --- */
    --color-neutral-100: ...;  /* Page background */
    --color-neutral-200: ...;  /* Borders, dividers */
    --color-neutral-300: ...;  /* Subtle borders */
    --color-neutral-400: ...;  /* Muted icons */
    --color-neutral-500: ...;  /* Body text */
    --color-neutral-600: ...;  /* Slightly darker text */
    --color-neutral-700: ...;  /* Secondary headings */
    --color-neutral-900: ...;  /* Primary headings */

    /* --- Surface (card/component bg) --- */
    --color-surface:     ...;  /* Card, dropdown, modal bg */

    /* --- Semantic (optional) --- */
    --color-success: ...;  /* Green for success states */
    --color-warning: ...;  /* Amber for warnings */
    --color-error:   ...;  /* Red for errors */
}
```

### Example: Three Custom Themes

```css
/* Sepia (warm, easy on eyes) */
html.sepia {
    --color-neutral-100: #fbf7f0;
    --color-neutral-200: #e8dcc8;
    --color-neutral-500: #5b4636;
    --color-neutral-900: #2c1810;
    --color-surface: #fff8f0;
    --color-brand-500: #c17817;
}

/* High Contrast (accessibility) */
html.high-contrast {
    --color-neutral-100: #000000;
    --color-neutral-200: #333333;
    --color-neutral-500: #ffffff;
    --color-neutral-900: #ffffff;
    --color-surface: #111111;
    --color-brand-500: #ffff00;
}

/* Midnight Blue (existing dark theme variant) */
html.midnight {
    --color-neutral-100: #0f172a;
    --color-neutral-200: #1e293b;
    --color-neutral-500: #94a3b8;
    --color-neutral-900: #f8fafc;
    --color-surface: #1e293b;
    --color-brand-500: #60a5fa;
}
```

Then create a theme switcher:

```html
<select onchange="setTheme(this.value)">
    <option value="">Default (Light)</option>
    <option value="dark">Dark Mode</option>
    <option value="sepia">Sepia</option>
    <option value="midnight">Midnight Blue</option>
    <option value="high-contrast">High Contrast</option>
</select>
```

### Why CSS Variables Beat `dark:` Variants

| Approach | One color change | Dark mode | Custom themes |
|---|---|---|---|
| **CSS Variables** | Update 1 variable ✅ | Variables auto-switch ✅ | Add 1 file ✅ |
| **`dark:` variants** | Search & replace 50 files ❌ | Works ✅ | Impractical → need `midnight:`, `sepia:` on every class ❌ |

**Bottom line:** Put colors in CSS variables → get unlimited themes for free.

---

## 🚀 How to Achieve This Yourself (Step-by-Step)

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- A Laravel 11 project (`composer create-project laravel/laravel .`)

### Step 1: Install Dependencies

```bash
npm install
npm install -D tailwindcss @tailwindcss/vite
```

### Step 2: Configure Vite (`vite.config.js`)

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({ input: ['resources/css/app.css', 'resources/js/app.js'], refresh: true }),
        tailwindcss(),
    ],
});
```

### Step 3: Set Up `app.css`

Create `resources/css/app.css` with:

```css
@import 'tailwindcss';
@custom-variant dark (&:where(.dark, .dark *));
@source '../views';
@source '../js';
```

### Step 4: Create Theme Tokens

Create `resources/css/theme/` with `colors.css`, `typography.css`, `spacing.css`, etc.

Each file uses `@theme { ... }` to define CSS variables that Tailwind converts into utility classes.

**📚 Docs:** [Tailwind v4 Theme](https://tailwindcss.com/docs/theme)

### Step 5: Create Base Styles

Create `resources/css/base/` with `reset.css`, `globals.css`, `typography.css`.

Use `@layer base { ... }` to define default element styles.

**📚 Docs:** [Tailwind v4 Layers](https://tailwindcss.com/docs/functions-and-directives#layer)

### Step 6: Create Components

Create `resources/css/components/` with `button.css`, `card.css`, `form.css`, etc.

Use `@layer components { ... }` to define reusable patterns.

### Step 7: Create `@utility` Shortcuts (Optional)

Create `resources/css/utilities/shortcuts.css` and define custom utility classes:

```css
@utility badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
}

@utility card-glass {
    border-radius: 1rem;
    border: 1px solid var(--color-neutral-200);
    background-color: var(--color-surface);
    padding: 2rem;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
}
```

**📚 Docs:** [Tailwind v4 — `@utility`](https://tailwindcss.com/docs/functions-and-directives#utility)

### Step 8: Set Up Dark Mode

Create `resources/css/themes/dark.css`:

```css
.dark {
    --color-brand-500: #2dd4bf;
    --color-neutral-100: #0b2027;
    --color-neutral-900: #f8fafc;
    --color-surface: #141a1e;
    /* ... etc ... */
}
```

Add the flash-prevention script to your `<head>` and the toggle button + JS.

### Step 9: Import Everything in `app.css`

```css
@import 'tailwindcss';
@custom-variant dark (...);
@source '../views';
@import './theme/index.css';
@import './base/reset.css';
@import './components/button.css';
@import './themes/dark.css';
```

### Step 10: Self-Host Fonts

1. Download `.woff2` files from Google Fonts
2. Put them in `resources/fonts/`
3. Create `resources/css/font.css` with `@font-face` declarations
4. Import `font.css` in `app.css`

> 📘 **Full guide:** See [`SELFHOST-FONTS.md`](./SELFHOST-FONTS.md) — covers downloading, `@font-face`, preloading, and verification.

### Step 11: Set Up Routes & Pages

Create a `PageController`, add routes in `web.php`, and create Blade views in `resources/views/`.

### Step 12: Create Shared Layouts

Extract the common HTML structure (header, nav, footer, scripts) into `resources/views/layouts/`:

```blade
{{-- resources/views/layouts/public.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    {{-- Dark mode flash prevention script --}}
    @yield('title', 'Default Title')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @yield('content')
    {{-- Dark mode toggle JS --}}
</body>
</html>
```

Then each page extends it:
```blade
@extends('layouts.public', ['title' => 'Page Title'])
@section('content')
    {{-- Unique page content only --}}
@endsection
```

**📚 Docs:** [Laravel Blade — Layouts](https://laravel.com/docs/11.x/blade#layouts-using-template-inheritance)

---

## 📚 Documentation Links & Further Reading

### Tailwind CSS v4

| Topic | Link |
|---|---|
| **Getting Started** | [tailwindcss.com/docs/installation](https://tailwindcss.com/docs/installation) |
| **Theme Variables** | [tailwindcss.com/docs/theme](https://tailwindcss.com/docs/theme) |
| **Customizing Colors** | [tailwindcss.com/docs/customizing-colors](https://tailwindcss.com/docs/customizing-colors) |
| **Dark Mode** | [tailwindcss.com/docs/dark-mode](https://tailwindcss.com/docs/dark-mode) |
| **Functions & Directives** | [tailwindcss.com/docs/functions-and-directives](https://tailwindcss.com/docs/functions-and-directives) |
| **@layer** | [tailwindcss.com/docs/functions-and-directives#layer](https://tailwindcss.com/docs/functions-and-directives#layer) |
| **@theme** | [tailwindcss.com/docs/functions-and-directives#theme](https://tailwindcss.com/docs/functions-and-directives#theme) |
| **@custom-variant** | [tailwindcss.com/docs/functions-and-directives#custom-variant](https://tailwindcss.com/docs/functions-and-directives#custom-variant) |
| **Upgrading from v3** | [tailwindcss.com/docs/upgrade-guide](https://tailwindcss.com/docs/upgrade-guide) |

### Laravel

| Topic | Link |
|---|---|
| **Vite Integration** | [laravel.com/docs/vite](https://laravel.com/docs/11.x/vite) |
| **Blade Templates** | [laravel.com/docs/blade](https://laravel.com/docs/11.x/blade) |
| **Routing** | [laravel.com/docs/routing](https://laravel.com/docs/11.x/routing) |
| **Controllers** | [laravel.com/docs/controllers](https://laravel.com/docs/11.x/controllers) |

### CSS Architecture & Design Systems

| Topic | Link |
|---|---|
| **ITCSS (Inverted Triangle CSS)** | [Harry Roberts — Manage CSS Projects](https://www.creativebloq.com/web-design/manage-large-css-projects-itcss-101517528) |
| **CUBE CSS** | [piccalil.li/blog/cube-css](https://piccalil.li/blog/cube-css/) |
| **CSS Custom Properties (Variables)** | [MDN — Using CSS custom properties](https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_custom_properties) |
| **Design Tokens** | [Supernova — Design Tokens Guide](https://www.supernova.io/blog/what-are-design-tokens) |

### Accessibility

| Topic | Link |
|---|---|
| **ARIA Authoring Practices** | [w3.org/WAI/ARIA/apg](https://www.w3.org/WAI/ARIA/apg/) |
| **Focus Management** | [MDN — Focus management](https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/ARIA_Techniques/Managing_focus) |
| **prefers-reduced-motion** | [MDN — prefers-reduced-motion](https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion) |

### Font Self-Hosting

| Topic | Link |
|---|---|
| **📘 Self-Hosted Fonts Guide** | [`SELFHOST-FONTS.md`](./SELFHOST-FONTS.md) — full step-by-step guide |
| **Google Fonts Downloader** | [google-webfonts-helper](https://gwfh.mranftl.com/fonts) |
| **WOFF2 Spec** | [MDN — WOFF2](https://developer.mozilla.org/en-US/docs/Web/Guide/WOFF2) |
| **font-display** | [MDN — font-display](https://developer.mozilla.org/en-US/docs/Web/CSS/@font-face/font-display) |

---

## 📘 Guides

| Guide | Description |
|---|---|
| [`SELFHOST-FONTS.md`](./SELFHOST-FONTS.md) | Self-host Poppins fonts — download, @font-face, preload, verify |
| [`THEME-SYSTEM.md`](./THEME-SYSTEM.md) | 200+ theme system — OKLCH colors, PHP generators, custom variants |

### Tools Used

| Tool | Link |
|---|---|
| **Tailwind CSS v4** | [github.com/tailwindlabs/tailwindcss](https://github.com/tailwindlabs/tailwindcss) |
| **Vite** | [vitejs.dev](https://vitejs.dev) |
| **Laravel** | [laravel.com](https://laravel.com) |
| **Poppins Font** | [fonts.google.com/specimen/Poppins](https://fonts.google.com/specimen/Poppins) |

---

## 🎯 Key Takeaways

1. **CSS variables are the backbone** — They let dark mode, theming, and component consistency all work seamlessly
2. **Separation by layer, not by page** — Split CSS by what it does (tokens vs base vs components), not by which page it's for
3. **Tailwind v4 uses `@theme` not `tailwind.config.js`** — Design tokens go in CSS files now
4. **Dark mode is just CSS variable overrides** — The `.dark` class redefines the same variables with different values
5. **Components are CSS classes, not framework-specific** — `.btn`, `.card` work with any HTML framework
6. **Accessibility is built-in, not bolted on** — `aria-*` attributes, focus management, keyboard support should be part of the initial implementation, not an afterthought

---

<div align="center">

**Built with ❤️ for Shubham International Hospital**

</div>
