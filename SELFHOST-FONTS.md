# Self-Hosted Fonts — Setup Guide

This guide walks through migrating from Google Fonts CDN to **self-hosted fonts** in a Laravel + Vite + Tailwind CSS v4 project, including `@font-face` declarations, preload hints, and performance verification.

---

## Table of Contents

- [Folder Structure](#folder-structure)
- [Step 1: Download Font Files](#step-1-download-font-files)
- [Step 2: Create @font-face Declarations](#step-2-create-font-face-declarations)
- [Step 3: Import font.css in app.css](#step-3-import-fontcss-in-appcss)
- [Step 4: Remove Google Fonts CDN Links](#step-4-remove-google-fonts-cdn-links)
- [Step 5: Add Font Preload Hints](#step-5-add-font-preload-hints-optional-but-recommended)
- [Step 6: Set the Font in CSS Tokens](#step-6-set-the-font-in-css-tokens)
- [Step 7: Build & Verify](#step-7-build--verify)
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
│   │   ├── font.css                    ← @font-face declarations for Poppins  ← ★
│   │   ├── components.css
│   │   ├── print.css
│   │   ├── themes/
│   │   │   ├── index.css
│   │   │   ├── lis-{dark,sepia,hospital,midnight,tokyo}.css
│   │   │   ├── _all.css
│   │   │   ├── _pro.css
│   │   │   ├── _extra.css
│   │   │   ├── generate-pro.php
│   │   │   └── generate-extra.php
│   │   ├── tokens/
│   │   │   ├── index.css
│   │   │   ├── colors.css, typography.css
│   │   │   ├── spacing.css, shadows.css, border.css
│   │   └── utilities/depth.css
│   │
│   ├── fonts/                          ← ★ Place your .woff2 files here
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
│           ├── font-preload.blade.php   ← ★ Preload hints (step 5)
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

> **★** marks the files relevant to this font self-hosting guide.

---

## Step 1: Download Font Files

Get the `.woff2` font files from Google Fonts using their CSS API. For Poppins:

```bash
# 1. Fetch the CSS to discover the actual woff2 URLs (use Chrome UA for woff2 format)
curl -s -H 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36' \
  'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap'

# 2. The CSS will contain URLs like these (Latin subset):
#    400 → https://fonts.gstatic.com/s/poppins/v24/pxiEyp8kv8JHgFVrJJfecg.woff2
#    500 → https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLGT9Z1xlFQ.woff2
#    600 → https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLEj6Z1xlFQ.woff2
#    700 → https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLCz7Z1xlFQ.woff2
#    800 → https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLDD4Z1xlFQ.woff2

# 3. Download each weight (verified URLs as of Poppins v24)
curl -sL -o resources/fonts/Poppins-Regular.woff2 \
  'https://fonts.gstatic.com/s/poppins/v24/pxiEyp8kv8JHgFVrJJfecg.woff2'

curl -sL -o resources/fonts/Poppins-Medium.woff2 \
  'https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLGT9Z1xlFQ.woff2'

curl -sL -o resources/fonts/Poppins-SemiBold.woff2 \
  'https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLEj6Z1xlFQ.woff2'

curl -sL -o resources/fonts/Poppins-Bold.woff2 \
  'https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLCz7Z1xlFQ.woff2'

curl -sL -o resources/fonts/Poppins-ExtraBold.woff2 \
  'https://fonts.gstatic.com/s/poppins/v24/pxiByp8kv8JHgFVrLDD4Z1xlFQ.woff2'
```

> **Note:** The exact URL hash (`v24`, `pxiByp8...`) may change when Google updates the font. Always check the CSS API response for current URLs.

---

## Step 2: Create `@font-face` Declarations

**`resources/css/font.css`**

```css
/* ─── Self-hosted Poppins Fonts ─── */

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 400;             /* Regular */
    font-display: swap;
    src: url('../fonts/Poppins-Regular.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 500;             /* Medium */
    font-display: swap;
    src: url('../fonts/Poppins-Medium.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 600;             /* SemiBold */
    font-display: swap;
    src: url('../fonts/Poppins-SemiBold.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 700;             /* Bold */
    font-display: swap;
    src: url('../fonts/Poppins-Bold.woff2') format('woff2');
}

@font-face {
    font-family: 'Poppins';
    font-style: normal;
    font-weight: 800;             /* ExtraBold */
    font-display: swap;
    src: url('../fonts/Poppins-ExtraBold.woff2') format('woff2');
}
```

> **Key details:**
> - `font-display: swap` — prevents invisible text while font loads
> - `url('../fonts/...')` is relative to `resources/css/`, resolves to `resources/fonts/`
> - Paths are relative, so Vite resolves and content-hashes them during build

---

## Step 3: Import `font.css` in `app.css`

**`resources/css/app.css`**

Add the import right after `@import "tailwindcss"` and before other imports:

```css
@import "tailwindcss";
@import "./font.css";          /* ← Self-hosted fonts */
@import "./tokens/index.css";
@import "./themes/index.css";
@import "./components.css";
@import "./utilities/depth.css";
```

---

## Step 4: Remove Google Fonts CDN Links

Find and delete these lines from **all** Blade views:

```html
<!-- Remove BOTH of these: -->
<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@...&display=swap" rel="stylesheet">
```

You can do this with a script (example in Python):

```python
import os, glob

lines_to_remove = [
    '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>',
    '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">',
    '<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">',
]

views_dir = 'resources/views'
for filepath in glob.glob(f'{views_dir}/**/*.blade.php', recursive=True):
    with open(filepath, 'r') as f:
        content = f.read()
    original = content
    for line in lines_to_remove:
        content = content.replace(line + '\n', '')
        content = content.replace(line, '')
    if content != original:
        with open(filepath, 'w') as f:
            f.write(content)
        print(f'Removed from: {filepath}')
```

---

## Step 5: Add Font Preload Hints (Optional but Recommended)

Preloading critical fonts improves First Paint performance. Preload only the fonts used on initial render (typically Regular + Bold).

**`resources/views/partials/font-preload.blade.php`**

```blade
<!-- Preload critical self-hosted Poppins fonts for faster first paint -->
<link rel="preload" href="{{ Vite::asset('resources/fonts/Poppins-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ Vite::asset('resources/fonts/Poppins-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
```

> **Why only Regular + Bold?** Preloading all 5 fonts (~190KB) competes with CSS/JS for bandwidth. Regular (body text) and Bold (headings) cover the critical rendering path. Other weights load on-demand via `@font-face`.

Add the include to every Blade view's `<head>`, right before `</head>`:

```blade
    @include('partials.font-preload')
</head>
```

> **How `Vite::asset()` works:**
> - **Production:** Reads `public/build/manifest.json` → outputs the content-hashed URL (e.g., `assets/Poppins-Regular-Dk4qH7qe.woff2`)
> - **Development:** Returns the Vite dev server URL (e.g., `http://localhost:5173/resources/fonts/Poppins-Regular.woff2`)
> - The `crossorigin` attribute is required for font preloads due to browser CORS policy

---

## Step 6: Set the Font in CSS Tokens

If you use CSS custom properties for fonts, the `--font-sans` token should reference `'Poppins'`:

**`resources/css/tokens/typography.css`**

```css
@theme {
    --font-sans: 'Poppins', ui-sans-serif, system-ui, sans-serif;
    /* ... other tokens ... */
}
```

This works with self-hosted fonts because the browser has the font registered via `@font-face`.

---

## Step 7: Build & Verify

### Build the assets

```bash
npm run build
```

### Verify in build output

```bash
# All font files should appear with content-hashed names
ls -lh public/build/assets/
# Expected output:
#   Poppins-Bold-Bj8ZNyK_.woff2
#   Poppins-ExtraBold-Bd8-pIP1.woff2
#   Poppins-Medium-BflhwYfV.woff2
#   Poppins-Regular-Dk4qH7qe.woff2
#   Poppins-SemiBold-VKUPhadc.woff2
```

### Verify `@font-face` references in built CSS

```bash
grep -oE 'Poppins-[A-Za-z-]+-[A-Za-z0-9_-]{8}\.woff2' public/build/assets/app-*.css
# All 5 files should be referenced
```

### Verify in manifest

```bash
cat public/build/manifest.json | python3 -c "
import sys, json
m = json.load(sys.stdin)
fonts = [k for k in m if '.woff2' in k]
for f in fonts:
    print(f'  {f} → {m[f][\"file\"]}')
"
```

### Verify no Google Fonts remain

```bash
grep -r 'fonts.googleapis.com' resources/views/ || echo "✅ No Google Fonts references found"
```

---

## Troubleshooting

| Issue | Cause | Fix |
|-------|-------|-----|
| `Vite::asset()` throws `Class "Vite" not found` | Laravel 11+ dropped default facade aliases | Use `{{ Illuminate\\Support\\Facades\\Vite::asset(...) }}` or add the alias in `config/app.php` |
| Fonts don't load in dev | Vite dev server not running | Start with `npm run dev` |
| Fonts don't load in production | Build not refreshed | Run `npm run build` and clear cache |
| Wrong font weight rendering | Missing `@font-face` for that weight | Add the missing declaration in `font.css` |
| Large preload (all 5 fonts) | Preloading ~190KB upfront | Preload only Regular + Bold; others load on-demand |

---

## Cheatsheet

```bash
# ── Download Poppins (auto-detect URLs from Google Fonts CSS) ──────────
curl -s -H 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36' \
  'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap' \
  | grep -oP 'url\(\K[^)]+' \
  | grep '\.woff2' \
  | while read url; do
      # Extract just the filename from the URL
      filename=$(basename "$url")
      curl -sL -o "resources/fonts/$filename" "$url"
      echo "Downloaded: $filename"
    done

# ── Build ──────────────────────────────────────────
npm run build

# ── Verify fonts in build ──────────────────────────
ls -lh public/build/assets/Poppins-*.woff2

# ── Verify no CDN references ──────────────────────
grep -rn 'fonts.googleapis.com' resources/views/ | wc -l
# Should output: 0
```
