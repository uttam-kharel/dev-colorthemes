# Theme System — Setup Guide

This guide documents the **200+ theme system** built with OKLCH colors, Tailwind CSS v4 custom variants, and PHP generators. Every theme includes automatic dark mode support.

---

## Table of Contents

- [Folder Structure](#folder-structure)
- [Architecture Overview](#architecture-overview)
- [Step 1: Understand the OKLCH Color Space](#step-1-understand-the-oklch-color-space)
- [Step 2: Apply Themes via CSS Classes](#step-2-apply-themes-via-css-classes)
- [Step 3: Register Themes as Tailwind Custom Variants](#step-3-register-themes-as-tailwind-custom-variants)
- [Step 4: Theme System Breakdown](#step-4-theme-system-breakdown)
- [Step 5: Create a New Theme](#step-5-create-a-new-theme)
- [Step 6: Dark Mode Strategy](#step-6-dark-mode-strategy)
- [Step 7: Theme Picker UI](#step-7-theme-picker-ui)
- [Troubleshooting](#troubleshooting)
- [Cheatsheet](#cheatsheet)

---

## Folder Structure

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
│   │   ├── font.css                    ← @font-face declarations
│   │   ├── components.css
│   │   ├── print.css
│   │   ├── themes/                     ← ★ All theme files live here
│   │   │   ├── index.css               ← Imports ALL theme files
│   │   │   ├── lis-dark.css            ← Dark mode theme
│   │   │   ├── lis-sepia.css           ← Sepia warmth theme
│   │   │   ├── lis-hospital.css        ← Clean clinical theme
│   │   │   ├── lis-midnight.css        ← Deep blue-midnight theme
│   │   │   ├── lis-tokyo.css           ← Tokyo Night theme
│   │   │   ├── _all.css                ← 100 spectrum themes (generated)
│   │   │   ├── _pro.css                ← 71 professional themes (generated)
│   │   │   ├── _extra.css              ← 100+ extra themes (generated)
│   │   │   ├── generate-pro.php        ← Pro theme generator
│   │   │   └── generate-extra.php      ← Extra theme generator
│   │   ├── tokens/
│   │   │   ├── index.css               ← Imports all token files
│   │   │   ├── colors.css, typography.css
│   │   │   ├── spacing.css, shadows.css, border.css
│   │   └── utilities/depth.css
│   │
│   ├── fonts/
│   │   └── Poppins-*.woff2            ← Self-hosted fonts
│   │
│   ├── js/app.js
│   │
│   └── views/
│       ├── builder.blade.php           ← ★ Visual Theme Builder (step 5)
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
│           ├── font-preload.blade.php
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
│   └── README.md
```

> **★** marks the files most relevant to this theme system guide.

---

## Architecture Overview

```
                    ┌──────────────────────┐
                    │     app.css          │
                    │  (entry point)       │
                    └──────┬───────────────┘
                           │ @import
              ┌────────────┼────────────────┐
              ▼            ▼                ▼
      ┌────────────┐ ┌──────────┐  ┌──────────────┐
      │ tokens/    │ │ font.css │  │ themes/      │
      │ index.css  │ │          │  │ index.css    │
      └────────────┘ └──────────┘  └──────┬───────┘
                                          │ @import
                    ┌─────────────────────┼─────────────────────┐
                    ▼                     ▼                     ▼
            ┌──────────────┐     ┌──────────────┐     ┌──────────────┐
            │  lis-*.css   │     │   _all.css   │     │  _pro.css    │
            │ (5 hand-     │     │ (100 spectrum│     │ (71 curated  │
            │  crafted)    │     │  themes)     │     │  themes)     │
            └──────────────┘     └──────────────┘     └──────────────┘
                                                       ┌──────────────┐
                                                       │  _extra.css  │
                                                       │ (100+ extra) │
                                                       └──────────────┘
```

---

## Step 1: Understand the OKLCH Color Space

All themes use **OKLCH** — a perceptually uniform color space that produces smooth, mathematically consistent gradients.

```
oklch(L C H)
  │  │ │
  │  │ └── Hue angle (0°–360°)
  │  │     e.g., 215 = blue, 350 = pink, 48 = gold
  │  │
  │  └── Chroma (0–0.37+)
  │      Higher = more saturated, lower = more muted
  │
  └── Lightness (0%–100%)
      0 = pure black, 100 = pure white
```

### Theme CSS variable structure

Every theme defines the same 18 CSS custom properties for light mode and overrides them for dark mode:

```css
/* Light mode — applied on the class alone */
.theme-name {
    --color-primary:           oklch(50% 0.16 215);   /* Main brand */
    --color-primary-content:   oklch(98% 0.005 215);  /* Text on primary */
    --color-secondary:         oklch(42% 0.102 195);  /* Secondary brand */
    --color-secondary-content: oklch(98% 0.005 195);  /* Text on secondary */
    --color-accent:            oklch(55% 0.12 230);   /* Accent/highlight */
    --color-accent-content:    oklch(15% 0.01 230);   /* Text on accent */
    --color-neutral:           oklch(42% 0.02 225);   /* Neutral/muted */
    --color-neutral-content:   oklch(98% 0.005 225);  /* Text on neutral */
    --color-base-100:          oklch(99% 0.004 200);  /* Surface (lightest) */
    --color-base-200:          oklch(96% 0.006 200);  /* Surface */
    --color-base-300:          oklch(93% 0.008 200);  /* Surface (darkest) */
    --color-base-content:      oklch(20% 0.02 200);   /* Body text */
    --color-info:              oklch(60% 0.18 195);   /* Info alerts */
    --color-info-content:      oklch(98% 0.005 195);  /* Text on info */
    --color-success:           oklch(58% 0.14 150);   /* Success alerts */
    --color-success-content:   oklch(98% 0.005 150);  /* Text on success */
    --color-warning:           oklch(70% 0.16 75);    /* Warning alerts */
    --color-warning-content:   oklch(18% 0.02 75);    /* Text on warning */
    --color-error:             oklch(56% 0.20 20);    /* Error alerts */
    --color-error-content:     oklch(98% 0.005 20);   /* Text on error */
}

/* Dark mode — applied when both .theme-name and .dark are present */
.theme-name.dark {
    /* Same variables, adjusted for dark backgrounds */
    --color-primary:           oklch(70% 0.152 215);  /* Brighter in dark */
    --color-base-100:          oklch(14% 0.02 200);   /* Dark surface */
    --color-base-content:      oklch(90% 0.01 200);   /* Light text */
    /* ... etc (all 18 variables) */
}
```

---

## Step 2: Apply Themes via CSS Classes

Themes are applied by adding a CSS class to `<html>`:

```html
<!-- Light theme -->
<html class="corporate-blue">

<!-- Dark variant of a theme -->
<html class="corporate-blue dark">
```

### Via JavaScript

```js
// Set theme on <html>
document.documentElement.className = 'sunset-warm';

// Toggle dark mode for the current theme
document.documentElement.classList.toggle('dark');

// Roll a random theme
const themes = ['corporate-blue', 'forest-pine', 'sunset-warm', 'tech-indigo', 'premium-gold'];
const random = themes[Math.floor(Math.random() * themes.length)];
document.documentElement.className = random;
```

### Persist preference

```js
// Save
localStorage.setItem('theme-class', document.documentElement.className);

// Restore on next visit
(function() {
    var s = localStorage.getItem('theme-class');
    if (s && s !== 'light') {
        s.split(' ').forEach(function(c) {
            document.documentElement.classList.add(c);
        });
    } else if (window.matchMedia('(prefers-color-scheme:dark)').matches) {
        document.documentElement.classList.add('dark');
    }
})();
```

---

## Step 3: Register Themes as Tailwind Custom Variants

In **`resources/css/app.css`**, each theme class is registered as a Tailwind CSS v4 **custom variant** so you can style elements conditionally:

```css
/* ─── Hand-crafted themes ─── */
@custom-variant dark (&:where(.dark, .dark *));
@custom-variant sepia (&:where(.sepia, .sepia *));
@custom-variant hospital (&:where(.hospital, .hospital *));
@custom-variant midnight (&:where(.midnight, .midnight *));
@custom-variant tokyo (&:where(.tokyo, .tokyo *));

/* ─── Color spectrum (100 generated) ─── */
@custom-variant rosy (&:where(.rosy, .rosy *));
@custom-variant red (&:where(.red, .red *));
@custom-variant orange (&:where(.orange, .orange *));
/* ... all 100+ spectrum themes ... */

/* ─── Professional themes (71 curated) ─── */
@custom-variant corporate-blue (&:where(.corporate-blue, .corporate-blue *));
@custom-variant trust-navy (&:where(.trust-navy, .trust-navy *));
/* ... all 71 professional themes ... */

/* ─── Extra themes (100+ variations) ─── */
@custom-variant pastel-blush (&:where(.pastel-blush, .pastel-blush *));
@custom-variant candy-bright (&:where(.candy-bright, .candy-bright *));
/* ... all 100+ extra themes ... */
```

These make features like "hide this element only in hospital theme" possible:

```css
/* Only hide when hospital theme is active */
.hospital .hospital-only-hide { display: none; }

/* Or use the variant: */
@variant hospital {
    .theme-specific-element { display: none; }
}
```

---

## Step 4: Theme System Breakdown

### Layer 1 — Hand-crafted themes (5 files)

Individual CSS files with manually tuned values:

| File | Theme | Vibe |
|------|-------|------|
| `lis-dark.css` | Dark | Universal dark mode |
| `lis-sepia.css` | Sepia | Warm paper-like tones |
| `lis-hospital.css` | Hospital | Clean clinical whites |
| `lis-midnight.css` | Midnight | Deep blue darkness |
| `lis-tokyo.css` | Tokyo | Tokyo Night inspired |

### Layer 2 — Spectrum themes (100 in `_all.css`)

**Auto-generated** by stepping the hue angle (H) from 0° to 350° in 10° increments. For each hue:
- Primary uses that hue at full saturation
- Secondary is shifted +60° in hue
- Accent is shifted +30° in hue
- Neutral is desaturated

```php
// Concept (simplified from the generator):
$hues = range(0, 350, 10);
foreach ($hues as $h) {
    $theme = nameFromHue($h);
    // light mode
    echo ".$theme {\n";
    echo "  --color-primary: oklch(55% 0.18 {$h});\n";
    echo "  --color-secondary: oklch(50% 0.15 " . ($h + 60) . ");\n";
    echo "  --color-accent: oklch(60% 0.14 " . ($h + 30) . ");\n";
    // ... rest of properties ...
    echo "}\n";
    // dark mode (same structure, adjusted lightness)
}
```

### Layer 3 — Professional themes (71 in `_pro.css`)

**Curated from design research** (ColorHunt, Visme, Figma palettes). Each palette manually designed for a specific industry:

```
├── Corporate & Finance   │ corporate-blue, trust-navy, executive-slate, banking-gold
├── Healthcare            │ healthcare-blue, wellness-green, calm-mint, clinical-white
├── Technology            │ tech-indigo, startup-violet, cyber-blue, ai-magenta, saas-blue
├── Retail & E-commerce   │ retail-orange, shop-red, luxury-gold, fashion-pink
├── Creative & Media      │ creative-purple, studio-amber, editorial-red, design-magenta
├── Nature & Environment  │ forest-pine, ocean-deep, desert-sand, mountain-slate
├── Hospitality           │ restaurant-red, cafe-brown, wine-burgundy
├── Education             │ academic-blue, learning-green, e-learning, study-blue
├── Real Estate           │ estate-navy, property-gold, home-warmth
├── Travel & Leisure      │ resort-teal, adventure-amber, tropical-coral, sunset-warm
└── Beauty & Wellness     │ beauty-pink, cosmetic-peach, velvet-rose, zen-calm
```

Generated by `generate-pro.php` which takes a data array:

```php
$palettes = [
    ['corporate-blue',  215, 0.16, 50,   195, 0.102, 42,   0.02, 'professional'],
    ['trust-navy',      225, 0.14, 42,   205, 0.085, 35,   0.02, 'professional'],
    ['executive-slate', 230, 0.1,  45,   210, 0.068, 37,   0.02, 'professional'],
    // ... 68 more entries ...
];
```

### Layer 4 — Extra themes (100+ in `_extra.css`)

**Programmatically generated variations** using different color strategies:

| Category | Count | Strategy |
|----------|-------|----------|
| Hue Families | 36 | One base hue, split-complementary accents |
| Chroma Variations | 15 | Same hue, different saturation levels |
| Seasonal | 8 | Spring/Summer/Autumn/Winter palettes |
| Mood-based | 10 | Calm, Energetic, Romantic, Mysterious |
| Nature-inspired | 12 | Ocean, Forest, Desert, Alpine |
| Design Trends | 10 | Glassmorphism, Neo-brutalism, Retro |
| Cultural | 6 | Japanese, Scandinavian, Moroccan |

Generated by `generate-extra.php` which uses a more complex `generateThemeCSS()` function:

```php
function generateThemeCSS($name, $h1, $c1, $l1, $h2, $c2, $l2, $h3, $c3, $l3, $bl, $bdl, $h5) {
    // Computes all 18 CSS variables from these parameters:
    // $h1, $c1, $l1  → Primary hue, chroma, lightness
    // $h2, $c2, $l2  → Secondary hue, chroma, lightness
    // $h3, $c3, $l3  → Accent hue, chroma, lightness
    // $bl             → Base surface darkness (0.0–1.0, higher = darker)
    // $bdl           → Base content lightness (0.0–1.0)
    // $h5             → Neutral/background hue offset
    // Lightness is adjusted for dark mode automatically
}
```

---

## Step 5: Create a New Theme

### A) Using the Theme Builder (Visual Tool)

1. Visit `/builder` in the browser
2. Adjust OKLCH sliders for primary, secondary, and accent colors
3. Preview live on real components
4. Click "Export CSS" to download the generated theme

### B) Manual creation

Create a new CSS file in `resources/css/themes/`:

```css
/* resources/css/themes/my-brand.css */
@layer base {
    .my-brand {
        --color-primary: oklch(48% 0.22 260);
        --color-primary-content: oklch(98% 0.005 260);
        --color-secondary: oklch(38% 0.12 240);
        --color-secondary-content: oklch(98% 0.005 240);
        --color-accent: oklch(52% 0.15 280);
        --color-accent-content: oklch(15% 0.01 280);
        --color-neutral: oklch(42% 0.02 240);
        --color-neutral-content: oklch(98% 0.005 240);
        --color-base-100: oklch(99% 0.004 220);
        --color-base-200: oklch(96% 0.006 220);
        --color-base-300: oklch(93% 0.008 220);
        --color-base-content: oklch(20% 0.02 220);
        --color-info: oklch(60% 0.18 220);
        --color-info-content: oklch(98% 0.005 220);
        --color-success: oklch(58% 0.14 150);
        --color-success-content: oklch(98% 0.005 150);
        --color-warning: oklch(70% 0.16 75);
        --color-warning-content: oklch(18% 0.02 75);
        --color-error: oklch(56% 0.20 20);
        --color-error-content: oklch(98% 0.005 20);
    }

    .my-brand.dark {
        --color-primary: oklch(68% 0.209 260);
        --color-primary-content: oklch(16% 0.02 260);
        --color-base-100: oklch(12% 0.02 220);
        --color-base-200: oklch(17% 0.025 220);
        --color-base-300: oklch(22% 0.03 220);
        --color-base-content: oklch(90% 0.01 220);
        /* ... repeat for all variables with dark-adjusted values ... */
    }
}
```

Import it and register the variant:

```css
/* In themes/index.css */
@import './my-brand.css';

/* In app.css */
@custom-variant my-brand (&:where(.my-brand, .my-brand *));
```

---

## Step 6: Dark Mode Strategy

Dark mode is handled through the `.dark` class on `<html>`:

```css
/* Each theme defines both light and dark states */
.corporate-blue { /* light mode values */ }
.corporate-blue.dark { /* dark mode values */ }
```

The strategy for dark mode values:
- **Primary/Secondary/Accent**: Lightness increased by ~20% to pop against dark backgrounds
- **Base surface**: Lightness reversed — `base-100` becomes the darkest shade (not lightest)
- **Content/text**: Lightness increased from ~20% to ~90%
- **Chroma**: Slightly reduced for backgrounds, maintained for accented elements

---

## Step 7: Theme Picker UI

Example theme picker from the playground:

```html
<select onchange="setTheme(this.value)" class="...">
    <option value="">Default (Light)</option>
    <option value="dark">Dark</option>
    <option value="sepia">Sepia</option>
    <option value="hospital">Hospital</option>
    <option value="midnight">Midnight</option>
    <option value="tokyo">Tokyo Night</option>
    <option value="corporate-blue">Corporate Blue</option>
    <option value="forest-pine">Forest Pine</option>
    <option value="sunset-warm">Sunset Warm</option>
    <!-- ... 200+ options ... -->
</select>
```

With random theme button:

```js
document.getElementById('theme-random-btn').addEventListener('click', function() {
    var themes = ['', 'dark', 'sepia', 'hospital', 'midnight', 'tokyo',
                   'corporate-blue', 'healthcare-blue', 'forest-pine',
                   'ocean-deep', 'sunset-warm', 'creative-purple',
                   'tech-indigo', 'premium-gold', 'retro-vintage',
                   'glass-morph', 'neon-glow', 'gradient-sunset'];
    var t = themes[Math.floor(Math.random() * themes.length)];
    setTheme(t);
});
```

---

## Troubleshooting

| Issue | Cause | Fix |
|-------|-------|-----|
| Theme not applying | Custom variant missing in `app.css` | Add `@custom-variant theme-name (&:where(.theme-name, .theme-name *));` |
| Dark mode not working | `.dark` class not chained correctly | Use `.theme-name.dark { ... }` not `.dark.theme-name { ... }` |
| Colors look wrong | OKLCH values outside perceptible range | Keep Lightness between 10%–99%, Chroma between 0.02–0.25 |
| Theme not imported | Missing `@import` in `themes/index.css` | Add `@import './my-theme.css';` |
| Minor color shift | Base-100/200/300 hue inconsistent | Keep base hue consistent across all 3 levels |
| High contrast issues | Content lightness too close to surface | Ensure content is ≥60% or ≤30% lightness |

---

## Cheatsheet

```bash
# ── Re-generate professional themes ──
php resources/css/themes/generate-pro.php

# ── Re-generate extra themes ──
php resources/css/themes/generate-extra.php

# ── If you create a new theme CSS file, import it ──
echo '@import "./my-theme.css";' >> resources/css/themes/index.css
php resources/css/themes/generate-extra.php

# ── Build assets ──
npm run build

# ── Quick count of available themes ──
grep -cE '^    \.[a-z][a-z-]*\s*\{' resources/css/themes/_all.css
grep -cE '^    \.[a-z][a-z-]*\s*\{' resources/css/themes/_pro.css
grep -cE '^    \.[a-z][a-z-]*\s*\{' resources/css/themes/_extra.css
# Total: ~200+ themes (each with light + dark = ~400 color schemes)

# ── Verify all themes are registered as custom variants ──
grep -c '@custom-variant' resources/css/app.css
# Expected: ~200+ variants

# ── Find which theme file contains a specific theme ──
grep -l '\.my-brand\s*{' resources/css/themes/*.css
```
