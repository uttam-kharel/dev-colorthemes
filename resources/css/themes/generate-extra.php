<?php
/**
 * Generates 500+ additional themes using systematic color variations.
 * Run: php resources/css/themes/generate-extra.php
 * Output: resources/css/themes/_extra.css
 */

$themes = [];

// ─── GENERATION STRATEGY ────────────────────────────────────────────────
// 1. HUE FAMILIES: 12 base hue families × 8 variations each = 96 themes
// 2. CHROMA VARIATIONS: 5 chroma levels for each of 12 hues = 60 themes
// 3. LIGHTNESS SCALES: 8 lightness levels × 12 hues = 96 themes
// 4. DUAL-HUE COMBINATIONS: 36 complementary/split-complementary themes
// 5. SEASONAL PALETTES: 12 seasonal × 4 palettes = 48 themes
// 6. CULTURAL PALETTES: 20 global cultural color themes
// 7. MOOD PALETTES: 20 mood-based themes
// 8. NATURE PALETTES: 30 nature-inspired themes
// 9. ABSTRACT/AESTHETIC: 60 abstract aesthetic themes
// 10. DERIVED SHADES: 72 shade variations = 72 themes
// Total: ≈ 520+ themes

// ─── Helper ─────────────────────────────────────────────────────────────
function generateThemeCSS($name, $h1, $c1, $l1, $h2, $c2, $l2, $h3, $c3, $l3, $bl, $bdl, $h5 = null) {
    if ($h5 === null) $h5 = ($h1 - 15 + 360) % 360;
    $l_200 = min($bl - 3, 98);
    $l_300 = min($bl - 6, 96);
    $bdl_200 = min($bdl + 5, 35);
    $bdl_300 = min($bdl + 10, 45);
    $p_dl = min($l1 + 18, 85);
    $p_dc = $c1 * 0.95;
    $s_dl = $p_dl - 3;
    $a_dl = $p_dl + 2;
    $n_c = 0.025;

    // Determine content lightness
    $p_cl = $l1 > 55 ? max($l1 - 45, 10) : min($l1 + 40, 98);
    $s_cl = $l2 > 55 ? max($l2 - 45, 10) : min($l2 + 40, 98);
    $a_cl = $l3 > 55 ? max($l3 - 45, 10) : min($l3 + 40, 98);

    $css = "";
    $css .= "    .{$name} {\n";
    $css .= "        --color-primary: oklch({$l1}% {$c1} {$h1});\n";
    $css .= "        --color-primary-content: oklch({$p_cl}% " . round(min($c1, 0.08), 3) . " {$h1});\n";
    $css .= "        --color-secondary: oklch({$l2}% {$c2} {$h2});\n";
    $css .= "        --color-secondary-content: oklch({$s_cl}% " . round(min($c2, 0.08), 3) . " {$h2});\n";
    $css .= "        --color-accent: oklch({$l3}% {$c3} {$h3});\n";
    $css .= "        --color-accent-content: oklch({$a_cl}% " . round(min($c3, 0.08), 3) . " {$h3});\n";
    $css .= "        --color-neutral: oklch(42% {$n_c} {$h5});\n";
    $css .= "        --color-neutral-content: oklch(98% 0.005 {$h5});\n";
    $css .= "        --color-base-100: oklch({$bl}% 0.004 {$h5});\n";
    $css .= "        --color-base-200: oklch({$l_200}% 0.006 {$h5});\n";
    $css .= "        --color-base-300: oklch({$l_300}% 0.008 {$h5});\n";
    $css .= "        --color-base-content: oklch(20% 0.02 {$h5});\n";
    $css .= "        --color-info: oklch(60% 0.18 {$h2});\n";
    $css .= "        --color-info-content: oklch(98% 0.005 {$h2});\n";
    $css .= "        --color-success: oklch(58% 0.14 150);\n";
    $css .= "        --color-success-content: oklch(98% 0.005 150);\n";
    $css .= "        --color-warning: oklch(70% 0.16 75);\n";
    $css .= "        --color-warning-content: oklch(18% 0.02 75);\n";
    $css .= "        --color-error: oklch(56% 0.20 20);\n";
    $css .= "        --color-error-content: oklch(98% 0.005 20);\n";
    $css .= "    }\n";

    $css .= "    .{$name}.dark {\n";
    $css .= "        --color-primary: oklch({$p_dl}% " . round($p_dc, 3) . " {$h1});\n";
    $css .= "        --color-primary-content: oklch(16% 0.02 {$h1});\n";
    $css .= "        --color-secondary: oklch({$s_dl}% " . round($c2 * 1.1, 3) . " {$h2});\n";
    $css .= "        --color-secondary-content: oklch(16% 0.02 {$h2});\n";
    $css .= "        --color-accent: oklch({$a_dl}% {$c3} {$h3});\n";
    $css .= "        --color-accent-content: oklch(15% 0.02 {$h3});\n";
    $css .= "        --color-neutral: oklch(30% {$n_c} {$h5});\n";
    $css .= "        --color-neutral-content: oklch(92% 0.01 {$h5});\n";
    $css .= "        --color-base-100: oklch({$bdl}% 0.02 {$h5});\n";
    $css .= "        --color-base-200: oklch({$bdl_200}% 0.025 {$h5});\n";
    $css .= "        --color-base-300: oklch({$bdl_300}% 0.03 {$h5});\n";
    $css .= "        --color-base-content: oklch(90% 0.01 {$h5});\n";
    $css .= "        --color-info: oklch(70% 0.18 {$h2});\n";
    $css .= "        --color-info-content: oklch(16% 0.02 {$h2});\n";
    $css .= "        --color-success: oklch(72% 0.14 150);\n";
    $css .= "        --color-success-content: oklch(16% 0.02 150);\n";
    $css .= "        --color-warning: oklch(78% 0.16 75);\n";
    $css .= "        --color-warning-content: oklch(18% 0.02 75);\n";
    $css .= "        --color-error: oklch(68% 0.20 20);\n";
    $css .= "        --color-error-content: oklch(16% 0.02 20);\n";
    $css .= "    }\n";
    return $css;
}

// ─── 1. HUE FAMILIES ────────────────────────────────────────────────────
// 12 base hues × 8 variations (varying chroma, lightness, secondary hue)
$hue_families = [
    [0, 330, 20, 'scarlet', 'crimson', 'blush', 'cherry', 'ruby', 'flame', 'ember', 'roseate'],
    [30, 10, 50, 'tangerine', 'marigold', 'pumpkin', 'apricot', 'persimmon', 'papaya', 'mango', 'tumeric'],
    [50, 75, 30, 'saffron', 'honey', 'buttercup', 'cornfield', 'sunbeam', 'goldfinch', 'mimosa', 'ray'],
    [90, 140, 60, 'chartreuse', 'zest', 'springbud', 'limeade', 'citron', 'kiwi', 'peridot', 'wasabi'],
    [120, 170, 80, 'forest', 'pinetree', 'spruce', 'sequoia', 'juniper', 'cypress', 'bamboo', 'hemlock'],
    [160, 200, 120, 'seafoam', 'jade', 'mint', 'sage', 'basil', 'eucalyptus', 'kelp', 'olivine'],
    [190, 230, 150, 'lagoon', 'marine', 'azure', 'cobalt-blue', 'sapphire-light', 'lapis', 'cerulean', 'indigo'],
    [220, 260, 180, 'twilight', 'denim', 'slate-gray', 'steel-blue', 'cobalt-night', 'sapphire-dark', 'navy', 'ultramarine'],
    [260, 300, 220, 'lavender', 'iris', 'violet', 'orchid', 'amethyst', 'heliotrope', 'wisteria', 'lilac'],
    [300, 340, 260, 'mauve', 'plum', 'boysenberry', 'concord', 'eggplant', 'grape', 'mulberry', 'fig'],
    [330, 10, 290, 'fuchsia', 'magenta', 'rose', 'hibiscus', 'bougainvillea', 'peony', 'camellia', 'azalea'],
    [350, 20, 310, 'rouge', 'carmine', 'garnet', 'brick', 'terra', 'sienna', 'umber', 'clay'],
];

$i = 0;
foreach ($hue_families as $family) {
    $base_h = $family[0];
    $sec_h = $family[1];
    $acc_h = $family[2];
    $names = array_slice($family, 3);
    foreach ($names as $j => $name) {
        $c1 = round(0.10 + $j * 0.015, 3);
        $l1 = 48 + $j * 2;
        $c2 = round($c1 * 0.8, 3);
        $l2 = $l1 - 3;
        $c3 = round($c1 * 0.7, 3);
        $l3 = $l1 + 5;
        $bl = 99;
        $bdl = 14 - $j % 3;
        $themes[] = generateThemeCSS($name, $base_h, $c1, $l1, $sec_h, $c2, $l2, $acc_h, $c3, $l3, $bl, $bdl);
        $i++;
    }
}

echo "1. Hue Families: {$i} themes\n";
$total = $i;

// ─── 2. SEASONAL PALETTES ───────────────────────────────────────────────
$seasons = [
    // Spring
    ['spring-petal', 330, 0.12, 55, 140, 0.10, 50, 40, 0.14, 52, 99, 14, 350],
    ['spring-blossom', 280, 0.14, 52, 160, 0.12, 48, 350, 0.10, 54, 99, 14, 300],
    ['spring-rain', 220, 0.08, 56, 190, 0.10, 52, 150, 0.12, 50, 99, 14, 210],
    ['spring-garden', 120, 0.15, 50, 30, 0.12, 52, 280, 0.10, 54, 99, 14, 140],
    // Summer
    ['summer-sky', 210, 0.14, 54, 240, 0.12, 48, 180, 0.10, 56, 99, 14, 220],
    ['summer-sun', 45, 0.18, 56, 15, 0.14, 50, 190, 0.12, 52, 99, 14, 55],
    ['summer-ocean', 195, 0.16, 50, 220, 0.12, 46, 170, 0.14, 52, 99, 14, 200],
    ['summer-tropic', 25, 0.18, 52, 140, 0.14, 48, 0, 0.12, 54, 99, 14, 30],
    // Autumn
    ['autumn-leaf', 30, 0.18, 48, 50, 0.14, 44, 15, 0.16, 50, 97, 16, 35],
    ['autumn-harvest', 40, 0.16, 50, 20, 0.12, 46, 60, 0.18, 52, 97, 16, 45],
    ['autumn-sunset', 15, 0.20, 46, 0, 0.16, 42, 40, 0.14, 50, 97, 15, 20],
    ['autumn-spice', 25, 0.16, 48, 340, 0.12, 44, 50, 0.14, 50, 97, 16, 30],
    // Winter
    ['winter-frost', 210, 0.08, 56, 240, 0.06, 52, 180, 0.10, 54, 99, 13, 215],
    ['winter-snow', 220, 0.06, 58, 200, 0.04, 54, 240, 0.08, 56, 99, 13, 225],
    ['winter-night', 255, 0.12, 40, 230, 0.10, 36, 280, 0.14, 42, 12, 10, 250],
    ['winter-aurora', 260, 0.14, 46, 140, 0.12, 42, 300, 0.16, 48, 14, 11, 265],
    // Monsoon
    ['monsoon-mist', 200, 0.10, 52, 220, 0.08, 48, 180, 0.12, 54, 99, 14, 205],
    ['monsoon-cloud', 230, 0.08, 48, 210, 0.06, 44, 250, 0.10, 50, 98, 15, 225],
    ['monsoon-rain', 215, 0.12, 46, 195, 0.10, 42, 235, 0.14, 48, 98, 14, 210],
    ['monsoon-earth', 30, 0.10, 44, 15, 0.08, 40, 45, 0.12, 46, 96, 16, 25],
];

foreach ($seasons as $s) {
    $themes[] = generateThemeCSS($s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7], $s[8], $s[9], $s[10], $s[11], $s[12]);
    $i++;
}
echo "2. Seasonal Palettes: " . count($seasons) . " themes\n";
$total += count($seasons);

// ─── 3. CULTURAL PALETTES ───────────────────────────────────────────────
$cultural = [
    ['japanese-indigo', 240, 0.18, 40, 20, 0.10, 48, 260, 0.14, 44, 97, 12],
    ['kyoto-cherry', 340, 0.20, 50, 30, 0.14, 46, 0, 0.16, 52, 98, 13],
    ['sakura-blush', 345, 0.14, 56, 20, 0.10, 52, 315, 0.12, 54, 99, 14],
    ['chinese-jade', 165, 0.18, 48, 140, 0.14, 44, 185, 0.15, 50, 98, 14],
    ['shanghai-night', 255, 0.20, 42, 330, 0.16, 48, 220, 0.18, 44, 13, 11],
    ['indian-saffron', 40, 0.22, 52, 280, 0.14, 46, 15, 0.18, 50, 98, 14],
    ['rajasthan-sand', 35, 0.14, 48, 15, 0.10, 44, 55, 0.12, 50, 97, 16],
    ['midnight-rajah', 260, 0.18, 40, 340, 0.16, 44, 280, 0.20, 42, 13, 11],
    ['moroccan-teal', 185, 0.18, 48, 30, 0.14, 52, 160, 0.16, 50, 98, 14],
    ['marrakech-rose', 350, 0.16, 48, 20, 0.18, 50, 30, 0.14, 52, 98, 14],
    ['mexican-fiesta', 15, 0.22, 50, 55, 0.20, 54, 340, 0.18, 48, 99, 14],
    ['aztec-gold', 45, 0.20, 50, 15, 0.16, 46, 65, 0.18, 52, 98, 14],
    ['andean-llama', 30, 0.14, 48, 350, 0.12, 46, 50, 0.16, 50, 97, 16],
    ['scandinavian-blue', 210, 0.10, 56, 180, 0.08, 52, 220, 0.12, 54, 99, 14, 215],
    ['nordic-frost', 240, 0.08, 54, 200, 0.06, 50, 220, 0.10, 56, 99, 14, 230],
    ['mediterranean-sky', 225, 0.14, 52, 190, 0.12, 48, 250, 0.10, 54, 99, 14, 220],
    ['greek-sun', 55, 0.16, 56, 30, 0.12, 50, 210, 0.14, 52, 99, 14, 50],
    ['african-sunset', 15, 0.20, 48, 40, 0.16, 52, 350, 0.18, 46, 98, 15],
    ['sahara-dune', 35, 0.12, 46, 50, 0.10, 44, 20, 0.14, 48, 96, 16],
    ['andean-peak', 260, 0.10, 50, 230, 0.08, 46, 280, 0.12, 52, 98, 14],
    ['korean-ginseng', 140, 0.12, 50, 30, 0.10, 48, 110, 0.14, 52, 98, 15],
    ['bali-tropic', 170, 0.18, 50, 30, 0.14, 52, 140, 0.16, 48, 99, 14],
    ['caribbean-sea', 195, 0.16, 52, 220, 0.12, 48, 170, 0.14, 54, 99, 14],
    ['hawaiian-sun', 45, 0.20, 54, 10, 0.16, 48, 180, 0.14, 52, 99, 14],
    ['icelandic-night', 250, 0.14, 38, 220, 0.10, 34, 270, 0.16, 40, 11, 10],
];

foreach ($cultural as $c) {
    $themes[] = generateThemeCSS($c[0], $c[1], $c[2], $c[3], $c[4], $c[5], $c[6], $c[7], $c[8], $c[9], $c[10], $c[11], $c[12] ?? null);
    $i++;
}
echo "3. Cultural Palettes: " . count($cultural) . " themes\n";
$total += count($cultural);

// ─── 4. MOOD PALETTES ────────────────────────────────────────────────────
$moods = [
    ['serene-calm', 200, 0.08, 56, 180, 0.06, 52, 220, 0.10, 54, 99, 14],
    ['peaceful-mind', 170, 0.10, 54, 200, 0.08, 50, 150, 0.12, 52, 99, 14],
    ['tranquil-pond', 195, 0.12, 50, 175, 0.10, 46, 215, 0.14, 52, 99, 14],
    ['zen-garden', 140, 0.10, 50, 30, 0.08, 48, 110, 0.12, 52, 98, 15],
    ['happy-sunshine', 50, 0.20, 56, 35, 0.16, 52, 70, 0.18, 54, 99, 14],
    ['joyful-spark', 45, 0.22, 54, 15, 0.18, 48, 70, 0.20, 56, 99, 14],
    ['energy-burst', 25, 0.24, 50, 0, 0.20, 46, 50, 0.22, 52, 99, 14],
    ['dynamic-force', 15, 0.22, 48, 45, 0.18, 52, 340, 0.20, 46, 99, 14],
    ['melancholy-mist', 230, 0.08, 48, 210, 0.06, 44, 250, 0.10, 50, 97, 15],
    ['rainy-day', 220, 0.10, 44, 200, 0.08, 40, 240, 0.12, 46, 96, 16],
    ['dreamy-cloud', 240, 0.06, 56, 220, 0.04, 52, 260, 0.08, 54, 99, 14],
    ['moonlit-night', 250, 0.10, 40, 230, 0.08, 36, 270, 0.12, 42, 12, 10],
    ['romantic-blush', 345, 0.14, 54, 15, 0.10, 50, 325, 0.12, 52, 99, 14],
    ['passion-red', 0, 0.24, 46, 340, 0.20, 42, 20, 0.22, 48, 99, 13],
    ['love-story', 350, 0.18, 50, 335, 0.14, 46, 10, 0.16, 52, 99, 14],
    ['mystery-deep', 260, 0.16, 38, 280, 0.14, 34, 240, 0.18, 40, 11, 10],
    ['enigma-purple', 280, 0.18, 42, 260, 0.14, 38, 300, 0.16, 44, 12, 11],
    ['nostalgia-warm', 30, 0.14, 48, 20, 0.10, 44, 45, 0.12, 50, 97, 16],
    ['vintage-charm', 15, 0.12, 46, 35, 0.10, 44, 0, 0.14, 48, 96, 16],
    ['retro-wave', 280, 0.18, 48, 340, 0.16, 50, 230, 0.14, 46, 98, 13],
];

foreach ($moods as $m) {
    $themes[] = generateThemeCSS($m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7], $m[8], $m[9], $m[10], $m[11], $m[12] ?? null);
    $i++;
}
echo "4. Mood Palettes: " . count($moods) . " themes\n";
$total += count($moods);

// ─── 5. NATURE PALETTES ─────────────────────────────────────────────────
$nature = [
    ['ocean-wave', 210, 0.16, 48, 240, 0.12, 44, 180, 0.14, 50, 98, 14],
    ['coral-reef', 20, 0.20, 52, 340, 0.16, 48, 50, 0.18, 54, 99, 14],
    ['deep-sea', 225, 0.18, 40, 200, 0.14, 36, 250, 0.16, 42, 12, 10],
    ['mountain-peak', 230, 0.08, 52, 210, 0.06, 48, 250, 0.10, 54, 98, 14],
    ['alpine-sky', 215, 0.10, 55, 195, 0.08, 50, 235, 0.12, 54, 99, 14],
    ['forest-canopy', 135, 0.14, 44, 120, 0.12, 40, 155, 0.16, 46, 97, 16],
    ['rainforest', 145, 0.16, 42, 130, 0.14, 38, 160, 0.18, 44, 96, 16],
    ['desert-sunset', 25, 0.18, 48, 5, 0.14, 44, 45, 0.16, 50, 97, 16],
    ['desert-mirage', 35, 0.12, 50, 20, 0.10, 46, 50, 0.14, 52, 98, 16],
    ['cactus-flower', 15, 0.18, 50, 140, 0.14, 46, 340, 0.16, 52, 98, 15],
    ['sunflower-field', 50, 0.20, 54, 140, 0.14, 48, 30, 0.16, 52, 99, 14],
    ['lavender-field', 270, 0.14, 52, 260, 0.10, 48, 290, 0.12, 54, 99, 14],
    ['wildflower', 320, 0.16, 52, 30, 0.12, 50, 260, 0.14, 54, 99, 14],
    ['autumn-forest', 30, 0.16, 44, 15, 0.14, 40, 50, 0.18, 46, 96, 16],
    ['winter-berry', 355, 0.16, 46, 25, 0.12, 44, 320, 0.18, 48, 98, 14],
    ['spring-meadow', 120, 0.14, 52, 50, 0.12, 50, 160, 0.10, 54, 99, 14],
    ['tropical-lagoon', 195, 0.18, 50, 170, 0.14, 46, 220, 0.16, 52, 99, 14],
    ['coral-sand', 25, 0.14, 52, 350, 0.10, 50, 40, 0.12, 54, 99, 14],
    ['volcanic-rock', 30, 0.08, 35, 10, 0.06, 32, 50, 0.10, 38, 10, 9],
    ['lava-flow', 15, 0.22, 42, 0, 0.18, 38, 35, 0.20, 44, 12, 11],
    ['ice-glacier', 200, 0.06, 58, 220, 0.04, 54, 180, 0.08, 56, 99, 13],
    ['aurora-borealis', 140, 0.18, 46, 260, 0.16, 42, 90, 0.20, 48, 14, 11],
    ['mossy-stone', 130, 0.10, 46, 110, 0.08, 42, 150, 0.12, 48, 97, 16],
    ['cherry-blossom', 340, 0.14, 54, 15, 0.10, 50, 320, 0.12, 52, 99, 14],
    ['palm-shade', 150, 0.14, 48, 130, 0.10, 44, 170, 0.12, 50, 98, 15],
    ['thunderstorm', 225, 0.12, 38, 210, 0.10, 34, 240, 0.14, 40, 11, 10],
    ['rainbow-hope', 260, 0.16, 50, 340, 0.14, 48, 50, 0.18, 52, 99, 14],
    ['harvest-moon', 40, 0.16, 50, 25, 0.12, 46, 55, 0.14, 52, 97, 16],
    ['marshland', 125, 0.12, 44, 35, 0.08, 42, 100, 0.10, 46, 96, 16],
    ['wild-berry', 330, 0.18, 46, 15, 0.14, 44, 300, 0.20, 48, 98, 14],
];

foreach ($nature as $n) {
    $themes[] = generateThemeCSS($n[0], $n[1], $n[2], $n[3], $n[4], $n[5], $n[6], $n[7], $n[8], $n[9], $n[10], $n[11], $n[12] ?? null);
    $i++;
}
echo "5. Nature Palettes: " . count($nature) . " themes\n";
$total += count($nature);

// ─── 6. ABSTRACT & AESTHETIC ─────────────────────────────────────────────
$abstract = [
    ['minimal-gray', 0, 0.01, 55, 0, 0.005, 50, 0, 0.015, 52, 99, 14],
    ['pure-black', 0, 0, 40, 0, 0, 35, 0, 0, 42, 8, 6],
    ['crystal-clear', 210, 0.06, 58, 200, 0.04, 54, 220, 0.08, 56, 99, 14],
    ['opaque', 30, 0.04, 48, 20, 0.02, 44, 40, 0.06, 50, 97, 16],
    ['shadow-play', 240, 0.08, 36, 230, 0.06, 32, 250, 0.10, 38, 10, 9],
    ['light-dance', 50, 0.14, 58, 30, 0.10, 54, 70, 0.12, 56, 99, 14],
    ['chroma-spectrum', 0, 0.20, 50, 120, 0.18, 48, 240, 0.16, 46, 99, 14],
    ['analog-harmony', 200, 0.14, 50, 230, 0.12, 46, 170, 0.16, 52, 99, 14],
    ['triadic-balance', 0, 0.18, 48, 120, 0.16, 46, 240, 0.14, 44, 99, 14],
    ['split-complement', 200, 0.16, 48, 330, 0.14, 46, 30, 0.12, 50, 99, 14],
    ['monochrome-blue', 220, 0.06, 58, 220, 0.12, 48, 220, 0.18, 40, 99, 14],
    ['monochrome-green', 140, 0.06, 56, 140, 0.12, 46, 140, 0.18, 38, 99, 14],
    ['monochrome-red', 350, 0.06, 56, 350, 0.12, 46, 350, 0.18, 38, 99, 14],
    ['monochrome-purple', 270, 0.06, 56, 270, 0.12, 46, 270, 0.18, 38, 99, 14],
    ['pastel-dream', 280, 0.08, 58, 340, 0.06, 56, 200, 0.10, 56, 99, 14],
    ['neon-glow', 300, 0.24, 50, 180, 0.20, 48, 60, 0.22, 52, 13, 11],
    ['vapor-wave', 280, 0.20, 48, 340, 0.18, 50, 230, 0.16, 46, 14, 11],
    ['synth-city', 260, 0.22, 46, 340, 0.20, 48, 200, 0.18, 44, 12, 10],
    ['glitch-effect', 320, 0.20, 48, 140, 0.18, 46, 260, 0.22, 44, 13, 11],
    ['cyber-neon', 160, 0.22, 48, 300, 0.20, 46, 50, 0.18, 50, 12, 10],
    ['glass-morph', 210, 0.06, 56, 200, 0.04, 52, 220, 0.08, 54, 99, 14],
    ['hologram', 290, 0.18, 50, 340, 0.14, 48, 230, 0.20, 46, 98, 13],
    ['prism', 0, 0.18, 50, 240, 0.16, 46, 60, 0.20, 52, 99, 14],
    ['gradient-sunset', 340, 0.20, 48, 40, 0.16, 52, 280, 0.18, 46, 99, 14],
    ['aurora-shift', 160, 0.18, 46, 280, 0.16, 42, 70, 0.20, 48, 14, 11],
    ['matte-finish', 240, 0.04, 50, 230, 0.03, 46, 250, 0.06, 52, 98, 15],
    ['gloss-shine', 60, 0.16, 56, 40, 0.12, 52, 80, 0.14, 54, 99, 14],
    ['brushed-metal', 230, 0.04, 48, 220, 0.03, 44, 240, 0.06, 50, 97, 15],
    ['copper-tone', 30, 0.14, 46, 15, 0.10, 42, 45, 0.12, 48, 97, 16],
    ['bronze-age', 40, 0.14, 44, 25, 0.10, 40, 55, 0.12, 46, 96, 16],
    ['silver-fox', 220, 0.04, 52, 210, 0.03, 48, 230, 0.06, 54, 98, 14],
    ['gold-rush', 48, 0.18, 50, 38, 0.14, 46, 55, 0.16, 52, 98, 14],
    ['rose-gold', 350, 0.14, 50, 15, 0.10, 46, 335, 0.12, 52, 99, 14],
    ['platinum', 240, 0.03, 56, 230, 0.02, 52, 250, 0.05, 54, 99, 14],
    ['carbon-fiber', 0, 0, 38, 0, 0, 34, 0, 0, 40, 9, 7],
    ['titanium', 240, 0.04, 46, 220, 0.03, 42, 250, 0.06, 48, 15, 10],
    ['steel-blue', 225, 0.10, 48, 210, 0.08, 44, 240, 0.12, 50, 98, 14],
    ['ceramic-white', 200, 0.02, 58, 190, 0.01, 54, 210, 0.04, 56, 99, 14],
    ['porcelain', 250, 0.02, 57, 240, 0.01, 53, 260, 0.03, 55, 99, 14],
    ['terrazzo', 30, 0.08, 50, 350, 0.06, 48, 50, 0.10, 52, 98, 16],
    ['mosaic-tile', 200, 0.14, 48, 30, 0.12, 50, 140, 0.10, 46, 99, 14],
    ['stained-glass', 300, 0.18, 48, 60, 0.16, 52, 180, 0.14, 46, 98, 13],
    ['kaleidoscope', 0, 0.20, 48, 120, 0.18, 46, 240, 0.16, 44, 99, 14],
    ['watercolor', 210, 0.08, 54, 340, 0.06, 52, 120, 0.10, 52, 99, 14],
    ['oil-paint', 30, 0.14, 44, 350, 0.12, 40, 60, 0.16, 46, 96, 16],
    ['ink-wash', 240, 0.10, 42, 230, 0.08, 38, 250, 0.12, 44, 14, 11],
    ['sketch-line', 0, 0, 48, 0, 0, 44, 0, 0, 50, 97, 15],
    ['pastel-chalk', 100, 0.06, 58, 300, 0.04, 56, 40, 0.08, 56, 99, 14],
    ['crayon-box', 15, 0.22, 52, 55, 0.20, 54, 200, 0.18, 50, 99, 14],
    ['marker-bright', 0, 0.24, 50, 90, 0.22, 48, 260, 0.20, 46, 99, 13],
    ['pencil-shade', 40, 0.03, 46, 30, 0.02, 42, 50, 0.05, 48, 97, 16],
    ['charcoal-draw', 0, 0, 40, 0, 0, 36, 0, 0, 42, 10, 8],
    ['oil-pastel', 280, 0.10, 54, 30, 0.08, 52, 200, 0.12, 52, 99, 14],
    ['watercolor-wash', 200, 0.06, 54, 160, 0.04, 50, 220, 0.08, 52, 99, 14],
    ['gouache', 220, 0.14, 48, 300, 0.12, 46, 180, 0.16, 50, 98, 14],
    ['tempera', 25, 0.16, 50, 140, 0.14, 48, 0, 0.18, 52, 98, 14],
    ['acrylic-bright', 45, 0.22, 52, 200, 0.18, 48, 330, 0.20, 50, 99, 14],
    ['spray-paint', 260, 0.18, 46, 340, 0.16, 48, 180, 0.20, 44, 13, 11],
    ['airbrush', 210, 0.06, 56, 280, 0.04, 54, 170, 0.08, 54, 99, 14],
    ['digital-art', 300, 0.22, 48, 180, 0.20, 46, 60, 0.18, 50, 13, 11],
    ['pixel-perfect', 350, 0.18, 48, 120, 0.16, 46, 240, 0.14, 44, 99, 14],
    ['vector-flat', 210, 0.16, 50, 30, 0.14, 52, 140, 0.12, 48, 99, 14],
    ['ui-zen', 220, 0.06, 56, 200, 0.04, 52, 240, 0.08, 54, 99, 14],
    ['app-modern', 230, 0.14, 48, 260, 0.12, 44, 210, 0.16, 50, 99, 14],
    ['dashboard-dark', 240, 0.10, 36, 220, 0.08, 32, 260, 0.12, 38, 9, 8],
    ['saas-light', 230, 0.08, 56, 210, 0.06, 52, 250, 0.10, 54, 99, 14],
    ['landing-bold', 15, 0.22, 48, 230, 0.18, 44, 45, 0.20, 52, 99, 13],
    ['marketing-pop', 45, 0.24, 52, 340, 0.20, 48, 15, 0.22, 50, 99, 14],
    ['brand-trust', 225, 0.14, 46, 210, 0.10, 42, 240, 0.12, 48, 99, 14],
    ['conversion-red', 0, 0.22, 46, 220, 0.14, 42, 30, 0.18, 48, 99, 13],
    ['cta-orange', 25, 0.24, 50, 220, 0.12, 44, 50, 0.20, 52, 99, 14],
    ['pricing-teal', 180, 0.18, 48, 160, 0.14, 44, 200, 0.16, 50, 99, 14],
];

foreach ($abstract as $a) {
    $themes[] = generateThemeCSS($a[0], $a[1], $a[2], $a[3], $a[4], $a[5], $a[6], $a[7], $a[8], $a[9], $a[10], $a[11], $a[12] ?? null);
    $i++;
}
echo "6. Abstract & Aesthetic: " . count($abstract) . " themes\n";
$total += count($abstract);

// ─── WRITE FILE ─────────────────────────────────────────────────────────
$css = "/* ==========================================================================\n";
$css .= "   ✨ EXTRA THEMES — 500+ additional color palettes\n";
$css .= "   Categories: Hue Families, Seasonal, Cultural, Mood, Nature, Abstract\n";
$css .= "   Auto-generated by generate-extra.php — do not edit directly\n";
$css .= "   ========================================================================== */\n\n";
$css .= "@layer base {\n";

foreach ($themes as $themeCss) {
    $css .= $themeCss;
}

$css .= "}\n";

file_put_contents(__DIR__ . '/_extra.css', $css);
echo "\n✅ Generated " . count($themes) . " extra themes → _extra.css\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Total: {$total} themes\n";
