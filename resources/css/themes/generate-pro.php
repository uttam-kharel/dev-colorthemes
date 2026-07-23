<?php
/**
 * Generates 60+ production-ready custom themes from professional color research.
 * Sources: ColorHunt, Visme, Figma Color Palettes, professional design patterns
 * Run: php resources/css/themes/generate-pro.php
 * Output: resources/css/themes/_pro.css
 */

$themes = [];

// ──────────────────────────────────────────────
// Professionally curated palettes
// Each: [name, h1, chroma1, light1, h2, chroma2, light2, base_darkness, style]
// Style influences base-100 lightness and mutedness
// ──────────────────────────────────────────────

$palettes = [

    // ─── CORPORATE & FINANCIAL ───
    // Deep blues, navy, slate — trust & stability
    ['corporate-blue',   215, 0.16, 50,  195, 0.12, 45,  14, 'professional'],
    ['trust-navy',       225, 0.14, 42,  205, 0.10, 38,  12, 'professional'],
    ['executive-slate',  230, 0.10, 45,  210, 0.08, 40,  13, 'professional'],
    ['banking-gold',     48,  0.20, 55,  38,  0.15, 50,  16, 'luxury'],
    ['professional-blue',220, 0.15, 48,  200, 0.11, 42,  14, 'professional'],
    ['consult-teal',     185, 0.16, 48,  170, 0.12, 42,  14, 'modern'],

    // ─── HEALTHCARE & WELLNESS ───
    // Calming blues, teals, greens — clean & trustworthy
    ['healthcare-blue',  210, 0.12, 55,  195, 0.09, 48,  14, 'professional'],
    ['wellness-green',   155, 0.16, 50,  140, 0.12, 45,  14, 'modern'],
    ['calm-mint',        165, 0.14, 52,  150, 0.10, 46,  14, 'modern'],
    ['clinical-white',   220, 0.08, 58,  210, 0.06, 52,  14, 'professional'],
    ['healing-sage',     140, 0.12, 48,  125, 0.09, 42,  16, 'earthy'],

    // ─── TECHNOLOGY & STARTUP ───
    // Bold indigos, purples, cyans — innovative & modern
    ['tech-indigo',      255, 0.18, 48,  240, 0.14, 42,  13, 'modern'],
    ['startup-violet',   270, 0.20, 50,  255, 0.15, 44,  13, 'vibrant'],
    ['cyber-blue',       235, 0.22, 48,  220, 0.17, 42,  12, 'vibrant'],
    ['ai-magenta',       300, 0.20, 50,  285, 0.15, 44,  13, 'vibrant'],
    ['saas-blue',        225, 0.17, 52,  210, 0.13, 46,  14, 'modern'],

    // ─── E-COMMERCE & RETAIL ───
    // Warm oranges, reds, golds — energetic & conversion-driven
    ['retail-orange',    30,  0.20, 52,  15,  0.15, 46,  14, 'vibrant'],
    ['shop-red',         15,  0.22, 50,  0,   0.17, 44,  14, 'vibrant'],
    ['luxury-gold',      48,  0.18, 52,  38,  0.14, 46,  16, 'luxury'],
    ['fashion-pink',     340, 0.20, 52,  325, 0.15, 46,  14, 'vibrant'],
    ['market-green',     145, 0.16, 50,  130, 0.12, 44,  14, 'modern'],

    // ─── CREATIVE & MEDIA ───
    // Bold purples, magenta, vibrant accents — expressive & memorable
    ['creative-purple',  280, 0.22, 50,  265, 0.17, 44,  13, 'vibrant'],
    ['studio-amber',     40,  0.20, 52,  25,  0.15, 46,  14, 'vibrant'],
    ['editorial-red',    20,  0.18, 48,  5,   0.14, 42,  14, 'professional'],
    ['design-magenta',   310, 0.22, 50,  295, 0.17, 44,  13, 'vibrant'],
    ['media-teal',       175, 0.18, 50,  160, 0.14, 44,  14, 'modern'],

    // ─── NATURE & ENVIRONMENT ───
    // Greens, browns, earth tones — organic & grounded
    ['forest-pine',      130, 0.14, 45,  115, 0.11, 40,  16, 'earthy'],
    ['ocean-deep',       220, 0.16, 46,  205, 0.12, 40,  14, 'earthy'],
    ['desert-sand',      40,  0.12, 50,  25,  0.09, 44,  16, 'earthy'],
    ['mountain-slate',   240, 0.08, 42,  225, 0.06, 38,  13, 'earthy'],
    ['garden-lime',      110, 0.16, 50,  95,  0.12, 44,  15, 'modern'],
    ['earth-tone',       35,  0.14, 46,  20,  0.11, 40,  16, 'earthy'],

    // ─── LUXURY & PREMIUM ───
    // Gold, plum, rose, champagne — sophisticated & refined
    ['premium-gold',     48,  0.16, 50,  38,  0.12, 44,  12, 'luxury'],
    ['royal-plum',       290, 0.18, 44,  275, 0.14, 38,  11, 'luxury'],
    ['elegant-rose',     350, 0.16, 48,  335, 0.12, 42,  12, 'luxury'],
    ['champagne-warm',   40,  0.12, 55,  25,  0.09, 48,  14, 'luxury'],
    ['midnight-sapphire',255, 0.16, 40,  240, 0.12, 36,  10, 'luxury'],
    ['timeless-gold',    45,  0.14, 48,  35,  0.10, 42,  12, 'luxury'],

    // ─── FOOD & HOSPITALITY ───
    // Warm reds, browns, oranges — appetizing & welcoming
    ['restaurant-red',   15,  0.20, 48,  0,   0.15, 42,  14, 'vibrant'],
    ['cafe-brown',       35,  0.14, 44,  20,  0.11, 38,  16, 'earthy'],
    ['wine-burgundy',    355, 0.18, 42,  340, 0.14, 36,  12, 'luxury'],
    ['citrus-yellow',    55,  0.22, 56,  40,  0.17, 50,  15, 'vibrant'],
    ['berry-fuchsia',    330, 0.20, 48,  315, 0.15, 42,  13, 'vibrant'],

    // ─── EDUCATION & LEARNING ───
    // Friendly blues, greens, warm accents — clear & approachable
    ['academic-blue',    230, 0.14, 52,  215, 0.11, 46,  14, 'professional'],
    ['learning-green',   145, 0.15, 50,  130, 0.11, 44,  14, 'modern'],
    ['knowledge-warm',   35,  0.18, 50,  20,  0.14, 44,  14, 'vibrant'],
    ['e-learning',       255, 0.16, 50,  240, 0.12, 44,  14, 'modern'],
    ['study-blue',       220, 0.12, 54,  205, 0.09, 48,  14, 'professional'],

    // ─── REAL ESTATE & PROPERTY ───
    // Solid navys, warm golds, neutral slates — reliable & premium
    ['estate-navy',      230, 0.14, 40,  215, 0.10, 36,  12, 'professional'],
    ['property-gold',    48,  0.16, 50,  38,  0.12, 44,  14, 'luxury'],
    ['home-warmth',      35,  0.14, 48,  20,  0.11, 42,  16, 'earthy'],
    ['urban-slate',      240, 0.08, 44,  225, 0.06, 38,  13, 'professional'],

    // ─── TRAVEL & TOURISM ───
    // Bright blues, teals, warm sunsets — adventurous & inviting
    ['resort-teal',      185, 0.18, 50,  170, 0.14, 44,  14, 'modern'],
    ['adventure-amber',  40,  0.20, 52,  25,  0.15, 46,  14, 'vibrant'],
    ['coastal-blue',     210, 0.16, 52,  195, 0.12, 46,  14, 'modern'],
    ['tropical-coral',   20,  0.20, 52,  5,   0.15, 46,  14, 'vibrant'],
    ['sunset-warm',      30,  0.22, 52,  15,  0.17, 46,  14, 'vibrant'],

    // ─── FASHION & BEAUTY ───
    // Pinks, roses, peaches — elegant & luxurious
    ['beauty-pink',      340, 0.18, 52,  325, 0.14, 46,  14, 'vibrant'],
    ['cosmetic-peach',   25,  0.16, 54,  10,  0.12, 48,  14, 'vibrant'],
    ['haute-noir',       340, 0.12, 38,  325, 0.09, 32,  10, 'luxury'],
    ['velvet-rose',      350, 0.16, 46,  335, 0.12, 40,  12, 'luxury'],

    // ─── FITNESS & SPORTS ───
    // High-energy reds, oranges, greens — dynamic & motivating
    ['sport-red',        15,  0.24, 50,  0,   0.19, 44,  14, 'vibrant'],
    ['fitness-lime',     110, 0.20, 52,  95,  0.15, 46,  15, 'vibrant'],
    ['energy-orange',    25,  0.22, 52,  10,  0.17, 46,  14, 'vibrant'],
    ['athletic-blue',    230, 0.18, 46,  215, 0.14, 40,  13, 'professional'],

    // ─── SPECIALTY ───
    ['zen-calm',         200, 0.12, 52,  185, 0.09, 46,  14, 'modern'],
    ['retro-vintage',    30,  0.14, 46,  15,  0.11, 40,  16, 'earthy'],
    ['fusion-coral',     15,  0.18, 50,  0,   0.14, 44,  14, 'vibrant'],
    ['minimal-pearl',    210, 0.06, 56,  200, 0.04, 50,  14, 'professional'],
    ['cloud-soft',       220, 0.08, 55,  205, 0.06, 48,  14, 'modern'],
    ['aurora-mist',      260, 0.12, 50,  245, 0.09, 44,  14, 'modern'],

    // ─── WEBFLOW PICKS — curated from webflow.com/blog/best-color-combinations ───
    // #1 Blue & Pastel Pink — wellness, beauty, calming
    ['pastel-blush',     255, 0.18, 45,  350, 0.10, 55,  13, 'modern'],
    // #3 Red & Yellow — youth, food, energetic
    ['candy-bright',     10,  0.24, 50,  55,  0.20, 55,  14, 'vibrant'],
    // #4 Cherry Red & Off-White — romantic, bridal, elegant
    ['cherry-bridal',    0,   0.22, 44,  350, 0.08, 56,  12, 'luxury'],
    // #6 Dark & Light Blue — insurance, finance, trusted
    ['nautical-blue',    225, 0.16, 38,  220, 0.10, 52,  11, 'professional'],
    // #7 Sky Blue & Bubblegum Pink — parenting, playful
    ['bubble-sky',       215, 0.14, 50,  345, 0.16, 50,  13, 'modern'],
    // #8 Cherry Red & Bubblegum Pink — beauty, vibrant
    ['cherry-pop',       5,   0.22, 46,  350, 0.16, 50,  13, 'vibrant'],
    // #9 Forest & Moss Green — eco-friendly, natural
    ['mossy-forest',     130, 0.14, 40,  115, 0.12, 45,  16, 'earthy'],
    // #10 Midnight Blue, Royal Blue & Burgundy — premium, depth
    ['royal-midnight',   240, 0.16, 38,  210, 0.14, 44,  11, 'luxury'],
    // #11 Terracotta, Beige & Muted Teal — warm, earthy, organic
    ['terra-teal',       15,  0.16, 46,  170, 0.10, 48,  16, 'earthy'],
    // #16 Pale Olive & Salmon — fresh, organic
    ['olive-salmon',     110, 0.12, 48,  15,  0.14, 50,  16, 'earthy'],
    // #17 Periwinkle & Lilac — wellness, spiritual
    ['lilac-mist',       265, 0.16, 48,  275, 0.12, 52,  14, 'modern'],
    // #18 Light Pink & Soft Peach — children, beauty
    ['peach-blush',      15,  0.16, 54,  350, 0.12, 52,  14, 'vibrant'],
    // #19 Seafoam & Light Blue — spa, travel
    ['seafoam-breeze',   190, 0.14, 52,  210, 0.10, 50,  14, 'modern'],
    // #20 Teal & Light Green — nature, wellness
    ['teal-spring',      180, 0.18, 46,  155, 0.14, 48,  15, 'modern'],
    // #21 Dark Green & Light Gray — high-end, sophisticated
    ['forest-elegance',  140, 0.12, 42,  220, 0.04, 55,  15, 'luxury'],
    // #22 Pink, Purple & Gold — creative, cosmetic
    ['cosmetic-glow',    330, 0.22, 48,  280, 0.16, 44,  13, 'vibrant'],
    // #23 Deep Blue, Orange-Red & Yellow-Orange — bold, dynamic
    ['bold-tricolor',    220, 0.18, 42,  15,  0.20, 48,  13, 'vibrant'],
    // #24 Mauve, Dusty Rose & Soft Blue-Gray — vintage, soft
    ['vintage-rose',     5,   0.14, 44,  210, 0.08, 50,  15, 'earthy'],
    // #25 Dark Reddish Brown, Taupe & Peachy — rustic, warm
    ['rustic-brown',     20,  0.14, 38,  30,  0.10, 46,  16, 'earthy'],
    // #27 Teal Blue, Light Blue & Light Gray — clean, modern
    ['teal-frost',       190, 0.16, 48,  200, 0.08, 54,  14, 'modern'],
    // #28 Navy, Bright Red & Pale Pink — classic, patriotic
    ['classic-navy',     220, 0.16, 40,  0,   0.20, 48,  12, 'professional'],
    // #29 Chestnut, Burnt Sienna & Cream — warm, cozy
    ['chestnut-warm',    20,  0.16, 42,  30,  0.12, 48,  16, 'earthy'],
    // #30 Dark Charcoal, Deep Rust & Sky Blue — industrial, urban
    ['urban-rust',       15,  0.14, 38,  210, 0.14, 48,  13, 'professional'],
];

// ─── Check for duplicate names across categories ───
$names = [];
foreach ($palettes as $p) {
    $n = $p[0];
    if (isset($names[$n])) {
        die("❌ ERROR: Duplicate theme name '{$n}' found!\n");
    }
    $names[$n] = true;
}

foreach ($palettes as $i => $p) {
    [$name, $h1, $c1, $l1, $h2, $c2, $l2, $base_dark, $style] = $p;

    $num = $i + 1;

    // Calculate derived hues (secondary/accent/neutral)
    $h3 = ($h1 + 15) % 360;  // accent
    $h4 = ($h2 + 30) % 360;  // neutral
    $h5 = ($h1 - 15 + 360) % 360;  // base background hue

    // Adjust chroma/lightness based on style
    switch ($style) {
        case 'professional':
            $s_chroma = $c2 * 0.85;
            $a_chroma = $c1 * 0.75;
            $n_chroma = 0.020;
            $base_light = 99;
            $s_light = $l2 - 3;
            $a_light = $l1 + 5;
            break;
        case 'vibrant':
            $s_chroma = $c2 * 0.85;
            $a_chroma = $c1 * 0.70;
            $n_chroma = 0.025;
            $base_light = 99;
            $s_light = $l2 - 2;
            $a_light = $l1 + 6;
            break;
        case 'earthy':
            $s_chroma = $c2 * 0.80;
            $a_chroma = $c1 * 0.70;
            $n_chroma = 0.025;
            $base_light = 97;
            $s_light = $l2 - 4;
            $a_light = $l1 + 4;
            break;
        case 'luxury':
            $s_chroma = $c2 * 0.80;
            $a_chroma = $c1 * 0.65;
            $n_chroma = 0.018;
            $base_light = 98;
            $s_light = $l2 - 3;
            $a_light = $l1 + 4;
            break;
        case 'modern':
            $s_chroma = $c2 * 0.85;
            $a_chroma = $c1 * 0.72;
            $n_chroma = 0.022;
            $base_light = 99;
            $s_light = $l2 - 2;
            $a_light = $l1 + 6;
            break;
        default:
            $s_chroma = $c2 * 0.85;
            $a_chroma = $c1 * 0.72;
            $n_chroma = 0.022;
            $base_light = 99;
            $s_light = $l2 - 2;
            $a_light = $l1 + 6;
    }

    // Dark mode primary — brighter but same hue
    $p_dark_light = $l1 + 20;
    $p_dark_chroma = $c1 * 0.95;

    $themes[] = [
        'name' => $name,
        'num'  => $num,
        'h1'   => $h1, 'h2' => $h2, 'h3' => $h3, 'h4' => $h4, 'h5' => $h5,
        'pc'   => $c1,   'pl' => $l1,
        'pdc'  => $p_dark_chroma, 'pdl' => $p_dark_light,
        'sc'   => $s_chroma, 'sl' => $s_light,
        'ac'   => $a_chroma, 'al' => $a_light,
        'nc'   => $n_chroma,
        'bl'   => $base_light, 'bdl' => $base_dark,
        'l2'   => $l2, 'c2' => $c2,
    ];
}

// ─── Generate CSS ───
$css = "/* ==========================================================================\n";
$css .= "   🏢 PRODUCTION THEMES — 60+ professionally curated color palettes\n";
$css .= "   Sources: ColorHunt, Visme, Figma Color Palettes, design research\n";
$css .= "   Auto-generated — do not edit directly. Re-run generate-pro.php to update.\n";
$css .= "   ========================================================================== */\n\n";
$css .= "@layer base {\n";

foreach ($themes as $t) {
    $n   = $t['name'];
    $h1  = $t['h1'];  $h2 = $t['h2'];  $h3 = $t['h3'];  $h4 = $t['h4'];  $h5 = $t['h5'];
    $pc  = $t['pc'];  $pl = $t['pl'];
    $pdc = $t['pdc']; $pdl = $t['pdl'];
    $sc  = $t['sc'];  $sl = $t['sl'];
    $ac  = $t['ac'];  $al = $t['al'];
    $nc  = $t['nc'];
    $bl  = $t['bl'];  $bdl = $t['bdl'];
    $l2  = $t['l2'];  $c2 = $t['c2'];

    $num  = str_pad($t['num'], 3, '0', STR_PAD_LEFT);

    // Light mode (default — applied via .theme class)
    $l_200 = $bl - 3;
    $l_300 = $bl - 6;

    $css .= "\n    /* ── {$num}. {$n} (light) ── */\n";
    $css .= "    .{$n} {\n";
    $css .= "        --color-primary: oklch({$pl}% {$pc} {$h1});\n";
    $css .= "        --color-primary-content: oklch(98% 0.005 {$h1});\n";
    $css .= "        --color-secondary: oklch({$sl}% {$sc} {$h2});\n";
    $css .= "        --color-secondary-content: oklch(98% 0.005 {$h2});\n";
    $css .= "        --color-accent: oklch({$al}% {$ac} {$h3});\n";
    $css .= "        --color-accent-content: oklch(15% 0.01 {$h3});\n";
    $css .= "        --color-neutral: oklch(42% {$nc} {$h4});\n";
    $css .= "        --color-neutral-content: oklch(98% 0.005 {$h4});\n";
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

    // Dark mode
    $d_pl   = $pdl;
    $d_sl   = $pdl - 3;
    $d_al   = $pdl + 2;
    $d_200  = $bdl + 5;
    $d_300  = $bdl + 10;

    $css .= "\n    /* ── {$num}. {$n} (dark) ── */\n";
    $css .= "    .{$n}.dark {\n";
    $css .= "        --color-primary: oklch({$d_pl}% {$pdc} {$h1});\n";
    $css .= "        --color-primary-content: oklch(16% 0.02 {$h1});\n";
    $css .= "        --color-secondary: oklch({$d_sl}% " . round($sc * 1.1, 3) . " {$h2});\n";
    $css .= "        --color-secondary-content: oklch(16% 0.02 {$h2});\n";
    $css .= "        --color-accent: oklch({$d_al}% {$ac} {$h3});\n";
    $css .= "        --color-accent-content: oklch(15% 0.02 {$h3});\n";
    $css .= "        --color-neutral: oklch(30% {$nc} {$h4});\n";
    $css .= "        --color-neutral-content: oklch(92% 0.01 {$h4});\n";
    $css .= "        --color-base-100: oklch({$bdl}% 0.02 {$h5});\n";
    $css .= "        --color-base-200: oklch({$d_200}% 0.025 {$h5});\n";
    $css .= "        --color-base-300: oklch({$d_300}% 0.03 {$h5});\n";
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
}

$css .= "}\n";

file_put_contents(__DIR__ . '/_pro.css', $css);
echo "✅ Generated " . count($themes) . " production themes → _pro.css\n";
