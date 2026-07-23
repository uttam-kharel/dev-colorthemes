# 🚀 Get Started — Tailwind CSS v4 Theming & Architecture Guide

> **Learn how to create your own project with custom light/dark themes, CSS layers, and a scalable CSS architecture.**
>
> This guide teaches you *why* things are done a certain way, so you can build fresh projects from scratch.

---

## 📖 Table of Contents

- [Why This Architecture?](#why-this-architecture)
  - [The Problem with One Big CSS File](#the-problem-with-one-big-css-file)
  - [The Solution: CSS Variables + Layers](#the-solution-css-variables--layers)
- [Part 1: Understanding CSS Variables](#part-1-understanding-css-variables)
  - [What is a CSS Custom Property?](#what-is-a-css-custom-property-variable)
  - [How They Work in Tailwind v4](#how-they-work-in-tailwind-v4)
  - [Why CSS Variables are a Superpower](#why-css-variables-are-a-superpower)
  - [The Dark Mode Test](#the-dark-mode-test)
- [Part 2: The 7-Layer CSS Architecture](#part-2-the-7-layer-css-architecture)
  - [Layer 1: Tailwind](#layer-1-tailwind-appcss)
  - [Layer 2: Fonts](#layer-2-fonts-fontcss)
  - [Layer 3: Theme](#layer-3-theme-theme)
  - [Layer 4: Base](#layer-4-base-base)
  - [Layer 5: Components](#layer-5-components-components)
  - [Layer 6: Utilities](#layer-6-utilities-utilities)
  - [Layer 7: Theme Overrides](#layer-7-theme-overrides-themes)
  - [The app.css Entry Point](#the-appcss-entry-point)
- [Part 3: Tailwind v4 Theme System (@theme)](#part-3-tailwind-v4-theme-system-theme)
  - [What is @theme?](#what-is-theme)
  - [Key Rules](#key-rules)
- [Part 4: Custom Light + Dark Themes](#part-4-custom-light--dark-themes)
  - [Step 1: Enable Class-Based Dark Mode](#step-1-enable-class-based-dark-mode-in-appcss)
  - [Step 2: Define Default Variables in @theme](#step-2-define-default-light-variables-in-theme)
  - [Step 3: Create the Dark Override File](#step-3-create-the-dark-override-file)
  - [Step 4: Add the Dark Mode Toggle](#step-4-add-the-dark-mode-toggle)
  - [Adding a Third Theme](#adding-a-third-theme-eg-sepia)
  - [When You NEED dark: Variants](#when-you-need-dark-variants)
- [Part 5: Custom Utility Classes (@utility)](#part-5-custom-utility-classes-utility)
  - [What is @utility?](#what-is-utility)
  - [Before vs After](#before-vs-after)
  - [When to Create a @utility](#when-to-create-a-utility)
  - [Rule: Structural Only](#rule-structural-only)
  - [Utilities in This Project](#utilities-in-this-project)
- [Part 6: Self-Hosting Fonts](#part-6-self-hosting-fonts)
  - [Why Self-Host?](#why-self-host)
  - [Step 1: Download Font Files](#step-1-download-font-files)
  - [Step 2: Create @font-face Declarations](#step-2-create-font-face-declarations)
  - [Step 3: Reference in Theme](#step-3-reference-in-theme)
  - [Step 4: Import in app.css](#step-4-import-in-appcss)
  - [Common Mistake](#-common-mistake)
  - [Vite Note](#vite-note)
- [Part 7: Step-by-Step - Start a Fresh Project](#part-7-step-by-step--start-a-fresh-project)
  - [Steps 1-12](#1-create-laravel-project)
- [Part 8: Best Practices & Common Pitfalls](#part-8-best-practices--common-pitfalls)
  - [Do](#-do)
  - [Dont](#-dont)
  - [The Golden Rule](#the-golden-rule-of-css-architecture)
- [Glossary](#glossary)

---

## 🧠 Why This Architecture?

### The Problem with "One Big CSS File"

```css
/* ❌ Bad — single 2000-line file */
.btn { background: teal; }
h1 { font-size: 2rem; }
.card { background: white; }
@media (prefers-color-scheme: dark) { .card { background: #141a1e; } }
.text-center { text-align: center; }
```

- Hard to find anything
- Everyone touches the same file → merge conflicts
- No separation of concerns
- Impossible to know what's safe to delete
- Dark mode requires overriding every hardcoded color individually

### The Solution: CSS Variables + Layers

```
CSS Variables = the VALUES (what color? what size?)
     ↓
CSS Layers = the STRUCTURE (what order? what specificity?)
     ↓
Theme Files = the VARIANTS (light mode, dark mode, sepia...)
```

This guide teaches you all three.

---

## 🎨 Part 1: Understanding CSS Variables

### What is a CSS Custom Property (Variable)?

```css
:root {
    --color-brand-500: #0e7c7b;  /* Teal */
    --spacing-card: 1.5rem;       /* 24px */
}
```

Think of it like a **named slot** that holds a value. You define it once, use it everywhere.

### How They Work in Tailwind v4

In Tailwind v4, you define colors inside `@theme { }`:

```css
/* resources/css/theme/colors.css */
@theme {
    --color-brand-500: #0e7c7b;
    --color-neutral-100: #f6faf9;
    --color-neutral-900: #0b2027;
    --color-surface: #ffffff;
}
```

Tailwind **automatically** generates utility classes from these:

| Variable | Utility Classes Generated |
|---|---|
| `--color-brand-500` | `bg-brand-500`, `text-brand-500`, `border-brand-500`, etc. |
| `--color-neutral-100` | `bg-neutral-100`, `text-neutral-100`, etc. |
| `--color-surface` | `bg-surface`, `text-surface`, `border-surface` |

**No `tailwind.config.js` needed!** Just CSS variables inside `@theme`.

### Why CSS Variables are a Superpower

```css
/* Define ONCE */
:root { --color-neutral-100: #f6faf9; }

/* Use ANYWHERE */
body { background-color: var(--color-neutral-100); }
/* OR via Tailwind: */ <div class="bg-neutral-100">
```

When you want dark mode:

```css
.dark { --color-neutral-100: #0b2027; }
```

**Boom.** Every `bg-neutral-100` in your entire project instantly becomes dark. You changed **one value** in **one file**.

### The "Dark Mode Test"

Ask yourself: *If I change `--color-neutral-100` to `#000`, does my UI still look good?*

If yes → you're using CSS variables correctly.
If no → you have hardcoded colors (`bg-white`, `text-black`) that need dark mode overrides.

**Rule of Thumb:**

| Color approach | Dark mode handling | Example |
|---|---|---|
| CSS variable (`--color-neutral-900`) | **Auto** — redefine variable in `.dark {}` | `text-neutral-900` |
| Hardcoded Tailwind (`bg-white`) | **Manual** — needs `dark:bg-surface` | `bg-white dark:bg-surface` |
| Raw hex (`#ffffff`) | **Manual** — needs override | ❌ Avoid |

---

## 🏗️ Part 2: The 7-Layer CSS Architecture

This project uses **ITCSS** (Inverted Triangle CSS): organize CSS from least-specific to most-specific.

```
LESS SPECIFICITY ─────────────────────────────────► MORE SPECIFICITY
┌─────────────────────────────────────────────────────────────┐
│  1. TAILWIND      @import 'tailwindcss'                     │
│  2. FONTS         @font-face declarations                    │
│  3. THEME         Design tokens (variables)                  │
│  4. BASE          HTML element defaults (h1, p, a)           │
│  5. COMPONENTS    Reusable patterns (.btn, .card)            │
│  6. UTILITIES     Helper classes (.scrollbar-thin)           │
│  7. THEMES        Dark/light/hospital overrides              │
└─────────────────────────────────────────────────────────────┘
```

### Layer 1: Tailwind (`app.css`)

```css
@import 'tailwindcss';
```

Must be first. This loads Tailwind's reset (preflight), default theme, and all built-in utilities.

### Layer 2: Fonts (`font.css`)

```css
@font-face {
    font-family: 'Poppins';
    src: url('../fonts/Poppins-Regular.woff2') format('woff2');
    font-weight: 400;
    font-display: swap;
}
```

Self-hosted fonts go here. Imported before theme so font names are available.

### Layer 3: Theme (`theme/`)

Design tokens — the "ingredients" of your design system.

| File | What it defines |
|---|---|
| `colors.css` | Brand palette, neutrals, semantic colors |
| `typography.css` | Font families, type scale, weights |
| `spacing.css` | Custom spacing values |
| `radius.css` | Border radius values |
| `shadows.css` | Box shadow values |
| `animations.css` | Keyframes and animation shorthands |

All use `@theme { }` blocks.

### Layer 4: Base (`base/`)

Default styles for bare HTML elements. Uses `@layer base`.

```css
@layer base {
    body {
        font-family: var(--font-sans);
        color: var(--color-neutral-900);
        background-color: var(--color-neutral-100);
        min-height: 100dvh;
        transition: color 0.3s ease, background-color 0.3s ease;
    }
    h1, h2, h3 {
        font-family: var(--font-display);
        color: var(--color-neutral-900);
    }
    a {
        color: var(--color-brand-500);
    }
}
```

**Why move body styles to CSS instead of HTML classes?**
- One declaration applies to ALL pages
- No risk of forgetting the class on a new page
- Clean HTML: `<body>` instead of `<body class="min-h-screen bg-neutral-100 text-neutral-900 antialiased transition-colors duration-300">`

### Layer 5: Components (`components/`)

Reusable, named patterns. Uses `@layer components`.

```css
@layer components {
    .btn { /* base button styles */ }
    .btn-primary { /* primary variant */ }
    .card { /* card base */ }
    .card-hover { /* hover effect */ }
}
```

Files: `button.css`, `card.css`, `form.css`, `modal.css`, `header.css`, `sidebar.css`, `table.css`

### Layer 6: Utilities (`utilities/`)

Custom utility classes. This includes:
- **Regular CSS classes** (`.scrollbar-thin`)
- **Tailwind v4 `@utility` directives** (see Part 5)

```css
/* Custom CSS class */
.scrollbar-thin { scrollbar-width: thin; }

/* Tailwind v4 @utility (recommended for new utilities) */
@utility badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
}
```

### Layer 7: Theme Overrides (`themes/`)

Variant-specific overrides. These go last so they win:

```css
/* light.css — refinements for light mode (default) */
:root { --shadow-card: 0 1px 3px rgb(0 0 0 / 0.06); }

/* dark.css — dark mode overrides */
.dark {
    --color-neutral-100: #0b2027;
    --color-neutral-900: #f8fafc;
    --color-surface: #141a1e;
}
```

### The `app.css` Entry Point

This is the **orchestrator** — it imports everything in order:

```css
/* 1. Tailwind */
@import 'tailwindcss';

/* 2. Dark mode strategy */
@custom-variant dark (&:where(.dark, .dark *));

/* 3. Source paths for class scanning */
@source '../views';
@source '../js';

/* 4. Fonts */
@import './font.css';

/* 5. Theme tokens */
@import './theme/index.css';

/* 6. Base layer */
@import './base/reset.css';
@import './base/globals.css';
@import './base/typography.css';

/* 7. Components */
@import './components/button.css';
@import './components/card.css';
/* ... more components */

/* 8. Utilities */
@import './utilities/scrollbar.css';
@import './utilities/shortcuts.css';

/* 9. Theme overrides */
@import './themes/light.css';
@import './themes/dark.css';
```

---

## 🎯 Part 3: Tailwind v4 Theme System (`@theme`)

### What is `@theme`?

In Tailwind v4, `@theme` is a CSS-at-rule that defines **design tokens** — the raw values that generate utility classes.

```css
@theme {
    --color-brand-500: #0e7c7b;
    --font-display: 'Poppins', sans-serif;
    --spacing-section: 5rem;
    --radius-xl: 1rem;
    --animate-fade-in: fade-in 0.3s ease-out;
}
```

Any `--*` variable inside `@theme` becomes a usable utility class:

| Variable → | Class Prefix | Example |
|---|---|---|
| `--color-*` | `bg-`, `text-`, `border-`, `ring-` | `bg-brand-500` |
| `--font-*` | `font-` | `font-display` |
| `--spacing-*` | `p-`, `m-`, `gap-`, `w-`, `h-` | `p-section` |
| `--radius-*` | `rounded-` | `rounded-xl` |
| `--animate-*` | `animate-` | `animate-fade-in` |
| `--shadow-*` | `shadow-` | `shadow-card` |
| `--tracking-*` | `tracking-` | `tracking-tight` |

### Key Rules

1. **Naming convention**: `--{type}-{name}-{shade}` → `bg-{type}-{name}-{shade}`
   - `--color-brand-500` → `bg-brand-500`, `text-brand-500`
   - `--color-neutral-100` → `bg-neutral-100`

2. **No config file needed**: In Tailwind v4, `tailwind.config.js` is gone. Everything is in CSS.

3. **Use a barrel file**: Group theme files with an `index.css`:

```css
/* theme/index.css */
@import './colors.css';
@import './typography.css';
@import './spacing.css';
@import './radius.css';
@import './shadows.css';
@import './animations.css';
```

Then import once: `@import './theme/index.css';`

---

## 🌓 Part 4: Custom Light + Dark Themes

### The Core Concept

A theme is just a set of CSS variable values. When you toggle a class on `<html>`, all variables swap.

```
Theme = CSS variable overrides
   ↓
Applied via a CSS class (e.g., .dark)
   ↓
Every utility using those variables automatically updates
```

### Step 1: Enable Class-Based Dark Mode in `app.css`

In Tailwind v4, you need to tell it you're using class-based dark mode (instead of `prefers-color-scheme`):

```css
/* Must be in app.css, right after @import 'tailwindcss' */
@custom-variant dark (&:where(.dark, .dark *));
```

Without this, `dark:` variants like `dark:bg-neutral-100` won't work.

### Step 2: Define Default (Light) Variables in `@theme`

```css
/* theme/colors.css */
@theme {
    --color-brand-200: #99f6e4;   /* Soft teal — used for ::selection highlight */
    --color-brand-500: #0e7c7b;  /* Teal - light mode */
    --color-brand-600: #0b6564;  /* Darker teal - hover */
    --color-neutral-100: #f6faf9; /* Light bg */
    --color-neutral-500: #4b6363; /* Body text */
    --color-neutral-900: #0b2027; /* Dark text */
    --color-surface: #ffffff;      /* Card bg */
}
```

### Step 3: Create the Dark Override File

```css
/* themes/dark.css */
.dark {
    --color-brand-200: #0d3635;   /* Dark teal for selection */
    --color-brand-500: #2dd4bf;   /* Brighter teal for dark bg */
    --color-neutral-100: #0b2027; /* Dark bg */
    --color-neutral-500: #94a3a3; /* Muted text */
    --color-neutral-900: #f8fafc; /* Light text */
    --color-surface: #141a1e;     /* Dark card bg */
}
```

**That's it.** Every `bg-neutral-100`, `text-neutral-900`, `bg-surface` now works in both modes.

### Step 4: Add the Dark Mode Toggle

**Flash prevention** (prevents white flash on page load):

```html
<head>
    <script>
        (function() {
            var stored = localStorage.getItem('dark-mode');
            if (stored === 'true' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
```

**Toggle button** (swap sun/moon icons):

```html
<button id="dark-toggle" aria-label="Toggle dark mode">
    <!-- Sun icon (shown in dark mode) -->
    <svg class="hidden dark:block h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
    </svg>
    <!-- Moon icon (shown in light mode) -->
    <svg class="block dark:hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
    </svg>
</button>
```

**Toggle script** (saves preference):

```javascript
document.getElementById('dark-toggle').addEventListener('click', function() {
    var isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dark-mode', isDark);
});
```

### Adding a Third Theme (e.g., Sepia)

Create `themes/sepia.css`:

```css
html.sepia {
    --color-neutral-100: #fbf7f0;
    --color-neutral-200: #e8dcc8;
    --color-neutral-500: #5b4636;
    --color-neutral-900: #2c1810;
    --color-surface: #fff8f0;
    --color-brand-500: #c17817;
}
```

Import it in `app.css`, then toggle:

```javascript
function setTheme(theme) {
    document.documentElement.className = theme;
    localStorage.setItem('theme', theme);
}
```

**Unlimited themes from one architecture.**

> ⚠️ When using multiple themes, each theme file redefines the SAME CSS variables
> with different values. The `.dark` or `html.sepia` selector determines which
> values are active. Everything referencing `var(--color-neutral-100)`
> automatically adapts.

### When You NEED `dark:` Variants

Only for **hardcoded colors** that aren't CSS variables:

```html
<!-- ❌ bg-white is hardcoded — needs dark: override -->
<div class="bg-white dark:bg-surface">

<!-- ✅ bg-surface uses CSS variable — auto-adapts -->
<div class="bg-surface">
```

---

## ⚡ Part 5: Custom Utility Classes (`@utility`)

### What is `@utility`?

Tailwind v4 lets you define your own utility classes with `@utility`:

```css
@utility badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
}
```

Then use it in HTML: `class="badge-pill"`

### Before vs After

**Before:** 7+ classes
```html
<span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/5 px-4 py-2 text-sm font-medium text-brand-500">
```

**After:** 1 utility class
```html
<span class="badge-pill border border-brand-500/30 bg-brand-500/5 text-brand-500 text-sm font-medium">
```

### When to Create a `@utility`

Create one when you see the **same 4+ classes** repeated in **3+ places**.

### Rule: Structural Only

`@utility` should define **structural** patterns (layout, sizing, spacing). Colors stay as separate Tailwind classes:

```css
/* ✅ GOOD — structural only */
@utility card-glass {
    border-radius: 1rem;
    border: 1px solid var(--color-neutral-200);
    background-color: var(--color-surface);
    padding: 2rem;
}

/* ❌ BAD — includes colors that should be overridable */
@utility card-glass {
    background-color: white;  /* Should be --color-surface */
    color: black;             /* Should be --color-neutral-900 */
}
```

This way you can still write:
```html
<div class="card-glass bg-white dark:bg-surface">
```

### Utilities in This Project

| Utility | Replaces | Used In |
|---|---|---|
| `badge-pill` | `inline-flex items-center gap-2 rounded-full px-4 py-2` | Section badges |
| `icon-box` | `flex h-14 w-14 items-center justify-center rounded-xl shadow-sm` | Card icons |
| `card-glass` | `rounded-2xl border border-neutral-200/80 bg-white p-8 shadow-sm dark:bg-surface` | Card grids |
| `page-header` | `relative overflow-hidden py-16 sm:py-24` | Page headers |
| `cta-section` | `py-16 sm:py-20` | CTA sections |
| `cta-banner` | `relative mx-auto max-w-2xl overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center shadow-xl sm:px-14 sm:py-20` | CTA banners |
| `dark-toggle` | `rounded-lg p-2 text-neutral-500 transition-colors hover:bg-neutral-200 ...` | Dark mode button |
| `footer-link` | `text-sm text-neutral-500 transition-colors hover:text-brand-500` | Footer nav links |
| `admin-card` | `rounded-2xl border border-neutral-200/80 bg-white p-6 shadow-sm dark:bg-surface` | Admin dashboard cards |
| `container-page` | `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8` | Content containers |
| `footer-heading` | `font-display text-sm font-semibold text-neutral-900` | Footer headings |
| `heading-md` | `font-display text-lg font-semibold text-neutral-900` | Admin titles |
| `brand-icon-sm` | `flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white font-bold text-sm shadow-sm` | Brand logos |

---

## 🔤 Part 6: Self-Hosting Fonts

### Why Self-Host?

- **Privacy** — no Google Fonts CDN request
- **Performance** — one fewer DNS lookup + HTTPS handshake
- **Control** — no risk of CDN going down
- **Offline** — works without internet

### Step 1: Download Font Files

Download `.woff2` files from [google-webfonts-helper](https://gwfh.mranftl.com/fonts) or Google Fonts.

Place them in `resources/fonts/`:
```
resources/
└── fonts/
    ├── Poppins-Regular.woff2
    ├── Poppins-Medium.woff2
    ├── Poppins-SemiBold.woff2
    └── Poppins-Bold.woff2
```

### Step 2: Create `@font-face` Declarations

```css
/* resources/css/font.css */
@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 400;
    font-display: swap;
    src: url('../fonts/Poppins-Regular.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 600;
    font-display: swap;
    src: url('../fonts/Poppins-SemiBold.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 700;
    font-display: swap;
    src: url('../fonts/Poppins-Bold.woff2') format('woff2');
}
```

### Step 3: Reference in Theme

```css
/* theme/typography.css */
@theme {
    --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --font-display: 'Poppins', ui-sans-serif, system-ui, sans-serif;
}
```

### Step 4: Import in `app.css`

```css
@import './font.css';  /* After Tailwind, before theme */
```

### 🚨 Common Mistake

Forgetting to import `font.css` in `app.css`. The font files and `@font-face` rules exist, but if they're never imported, the browser never loads them. Always check `app.css` has the import.

### Vite Note

When Vite builds, it resolves `url('../fonts/...')` paths, copies the woff2 files to the build output, and rewrites the URLs with content hashes. No extra Vite plugin needed.

---

## 🏁 Part 7: Step-by-Step — Start a Fresh Project

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+

### 1. Create Laravel Project

```bash
composer create-project laravel/laravel my-project
cd my-project
```

### 2. Install Dependencies

```bash
npm install
npm install -D tailwindcss @tailwindcss/vite
```

### 3. Configure Vite

```js
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

### 4. Create Directory Structure

```bash
mkdir -p resources/css/{theme,base,components,utilities,themes}
mkdir -p resources/fonts
mkdir -p resources/views/layouts
```

### 5. Set Up `app.css`

```css
@import 'tailwindcss';

@custom-variant dark (&:where(.dark, .dark *));

@source '../views';
@source '../js';

/* Fonts */
@import './font.css';

/* Theme tokens */
@import './theme/index.css';

/* Base */
@import './base/reset.css';
@import './base/globals.css';
@import './base/typography.css';

/* Components */
@import './components/button.css';
@import './components/card.css';
/* Add more as you build them */

/* Utilities */
@import './utilities/shortcuts.css';

/* Theme overrides */
@import './themes/light.css';
@import './themes/dark.css';
```

> ⚠️ Before running the build, create ALL the files referenced in `app.css` imports
> (`base/reset.css`, `components/card.css`, etc.) or comment out the imports
> you haven't created yet. Missing imports will cause Vite build errors.

### 6. Create Theme Tokens

```css
/* theme/colors.css */
@theme {
    --color-brand-50: #f0fdfa;
    --color-brand-200: #99f6e4;  /* Used for ::selection highlight in globals.css */
    --color-brand-500: #0e7c7b;
    --color-brand-600: #0b6564;
    --color-neutral-50: #f9fafb;
    --color-neutral-100: #f6faf9;
    --color-neutral-200: #e6edec;
    --color-neutral-400: #94a3a3;  /* Placeholder text */
    --color-neutral-500: #4b6363;
    --color-neutral-700: #384a49;  /* Dark toggle hover */
    --color-neutral-800: #1d3235;  /* Form field dark text */
    --color-neutral-900: #0b2027;
    --color-surface: #ffffff;
    --color-surface-secondary: #f6faf9;  /* Form field bg */
}
```

```css
/* theme/typography.css */
@theme {
    --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --font-display: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    --text-sm: 0.875rem;
    --text-base: 1rem;
    --text-lg: 1.125rem;
    --text-xl: 1.25rem;
    --text-2xl: 1.5rem;
    --text-4xl: 2.25rem;
}
```

```css
/* theme/index.css — barrel file */
@import './colors.css';
@import './typography.css';
```

### 7. Create Base Styles

```css
/* base/reset.css */
@layer base {
    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }
    html {
        -webkit-tap-highlight-color: transparent;
    }
    :focus-visible {
        outline: 2px solid var(--color-brand-500);
        outline-offset: 2px;
    }
    img, video, canvas, svg {
        max-width: 100%;
        height: auto;
    }
}
```

```css
/* base/globals.css */
@layer base {
    body {
        font-family: var(--font-sans);
        color: var(--color-neutral-900);
        background-color: var(--color-neutral-100);
        min-height: 100dvh;
        -webkit-font-smoothing: antialiased;
        transition: color 0.3s ease, background-color 0.3s ease;
    }
    ::selection {
        background-color: var(--color-brand-200);
        color: var(--color-brand-900);
    }
}
```

```css
/* base/typography.css */
@layer base {
    h1, h2, h3, h4, h5, h6 {
        font-family: var(--font-display);
        font-weight: 600;
        color: var(--color-neutral-900);
        line-height: 1.25;
    }
    a {
        color: var(--color-brand-500);
        transition: color 0.2s ease;
    }
    a:hover {
        color: var(--color-brand-600);
        text-decoration: underline;
    }
}
```

### 8. Create Dark Mode

```css
/* themes/dark.css */
.dark {
    --color-neutral-100: #0b2027;
    --color-neutral-200: #1c2b2b;
    --color-neutral-400: #5b7272;  /* Placeholder text */
    --color-neutral-500: #94a3a3;
    --color-neutral-700: #64748b;  /* Dark toggle hover */
    --color-neutral-800: #e2e8f0;  /* Form field text */
    --color-neutral-900: #f8fafc;
    --color-surface: #141a1e;
    --color-surface-secondary: #0f1a1e;  /* Form field bg */
    --color-brand-500: #2dd4bf;
}
```

### 9. Create Components

```css
/* components/button.css */
@layer components {
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.625rem 1.25rem;
        font-size: var(--text-sm);
        border-radius: 0.5rem;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-primary {
        background-color: var(--color-brand-500);
        color: #fff;
    }
    .btn-primary:hover {
        background-color: var(--color-brand-600);
    }
}
```

```css
/* components/card.css */
@layer components {
    .card {
        background-color: var(--color-surface);
        border-radius: 0.75rem;
        border: 1px solid var(--color-neutral-200);
        padding: 1.5rem;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    }
}
```

### 10. Create Utility Shortcuts

Custom `@utility` shortcuts bundle repeated class patterns into single classes, making your templates cleaner and more maintainable.

```css
/* resources/css/utilities/shortcuts.css */

/* --------------------------------------------------------------------
   Content container — standard page content width
   Before: mx-auto max-w-7xl px-4 sm:px-6 lg:px-8
   After:  container-page
   -------------------------------------------------------------------- */
@utility container-page {
    margin-left: auto;
    margin-right: auto;
    max-width: 80rem;
    padding-left: 1rem;
    padding-right: 1rem;
}

@media (min-width: 640px) {
    .container-page {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
}

@media (min-width: 1024px) {
    .container-page {
        padding-left: 2rem;
        padding-right: 2rem;
    }
}

/* --------------------------------------------------------------------
   Section badge pill — "New", "Featured", etc.
   Before: inline-flex items-center gap-2 rounded-full px-4 py-2
   After:  badge-pill
   -------------------------------------------------------------------- */
@utility badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 9999px;
    padding: 0.5rem 1rem;
}

/* --------------------------------------------------------------------
   Card content wrapper — standard card with glass effect
   Before: rounded-2xl border border-neutral-200/80 bg-white p-8 shadow-sm
   After:  card-glass
   -------------------------------------------------------------------- */
@utility card-glass {
    border-radius: 1rem;
    border: 1px solid var(--color-neutral-200);
    background-color: var(--color-surface);
    padding: 2rem;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
}

/* --------------------------------------------------------------------
   Footer link — repeated in footer nav columns
   Before: text-sm text-neutral-500 transition-colors hover:text-brand-500
   After:  footer-link
   -------------------------------------------------------------------- */
@utility footer-link {
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: var(--color-neutral-500);
    transition: color 0.2s ease;
}

.footer-link:hover {
    color: var(--color-brand-500);
}

/* --------------------------------------------------------------------
   Footer section heading
   Before: font-display text-sm font-semibold text-neutral-900
   After:  footer-heading
   -------------------------------------------------------------------- */
@utility footer-heading {
    font-family: var(--font-display);
    font-size: 0.875rem;
    line-height: 1.25rem;
    font-weight: 600;
    color: var(--color-neutral-900);
}

/* --------------------------------------------------------------------
   Form field — inputs, textareas, selects
   Before: form-input + mt-1.5 block w-full rounded-xl border
           border-neutral-200 bg-white px-4 py-3 text-sm
           placeholder-neutral-400 focus:border-brand-500 focus:ring-2
           focus:ring-brand-500/20
   After:  form-input form-field
   -------------------------------------------------------------------- */
@utility form-field {
    margin-top: 0.375rem;
    display: block;
    width: 100%;
    border-radius: 0.75rem;
    border: 1px solid var(--color-neutral-200);
    background-color: var(--color-surface);
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: var(--color-neutral-900);
    transition: color 0.2s ease, background-color 0.2s ease,
                border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-field::placeholder {
    color: var(--color-neutral-400);
}

.form-field:focus {
    border-color: var(--color-brand-500);
    outline: none;
    box-shadow: 0 0 0 3px rgb(14 124 123 / 0.2);
}

.dark .form-field {
    border-color: var(--color-neutral-200);
    background-color: var(--color-surface-secondary);
    color: var(--color-neutral-800);
}

.dark .form-field::placeholder {
    color: var(--color-neutral-500);
}

/* --------------------------------------------------------------------
   Dark mode toggle button
   Before: rounded-lg p-2 text-neutral-500 transition-colors
           hover:bg-neutral-200 hover:text-neutral-700
   After:  dark-toggle
   -------------------------------------------------------------------- */
@utility dark-toggle {
    border-radius: 0.5rem;
    padding: 0.5rem;
    color: var(--color-neutral-500);
    transition: color 0.2s ease, background-color 0.2s ease;
}

.dark-toggle:hover {
    background-color: var(--color-neutral-200);
    color: var(--color-neutral-700);
}

.dark .dark-toggle {
    color: var(--color-neutral-500);
}

.dark .dark-toggle:hover {
    background-color: var(--color-neutral-200);
    color: var(--color-neutral-700);
}
```

> 💡 **Rule:** `@utility` should define **structural** patterns (layout, sizing, spacing).
> Colors stay as separate Tailwind classes so they can be overridden per usage:
> `<div class="card-glass bg-white dark:bg-surface">` not `<div class="card-glass">`.
>
> Create a `@utility` when you see the **same 4+ classes** repeated in **3+ places**.

### 11. Create a Layout

```blade
<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <script>
        (function() {
            var stored = localStorage.getItem('dark-mode');
            if (stored === 'true' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'My App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Include a dark mode toggle button somewhere in your layout --}}
    <button id="dark-toggle" aria-label="Toggle dark mode">
        <svg class="hidden dark:block h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <svg class="block dark:hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
    </button>

    @yield('content')

    <script>
        document.getElementById('dark-toggle')?.addEventListener('click', function() {
            var isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('dark-mode', isDark);
        });
    </script>
</body>
</html>
```

### 12. Build & Verify

```bash
npx vite build
```

Check that fonts are copied to build output and CSS compiles without errors.

---

## 💡 Part 8: Best Practices & Common Pitfalls

### ✅ Do

- **Use CSS variables for ALL colors** — makes theming trivial
- **Keep one value per file** — `colors.css` only has colors, `typography.css` only has fonts
- **Put global body styles in `globals.css`** — not in HTML class attributes
- **Create `@utility` for patterns repeated 3+ times**
- **Use `@layer` to control specificity** — base < components < utilities
- **Import `font.css` in `app.css`** — the most common font bug is forgetting this
- **Add flash-prevention script** — prevents white flash when dark mode is active

### ❌ Don't

- **Don't hardcode colors** (`bg-white`, `text-black`) — use CSS variables
- **Don't repeat `dark:text-neutral-900`** — if the base uses a CSS variable, dark mode is automatic
- **Don't create a `@utility` for a one-off pattern** — wait until it's used 3+ times
- **Don't use `@apply` in Tailwind v4** — it re-introduces naming problems and is deprecated
- **Don't forget `@source` directives** — Tailwind won't scan your templates without them
- **Don't put page-specific styles in component files** — keep them in the page template or a dedicated file

### The Golden Rule of CSS Architecture

> **If you need to change the same value in 3+ places, it should be a CSS variable.**

---

## 📖 Glossary

| Term | Meaning |
|---|---|
| **CSS Variable** | A named value like `--color-brand-500: #0e7c7b` |
| **Design Token** | A single design decision (color, spacing, font size) stored as a variable |
| **`@theme`** | Tailwind v4 directive that generates utility classes from CSS variables |
| **`@layer`** | CSS at-rule that controls specificity order (base, components, utilities) |
| **`@utility`** | Tailwind v4 directive to create custom utility classes |
| **`@custom-variant`** | Tailwind v4 directive to define custom state variants (like `dark:`) |
| **ITCSS** | Inverted Triangle CSS — organize CSS from least to most specific |
| **Barrel File** | An index file that imports and re-exports multiple files |
| **Preflight** | Tailwind's built-in CSS reset (based on modern-normalize) |
| **`@source`** | Tailwind v4 directive telling it which files to scan for class usage |
| **`font-display: swap`** | Shows fallback font immediately, swaps to custom font when loaded |

---

## 📚 Further Reading

### Tailwind CSS v4

- [Installation Guide](https://tailwindcss.com/docs/installation)
- [Theme Variables](https://tailwindcss.com/docs/theme)
- [Dark Mode](https://tailwindcss.com/docs/dark-mode)
- [Functions & Directives](https://tailwindcss.com/docs/functions-and-directives)
- [`@utility` Directive](https://tailwindcss.com/docs/functions-and-directives#utility)
- [`@custom-variant`](https://tailwindcss.com/docs/functions-and-directives#custom-variant)

### CSS

- [CSS Custom Properties (MDN)](https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_custom_properties)
- [CSS Layers (MDN)](https://developer.mozilla.org/en-US/docs/Web/CSS/@layer)
- [ITCSS by Harry Roberts](https://www.creativebloq.com/web-design/manage-large-css-projects-itcss-101517528)
- [Design Tokens Guide](https://www.supernova.io/blog/what-are-design-tokens)

### Laravel

- [Vite Integration](https://laravel.com/docs/11.x/vite)
- [Blade Templates](https://laravel.com/docs/11.x/blade)

### Fonts

- [Google Webfonts Helper](https://gwfh.mranftl.com/fonts) — download self-hosted fonts
- [font-display (MDN)](https://developer.mozilla.org/en-US/docs/Web/CSS/@font-face/font-display)

---

<div align="center">

**Built with ❤️ for Shubham International Hospital**

*Now go build something amazing.*

</div>
