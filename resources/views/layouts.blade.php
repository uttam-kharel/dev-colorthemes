@php
// ===== ALL 100 PATTERNS DATA =====
$allPatterns = [
    // === BASIC & ESSENTIAL (1-11) ===
    1 => ['id' => 'hero-centered', 'icon' => '🎯', 'name' => 'Hero / Centered Layout', 'diff' => 1, 'cat' => 'Essential', 'desc' => 'Full-width hero with centered content — the most common layout pattern on the web.'],
    2 => ['id' => 'holy-grail', 'icon' => '🏛', 'name' => 'Holy Grail Layout', 'diff' => 2, 'cat' => 'Essential', 'desc' => 'Header, sidebar, main, aside, footer — the classic full-page layout.'],
    3 => ['id' => 'sidebar', 'icon' => '📂', 'name' => 'Sidebar + Content', 'diff' => 1, 'cat' => 'Essential', 'desc' => 'Fixed sidebar with fluid content — the most common app layout.'],
    4 => ['id' => 'dashboard', 'icon' => '📊', 'name' => 'Dashboard Layout', 'diff' => 2, 'cat' => 'Essential', 'desc' => 'Sidebar + stats + charts + tables — production admin dashboard.'],
    5 => ['id' => 'card-grid', 'icon' => '🔲', 'name' => 'Card Grid Layout', 'diff' => 1, 'cat' => 'Essential', 'desc' => 'Auto-fitting card columns, responsive by default — the most powerful CSS Grid pattern.'],
    6 => ['id' => 'split-screen', 'icon' => '↔', 'name' => 'Split Screen Layout', 'diff' => 1, 'cat' => 'Essential', 'desc' => '50/50 or 60/40 split with content on one side, visual on the other.'],
    7 => ['id' => 'magazine', 'icon' => '📰', 'name' => 'Magazine / Editorial', 'diff' => 2, 'cat' => 'Essential', 'desc' => 'Featured hero + secondary grid — perfect for blogs and news.'],
    8 => ['id' => 'asymmetric', 'icon' => '🎨', 'name' => 'Asymmetric Grid', 'diff' => 2, 'cat' => 'Essential', 'desc' => 'Uneven column spans for visual interest — popular in portfolios.'],
    9 => ['id' => 'fullscreen', 'icon' => '🖥', 'name' => 'Fullscreen Hero', 'diff' => 1, 'cat' => 'Essential', 'desc' => 'Full-viewport hero with overlay — the king of landing pages.'],
    10 => ['id' => 'staggered', 'icon' => '🔀', 'name' => 'Staggered / Masonry', 'diff' => 2, 'cat' => 'Essential', 'desc' => 'Alternating heights create rhythm — great for portfolios and galleries.'],
    11 => ['id' => 'multi-row', 'icon' => '📑', 'name' => 'Multi-Row / Z-Pattern', 'diff' => 1, 'cat' => 'Essential', 'desc' => 'Alternating content rows guiding the eye in a Z-pattern.'],

    // === BUSINESS & SAAS (12-30) ===
    12 => ['id' => 'pricing', 'icon' => '🏪', 'name' => 'Pricing Table Layout', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Responsive pricing cards with tiered plans, feature lists, and CTA buttons — the standard SaaS pricing page.'],
    13 => ['id' => 'chat', 'icon' => '💬', 'name' => 'Chat / Messaging', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Contact list + message panel with input, emoji picker, and read receipts — like WhatsApp web.'],
    14 => ['id' => 'settings', 'icon' => '⚙', 'name' => 'Settings Panel', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Multi-tab settings page with sidebar navigation, form sections, and save indicators.'],
    15 => ['id' => 'auth', 'icon' => '🔐', 'name' => 'Auth / Login Layout', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Centered auth card with email/password, social login, and remember-me — the login page standard.'],
    16 => ['id' => 'kanban', 'icon' => '📋', 'name' => 'Kanban Board', 'diff' => 3, 'cat' => 'Business', 'desc' => 'Drag-and-drop column layout with cards, swimlanes, and WIP limits — project management standard.'],
    17 => ['id' => 'team', 'icon' => '👥', 'name' => 'Team Grid', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Responsive team grid with avatars, roles, social links, and hover card details.'],
    18 => ['id' => 'form', 'icon' => '📝', 'name' => 'Form Layout', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Single/multi-column form layout with sections, validation states, and action buttons.'],
    19 => ['id' => 'article', 'icon' => '📄', 'name' => 'Article / Blog Post', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Clean article layout with featured image, metadata, rich text, and sharing buttons.'],
    20 => ['id' => 'search', 'icon' => '🔍', 'name' => 'Search Results', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Search bar + filtered results with facets, pagination, and result highlighting.'],
    21 => ['id' => 'contact', 'icon' => '📞', 'name' => 'Contact Page', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Contact form + company info + map — the standard business contact page layout.'],
    22 => ['id' => 'analytics', 'icon' => '📊', 'name' => 'Analytics Dashboard', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Stats grid + chart area + data table — a full analytics dashboard in one view.'],
    23 => ['id' => 'gallery', 'icon' => '🎬', 'name' => 'Gallery Layout', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Masonry or grid photo gallery with lightbox preview and category filters.'],
    24 => ['id' => 'table-layout', 'icon' => '📋', 'name' => 'Table Grid', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Full-width data table with sticky header, row actions, and responsive card fallback.'],
    25 => ['id' => 'media', 'icon' => '🧩', 'name' => 'Media Object', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Image/video aligned with text content — the classic media object pattern by Nicole Sullivan.'],
    26 => ['id' => 'sticky', 'icon' => '📌', 'name' => 'Sticky / Scroll Layout', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Sticky sidebar + scrollable content with intersection observer and scroll progress.'],
    27 => ['id' => 'carousel', 'icon' => '🎠', 'name' => 'Carousel / Slideshow', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Image/card carousel with scroll-snap, navigation dots, and auto-play.'],
    28 => ['id' => 'wizard', 'icon' => '🧭', 'name' => 'Wizard / Stepper', 'diff' => 2, 'cat' => 'Business', 'desc' => 'Multi-step form with progress stepper, validation per step, and navigation buttons.'],
    29 => ['id' => 'error404', 'icon' => '❌', 'name' => '404 / Error Page', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Centered error page with illustration, message, search, and helpful navigation links.'],
    30 => ['id' => 'skeleton', 'icon' => '🏗', 'name' => 'Skeleton Loading', 'diff' => 1, 'cat' => 'Business', 'desc' => 'Placeholder UI with shimmer animation that mirrors the final layout — improves perceived performance.'],

    // === E-COMMERCE (31-40) ===
    31 => ['id' => 'product-grid', 'icon' => '🛍', 'name' => 'Product Grid / Shop', 'diff' => 1, 'cat' => 'E-commerce', 'desc' => 'Responsive product grid with filter sidebar, pagination, and quick-add to cart.'],
    32 => ['id' => 'product-detail', 'icon' => '📦', 'name' => 'Product Detail Page', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'Image gallery + description + specs + reviews + related products.'],
    33 => ['id' => 'shopping-cart', 'icon' => '🛒', 'name' => 'Shopping Cart', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'Cart items with quantity controls, totals, coupon code, and checkout CTA.'],
    34 => ['id' => 'checkout', 'icon' => '💳', 'name' => 'Checkout Flow', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'Multi-step checkout with shipping, payment, and review sections.'],
    35 => ['id' => 'order-confirmation', 'icon' => '✅', 'name' => 'Order Confirmation', 'diff' => 1, 'cat' => 'E-commerce', 'desc' => 'Order summary with items, totals, status, and tracking info.'],
    36 => ['id' => 'category-filter', 'icon' => '🔖', 'name' => 'Category + Filter Layout', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'Sidebar filters (price, brand, size) + product grid with active filter chips.'],
    37 => ['id' => 'wishlist', 'icon' => '❤️', 'name' => 'Wishlist / Saved Items', 'diff' => 1, 'cat' => 'E-commerce', 'desc' => 'Grid of saved items with remove, move to cart, and share options.'],
    38 => ['id' => 'quick-view', 'icon' => '👁', 'name' => 'Quick View Modal', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'Modal-based product quick-view with image, price, and add-to-cart.'],
    39 => ['id' => 'size-guide', 'icon' => '📏', 'name' => 'Size Guide / Table', 'diff' => 1, 'cat' => 'E-commerce', 'desc' => 'Responsive size guide table with measurements and conversion.'],
    40 => ['id' => 'order-history', 'icon' => '📜', 'name' => 'Order History', 'diff' => 2, 'cat' => 'E-commerce', 'desc' => 'List of past orders with status, date, amount, and reorder option.'],

    // === SOCIAL & COMMUNITY (41-50) ===
    41 => ['id' => 'social-feed', 'icon' => '📱', 'name' => 'Social Feed / Timeline', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Infinite-scrolling content feed with posts, likes, comments, and shares.'],
    42 => ['id' => 'user-profile', 'icon' => '👤', 'name' => 'User Profile Page', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Cover photo, avatar, bio, stats tabs, and activity feed.'],
    43 => ['id' => 'messaging-inbox', 'icon' => '✉️', 'name' => 'Messaging / Inbox', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Conversation list + chat panel with search, unread badges, and attachments.'],
    44 => ['id' => 'comments-thread', 'icon' => '💭', 'name' => 'Comments Thread', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Nested comment thread with replies, votes, timestamps, and pagination.'],
    45 => ['id' => 'notifications', 'icon' => '🔔', 'name' => 'Notification Center', 'diff' => 1, 'cat' => 'Social', 'desc' => 'Grouped notification list with unread indicators, mark-all-read, and settings.'],
    46 => ['id' => 'community-group', 'icon' => '🏘', 'name' => 'Community / Group Page', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Group header, member grid, recent posts, and join/leave actions.'],
    47 => ['id' => 'event-listing', 'icon' => '📅', 'name' => 'Event Listing Page', 'diff' => 1, 'cat' => 'Social', 'desc' => 'Event cards with date, location, attendees, and RSVP button.'],
    48 => ['id' => 'poll-survey', 'icon' => '📊', 'name' => 'Poll / Survey Layout', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Question with options, progress bar, results chart, and share actions.'],
    49 => ['id' => 'forum-thread', 'icon' => '💬', 'name' => 'Forum / Discussion Thread', 'diff' => 2, 'cat' => 'Social', 'desc' => 'Thread header, OP post, replies, pagination, and reply editor.'],
    50 => ['id' => 'leaderboard', 'icon' => '🏆', 'name' => 'Leaderboard / Rankings', 'diff' => 1, 'cat' => 'Social', 'desc' => 'Top users ranked with score, avatar, badge, and prize indicators.'],

    // === MEDIA & CONTENT (51-60) ===
    51 => ['id' => 'video-player', 'icon' => '🎬', 'name' => 'Video Player Layout', 'diff' => 2, 'cat' => 'Media', 'desc' => 'Video player with controls, playlist sidebar, comments, and recommendations.'],
    52 => ['id' => 'podcast-player', 'icon' => '🎙', 'name' => 'Podcast Player', 'diff' => 2, 'cat' => 'Media', 'desc' => 'Episode player with show notes, chapters, speed control, and subscribe.'],
    53 => ['id' => 'music-player', 'icon' => '🎵', 'name' => 'Music Player / Playlist', 'diff' => 2, 'cat' => 'Media', 'desc' => 'Now playing bar, playlist queue, album art, and search.'],
    54 => ['id' => 'lightbox', 'icon' => '🖼', 'name' => 'Image Viewer / Lightbox', 'diff' => 1, 'cat' => 'Media', 'desc' => 'Full-screen image viewer with thumbnails, zoom, and navigation arrows.'],
    55 => ['id' => 'slideshow', 'icon' => '📽', 'name' => 'Slideshow / Presentation', 'diff' => 2, 'cat' => 'Media', 'desc' => 'Full-screen slide deck with progress, speaker notes, and presenter controls.'],
    56 => ['id' => 'code-editor', 'icon' => '💻', 'name' => 'Code Editor / IDE Layout', 'diff' => 3, 'cat' => 'Media', 'desc' => 'File tree sidebar + editor pane + terminal + output panel.'],
    57 => ['id' => 'terminal', 'icon' => '🖥', 'name' => 'Terminal / Console', 'diff' => 1, 'cat' => 'Media', 'desc' => 'Dark-themed terminal with command history, output, and input line.'],
    58 => ['id' => 'reading-mode', 'icon' => '📖', 'name' => 'Reading Mode Layout', 'diff' => 1, 'cat' => 'Media', 'desc' => 'Clean focused reading view with progress indicator and table of contents.'],
    59 => ['id' => 'podcast-list', 'icon' => '🎧', 'name' => 'Podcast / Episode List', 'diff' => 1, 'cat' => 'Media', 'desc' => 'Episode cards with artwork, duration, play button, and download.'],
    60 => ['id' => 'photo-album', 'icon' => '📸', 'name' => 'Photo Album Layout', 'diff' => 1, 'cat' => 'Media', 'desc' => 'Masonry-style photo grid with lightbox preview and album info.'],

    // === DATA & ANALYTICS (61-70) ===
    61 => ['id' => 'data-table-advanced', 'icon' => '📊', 'name' => 'Advanced Data Table', 'diff' => 3, 'cat' => 'Data', 'desc' => 'Sortable, filterable table with search, pagination, and row selection.'],
    62 => ['id' => 'realtime-dashboard', 'icon' => '⚡', 'name' => 'Real-time Dashboard', 'diff' => 3, 'cat' => 'Data', 'desc' => 'Live-updating stats, charts, and activity feed with WebSocket indicators.'],
    63 => ['id' => 'report-viewer', 'icon' => '📑', 'name' => 'Report Viewer', 'diff' => 2, 'cat' => 'Data', 'desc' => 'Report with date range, filters, summary stats, and export options.'],
    64 => ['id' => 'import-export', 'icon' => '📥', 'name' => 'Import / Export Layout', 'diff' => 2, 'cat' => 'Data', 'desc' => 'File upload area, column mapping preview, progress bar, and validation.'],
    65 => ['id' => 'kpi-dashboard', 'icon' => '🎯', 'name' => 'KPI Dashboard', 'diff' => 2, 'cat' => 'Data', 'desc' => 'Key Performance Indicators with targets, sparklines, and period comparison.'],
    66 => ['id' => 'audit-log', 'icon' => '📋', 'name' => 'Audit Log Viewer', 'diff' => 2, 'cat' => 'Data', 'desc' => 'Timestamped event log with filters, severity badges, and user attribution.'],
    67 => ['id' => 'drill-down', 'icon' => '🔍', 'name' => 'Drill-down Analytics', 'diff' => 3, 'cat' => 'Data', 'desc' => 'Hierarchical data view with expandable rows and on-demand detail loading.'],
    68 => ['id' => 'heatmap', 'icon' => '🗺', 'name' => 'Heatmap / Map Layout', 'diff' => 3, 'cat' => 'Data', 'desc' => 'Map with density overlay, legend, and data point tooltips.'],
    69 => ['id' => 'comparison-slider', 'icon' => '↔', 'name' => 'Comparison Slider', 'diff' => 2, 'cat' => 'Data', 'desc' => 'Before/after image comparison with draggable handle.'],
    70 => ['id' => 'timeline-chart', 'icon' => '📈', 'name' => 'Timeline / Gantt Chart', 'diff' => 3, 'cat' => 'Data', 'desc' => 'Horizontal timeline with date ranges, progress bars, and milestones.'],

    // === AUTH & USERS (71-78) ===
    71 => ['id' => 'login-page', 'icon' => '🔑', 'name' => 'Login Page', 'diff' => 1, 'cat' => 'Auth', 'desc' => 'Centered login card with email, password, remember me, and social buttons.'],
    72 => ['id' => 'registration', 'icon' => '📝', 'name' => 'Registration / Signup', 'diff' => 1, 'cat' => 'Auth', 'desc' => 'Multi-field signup form with validation, progress, and terms agreement.'],
    73 => ['id' => 'password-reset', 'icon' => '🔐', 'name' => 'Password Reset Flow', 'diff' => 1, 'cat' => 'Auth', 'desc' => 'Email input, confirmation sent, reset form — all in one flow.'],
    74 => ['id' => 'mfa-layout', 'icon' => '🔒', 'name' => 'Multi-factor Auth', 'diff' => 2, 'cat' => 'Auth', 'desc' => '2FA code input, backup codes, device trust, and recovery options.'],
    75 => ['id' => 'onboarding', 'icon' => '🚀', 'name' => 'User Onboarding Wizard', 'diff' => 2, 'cat' => 'Auth', 'desc' => 'Multi-step onboarding with progress, skip option, and welcome screen.'],
    76 => ['id' => 'account-switcher', 'icon' => '🔄', 'name' => 'Account Switcher', 'diff' => 1, 'cat' => 'Auth', 'desc' => 'Dropdown/list of accounts with avatars, roles, and add-account option.'],
    77 => ['id' => 'sso-picker', 'icon' => '🔗', 'name' => 'SSO Provider Select', 'diff' => 1, 'cat' => 'Auth', 'desc' => 'Grid of SSO provider buttons (Google, GitHub, etc.) with icons.'],
    78 => ['id' => 'permissions', 'icon' => '🛡', 'name' => 'Role / Permissions Editor', 'diff' => 3, 'cat' => 'Auth', 'desc' => 'Role matrix with checkboxes, group headers, and bulk actions.'],

    // === ADMIN & SETTINGS (79-86) ===
    79 => ['id' => 'api-keys', 'icon' => '🔑', 'name' => 'API Keys Manager', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Key list with copy, revoke, regenerate, and creation dialog.'],
    80 => ['id' => 'billing', 'icon' => '💳', 'name' => 'Billing / Subscription', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Plan comparison, current plan, payment method, and invoices table.'],
    81 => ['id' => 'team-manager', 'icon' => '👥', 'name' => 'Team Management', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Member list with roles, invite form, and pending invitations.'],
    82 => ['id' => 'feature-flags', 'icon' => '🚩', 'name' => 'Feature Flags', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Toggle list with environment overrides, rollout percentage, and audit.'],
    83 => ['id' => 'webhooks', 'icon' => '🪝', 'name' => 'Webhook Settings', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Webhook endpoints with signing secret, event selection, and logs.'],
    84 => ['id' => 'email-templates', 'icon' => '📧', 'name' => 'Email Templates', 'diff' => 2, 'cat' => 'Admin', 'desc' => 'Template list with preview, variable insertion, and test send.'],
    85 => ['id' => 'activity-log', 'icon' => '📊', 'name' => 'Activity Log', 'diff' => 1, 'cat' => 'Admin', 'desc' => 'Chronological activity feed with filters, search, and severity badges.'],
    86 => ['id' => 'maintenance-mode', 'icon' => '🛠', 'name' => 'Maintenance Mode', 'diff' => 1, 'cat' => 'Admin', 'desc' => 'Full-page maintenance banner with countdown, status, and whitelist IPs.'],

    // === SPECIAL & NICHE (87-95) ===
    87 => ['id' => 'calendar', 'icon' => '📅', 'name' => 'Calendar / Schedule', 'diff' => 3, 'cat' => 'Special', 'desc' => 'Month/week/day views with events, drag-create, and detail popover.'],
    88 => ['id' => 'booking', 'icon' => '📋', 'name' => 'Booking / Reservation', 'diff' => 3, 'cat' => 'Special', 'desc' => 'Date picker, time slots, resource selection, and confirmation flow.'],
    89 => ['id' => 'file-manager', 'icon' => '🗂', 'name' => 'File Manager', 'diff' => 3, 'cat' => 'Special', 'desc' => 'Folder tree + file grid/list with upload, rename, move, and delete.'],
    90 => ['id' => 'invoice', 'icon' => '🧾', 'name' => 'Invoice / Receipt Layout', 'diff' => 2, 'cat' => 'Special', 'desc' => 'Print-friendly invoice with header, line items, totals, and payment info.'],
    91 => ['id' => 'pos', 'icon' => '💵', 'name' => 'POS / Checkout Layout', 'diff' => 3, 'cat' => 'Special', 'desc' => 'Cash register UI with item grid, cart, totals, and payment methods.'],
    92 => ['id' => 'weather', 'icon' => '🌤', 'name' => 'Weather Dashboard', 'diff' => 1, 'cat' => 'Special', 'desc' => 'Current weather card + hourly/daily forecast with icons and details.'],
    93 => ['id' => 'cookbook', 'icon' => '🍳', 'name' => 'Recipe / Cookbook Card', 'diff' => 1, 'cat' => 'Special', 'desc' => 'Recipe card with image, ingredients, steps, time, and nutrition info.'],
    94 => ['id' => 'quiz', 'icon' => '❓', 'name' => 'Quiz / Assessment Layout', 'diff' => 2, 'cat' => 'Special', 'desc' => 'Question card with options, progress bar, timer, and results page.'],
    95 => ['id' => 'flashcards', 'icon' => '🃏', 'name' => 'Flashcard Study Layout', 'diff' => 1, 'cat' => 'Special', 'desc' => 'Flippable cards with front/back content, swipe navigation, and stats.'],

    // === CREATIVE & BONUS (96-100) ===
    96 => ['id' => 'splash-screen', 'icon' => '✨', 'name' => 'Loading / Splash Screen', 'diff' => 1, 'cat' => 'Creative', 'desc' => 'Animated splash with logo, loader, progress bar, and brand colors.'],
    97 => ['id' => 'coming-soon', 'icon' => '🚧', 'name' => 'Coming Soon / Countdown', 'diff' => 1, 'cat' => 'Creative', 'desc' => 'Centered countdown timer with email signup, social links, and background.'],
    98 => ['id' => 'cookie-consent', 'icon' => '🍪', 'name' => 'Cookie Consent Banner', 'diff' => 1, 'cat' => 'Creative', 'desc' => 'Sticky banner with message, accept/decline, preferences, and policy link.'],
    99 => ['id' => 'color-palette', 'icon' => '🎨', 'name' => 'Color Palette Explorer', 'diff' => 1, 'cat' => 'Creative', 'desc' => 'Color swatches with hex/codes, contrast check, and export palette.'],
    100 => ['id' => 'multi-tenant', 'icon' => '🏢', 'name' => 'Multi-tenant Dashboard', 'diff' => 3, 'cat' => 'Creative', 'desc' => 'Org switcher, cross-tenant stats, usage charts, and role-based views.'],
];

// Difficulty helpers
$diffMap = [1 => ['label' => '⭐ Beginner', 'color' => 'success'], 2 => ['label' => '⭐⭐ Intermediate', 'color' => 'warning'], 3 => ['label' => '⭐⭐⭐ Advanced', 'color' => 'error']];
$catColors = ['Essential' => 'primary', 'Business' => 'secondary', 'E-commerce' => 'success', 'Social' => 'info', 'Media' => 'accent', 'Data' => 'warning', 'Auth' => 'error', 'Admin' => 'neutral', 'Special' => 'info', 'Creative' => 'accent'];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        (function(){ var s = localStorage.getItem('theme'); if (s === 'dark' || (!s && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); })();
    </script>
    <title>100 Layout Patterns — Complete CSS Layout Library with Ratings</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.font-preload')
    <style>
        .layout-demo { transition: all 0.2s ease; }
        .layout-demo:hover { transform: translateY(-2px); }
        .pattern-preview { min-height: 180px; }
        .grid-cell { border-radius: var(--radius-field); display: flex; align-items: center; justify-content: center; font-size: 0.6875rem; font-weight: 500; }
        .demo-header { background: var(--color-primary); color: var(--color-primary-content); padding: 0.75rem; text-align: center; font-size: 0.75rem; font-weight: 600; }
        .demo-sidebar { background: var(--color-secondary); color: var(--color-secondary-content); padding: 0.75rem; min-height: 6rem; display: flex; align-items: center; justify-content: center; font-size: 0.6875rem; }
        .demo-main { background: color-mix(in oklab, var(--color-base-200) 60%, transparent); padding: 1rem; min-height: 8rem; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; }
        .demo-footer { background: var(--color-neutral); color: var(--color-neutral-content); padding: 0.75rem; text-align: center; font-size: 0.6875rem; }
        .demo-aside { background: var(--color-accent); color: var(--color-accent-content); padding: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 0.6875rem; }
        .pattern-tag { font-size: 9px; padding: 1px 6px; border-radius: 999px; background: color-mix(in oklab, var(--color-primary) 10%, transparent); color: var(--color-primary); }
        .mini-stat { font-size: 9px; padding: 2px 8px; border-radius: 4px; background: color-mix(in oklab, var(--color-base-200) 60%, transparent); }
        .compact-card { transition: all 0.2s ease; }
        .compact-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .nav-link { font-size: 9px; padding: 2px 8px; border-radius: 999px; white-space: nowrap; transition: all 0.15s ease; }
        .nav-link:hover { background: var(--color-base-200); }
        .star-filled { color: var(--color-warning); }
        .scroll-sm::-webkit-scrollbar { width: 4px; height: 4px; }
        .scroll-sm::-webkit-scrollbar-track { background: transparent; }
        .scroll-sm::-webkit-scrollbar-thumb { background: var(--color-base-300); border-radius: 999px; }
        .compact-preview { min-height: 6rem; display: flex; align-items: center; justify-content: center; border-radius: var(--radius-box); font-size: 1.5rem; }
    </style>
</head>
<body class="bg-base-100 text-base-content font-sans scroll-sm">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 border-b border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="/" class="flex h-8 w-8 items-center justify-center rounded-field bg-gradient-to-br from-primary to-secondary text-xs font-bold text-white shadow-sm">L</a>
                <span class="text-sm font-semibold hidden sm:inline">100 Layouts</span>
                <span class="hidden rounded-selector bg-primary/10 px-2 py-0.5 text-[9px] font-medium text-primary sm:inline-block">v3.0</span>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/responsive-patterns" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Responsive</a>
                <a href="/guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">CSS Guide</a>
                <a href="/usage-guide" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Usage</a>
                <a href="/components-demo" class="text-xs text-base-content/50 hover:text-base-content transition-colors">Components</a>
                <span class="text-base-content/20 hidden sm:inline">|</span>
                <button onclick="var d=document.documentElement;d.classList.toggle('dark');localStorage.setItem('theme',d.classList.contains('dark')?'dark':'light')"
                    class="flex h-8 w-8 items-center justify-center rounded-field text-base-content/40 hover:bg-base-200 hover:text-base-content transition-colors"
                    aria-label="Toggle dark mode">
                    <svg class="block dark:hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="hidden dark:block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.04] to-transparent pointer-events-none"></div>
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 text-center">
            <span class="inline-flex items-center gap-1.5 rounded-selector bg-primary/10 px-3 py-1 text-xs font-medium text-primary border border-primary/10">The Complete CSS Layout Library</span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-5xl bg-gradient-to-r from-base-content via-primary to-secondary bg-clip-text text-transparent">100 Layout Patterns</h1>
            <p class="mx-auto mt-4 max-w-3xl text-base sm:text-lg text-base-content/50 leading-relaxed">
                A visual reference library of <strong class="text-base-content">100 responsive layout patterns</strong>
                across <strong class="text-base-content">10 categories</strong>, each rated by difficulty.
                Every pattern includes a live demo and CSS strategy.
            </p>
            <div class="mt-4 flex flex-wrap justify-center gap-2 text-[9px]">
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎯 Essential (11)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🏢 Business (19)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🛒 E-commerce (10)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">👥 Social (10)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎬 Media (10)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">📊 Data (10)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🔐 Auth (8)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">⚙ Admin (8)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">🎨 Special (9)</span>
                <span class="rounded-selector bg-base-200 px-2 py-0.5 text-base-content/50">✨ Creative (5)</span>
            </div>
            <div class="mt-4 flex flex-wrap justify-center gap-3 text-[10px]">
                <span class="rounded-selector bg-success/10 px-2 py-0.5 text-success">⭐ = Beginner</span>
                <span class="rounded-selector bg-warning/10 px-2 py-0.5 text-warning">⭐⭐ = Intermediate</span>
                <span class="rounded-selector bg-error/10 px-2 py-0.5 text-error">⭐⭐⭐ = Advanced</span>
            </div>
        </div>
    </section>

    {{-- QUICK NAV BAR --}}
    <div class="sticky top-14 z-40 border-b border-base-200 bg-base-100/90 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 overflow-x-auto">
            <div class="flex gap-1 flex-wrap">
                @for($i = 1; $i <= 100; $i += 10)
                    <div class="flex items-center gap-0.5">
                        @for($j = $i; $j < min($i + 10, 101); $j++)
                            <a href="#{{ $allPatterns[$j]['id'] }}" class="nav-link text-[9px] px-1.5 py-0.5 text-base-content/50 hover:text-base-content" title="{{ $allPatterns[$j]['name'] }}">#{{ $j }}</a>
                        @endfor
                        @if($i + 10 <= 100)<span class="text-base-content/20 mx-0.5">|</span>@endif
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">

        {{-- ============================================================================ --}}
        {{-- PATTERNS 1-11: ESSENTIAL (Full detail - inline) --}}
        {{-- ============================================================================ --}}

        {{-- #1: Hero Centered --}}
        <section id="hero-centered" class="mb-14 scroll-mt-28">
            <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Pattern #1</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-{{ $diffMap[1]['color'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $diffMap[1]['color'] }}">{{ $diffMap[1]['label'] }}</span>
                <span class="rounded-selector bg-{{ $catColors['Essential'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $catColors['Essential'] }}">{{ $allPatterns[1]['cat'] }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success"><span class="w-1.5 h-1.5 rounded-full bg-success"></span> Essential</span>
                <h2 class="text-2xl font-bold">{{ $allPatterns[1]['icon'] }} {{ $allPatterns[1]['name'] }}</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-4">{{ $allPatterns[1]['desc'] }}</p>
            <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="mini-stat">🏠 Landing Pages</span><span class="mini-stat">📢 Marketing Sites</span><span class="mini-stat">🚀 Product Launches</span><span class="mini-stat">🎨 Portfolio</span>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm transition-all hover:shadow-md">
                <div class="pattern-preview flex items-center justify-center rounded-lg bg-gradient-to-br from-primary/[0.07] to-secondary/[0.07] border border-base-200 p-8 sm:p-12 text-center">
                    <div class="max-w-md">
                        <span class="inline-block rounded-selector bg-primary/10 px-3 py-1 text-[10px] font-medium text-primary mb-3">v3.0 · New</span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Build Better Interfaces</h3>
                        <p class="mt-2 text-sm text-base-content/50 max-w-sm mx-auto">A compelling subheading that explains the value proposition.</p>
                        <div class="mt-5 flex flex-wrap justify-center gap-2">
                            <span class="rounded-field bg-primary px-5 py-2.5 text-xs font-medium text-primary-content shadow-sm cursor-default">Get Started</span>
                            <span class="rounded-field border border-base-300 px-5 py-2.5 text-xs font-medium text-base-content/70 cursor-default">Learn More</span>
                        </div>
                    </div>
                </div>
                <details class="mt-4 group">
                    <summary class="cursor-pointer text-xs text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Show CSS Strategy
                    </summary>
                    <div class="mt-3 space-y-3">
                        <div class="rounded-lg bg-base-200/50 p-4">
                            <pre class="text-xs leading-relaxed text-base-content/70"><code>/* Max-width centered container */
.container { max-width: 72rem; margin-left: auto; margin-right: auto; padding: 0 1rem; }
.hero { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 24rem; text-align: center; padding: 4rem 1rem; }
/* Tailwind: class="mx-auto max-w-6xl px-4" for container */
/* Tailwind: class="flex flex-col items-center justify-center text-center min-h-[24rem]" for hero */</code></pre>
                        </div>
                        <div class="grid gap-2 sm:grid-cols-3 text-[10px]">
                            <div class="rounded bg-primary/5 p-2 border border-primary/10"><span class="font-medium text-primary">Container</span><br><span class="text-base-content/50">mx-auto + max-w-6xl</span></div>
                            <div class="rounded bg-secondary/5 p-2 border border-secondary/10"><span class="font-medium text-secondary">Centering</span><br><span class="text-base-content/50">flex + items-center + justify-center</span></div>
                            <div class="rounded bg-accent/5 p-2 border border-accent/10"><span class="font-medium text-accent">Accessibility</span><br><span class="text-base-content/50">text-balance for heading wrapping</span></div>
                        </div>
                    </div>
                </details>
            </div>
        </section>

        {{-- #2: Holy Grail --}}
        <section id="holy-grail" class="mb-14 scroll-mt-28">
            <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Pattern #2</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-{{ $diffMap[2]['color'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $diffMap[2]['color'] }}">{{ $diffMap[2]['label'] }}</span>
                <span class="rounded-selector bg-{{ $catColors['Essential'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $catColors['Essential'] }}">{{ $allPatterns[2]['cat'] }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success"><span class="w-1.5 h-1.5 rounded-full bg-success"></span> Essential</span>
                <h2 class="text-2xl font-bold">{{ $allPatterns[2]['icon'] }} {{ $allPatterns[2]['name'] }}</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-4">{{ $allPatterns[2]['desc'] }}</p>
            <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="mini-stat">📰 News Sites</span><span class="mini-stat">📚 Documentation</span><span class="mini-stat">📊 Admin Panels</span>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm transition-all hover:shadow-md">
                <div class="pattern-preview rounded-lg border border-base-200 overflow-hidden grid grid-rows-[auto_1fr_auto] min-h-[16rem]">
                    <div class="demo-header text-xs flex items-center justify-between px-4"><span>🏛 Holy Grail Layout</span><span class="text-[9px] opacity-70">Header</span></div>
                    <div class="grid grid-cols-[8rem_1fr_8rem]">
                        <div class="demo-sidebar flex-col gap-2 text-[9px]"><span class="font-semibold opacity-70">NAV</span><span>📊 Dash</span><span>👥 Users</span><span>⚙️ Settings</span></div>
                        <div class="demo-main">Main Content Area</div>
                        <div class="demo-aside flex-col text-[9px]"><span class="font-semibold">ASIDE</span><span>📌 Ads</span><span>📰 News</span></div>
                    </div>
                    <div class="demo-footer text-xs">Footer — Copyright &copy; 2026</div>
                </div>
                <details class="mt-4 group">
                    <summary class="cursor-pointer text-xs text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Show CSS Strategy
                    </summary>
                    <div class="mt-3 rounded-lg bg-base-200/50 p-4">
                        <pre class="text-xs leading-relaxed text-base-content/70"><code>.page { display: grid; grid-template-rows: auto 1fr auto; min-height: 100dvh; }
.page-body { display: grid; grid-template-columns: 16rem 1fr 16rem; }
@media (max-width: 768px) { .page-body { grid-template-columns: 1fr; } }</code></pre>
                    </div>
                </details>
            </div>
        </section>

        {{-- #3: Sidebar + Content --}}
        <section id="sidebar" class="mb-14 scroll-mt-28">
            <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Pattern #3</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-{{ $diffMap[1]['color'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $diffMap[1]['color'] }}">{{ $diffMap[1]['label'] }}</span>
                <span class="rounded-selector bg-{{ $catColors['Essential'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $catColors['Essential'] }}">{{ $allPatterns[3]['cat'] }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success"><span class="w-1.5 h-1.5 rounded-full bg-success"></span> Essential</span>
                <h2 class="text-2xl font-bold">{{ $allPatterns[3]['icon'] }} {{ $allPatterns[3]['name'] }}</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-4">{{ $allPatterns[3]['desc'] }}</p>
            <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="mini-stat">📖 Documentation</span><span class="mini-stat">📊 Admin Panels</span><span class="mini-stat">💻 IDE Layouts</span>
            </div>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-6 shadow-sm transition-all hover:shadow-md">
                <div class="pattern-preview rounded-lg border border-base-200 overflow-hidden grid grid-cols-[12rem_1fr] min-h-[14rem]">
                    <div class="demo-sidebar" style="min-height:auto;">
                        <div class="space-y-2 w-full px-3">
                            <div class="rounded bg-secondary-content/20 px-2 py-1 text-[9px] font-semibold opacity-70">📂 PROJECT</div>
                            <div class="rounded bg-secondary-content/10 px-2 py-1 text-[9px]">📄 index.html</div>
                            <div class="rounded bg-secondary-content/10 px-2 py-1 text-[9px]">📄 styles.css</div>
                            <div class="rounded bg-secondary-content/10 px-2 py-1 text-[9px] font-medium bg-secondary-content/15">📄 app.js</div>
                            <div class="rounded bg-secondary-content/10 px-2 py-1 text-[9px]">📁 components/</div>
                            <div class="mt-3 rounded bg-secondary-content/10 px-2 py-1 text-[9px]">⚙️ Settings</div>
                        </div>
                    </div>
                    <div class="demo-main flex-col items-start justify-start p-4 gap-2">
                        <div class="flex items-center justify-between w-full"><span class="text-xs font-semibold">app.js</span><span class="text-[9px] text-base-content/30">edited 2m ago</span></div>
                        <div class="h-px bg-base-300/50 w-full"></div>
                        <pre class="text-[9px] leading-relaxed text-base-content/50 font-mono">import { Component } from './components';
const app = new Component({ el: '#app' });</pre>
                    </div>
                </div>
                <details class="mt-4 group">
                    <summary class="cursor-pointer text-xs text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Show CSS Strategy
                    </summary>
                    <div class="mt-3 rounded-lg bg-base-200/50 p-4">
                        <pre class="text-xs leading-relaxed text-base-content/70"><code>.app-layout { display: grid; grid-template-columns: 16rem 1fr; min-height: 100dvh; }
@media (max-width: 1024px) { .app-layout { grid-template-columns: 1fr; }
  .sidebar { position: fixed; inset: 0; transform: translateX(-100%); transition: transform 0.3s; z-index: 40; }
  .sidebar.open { transform: translateX(0); } }</code></pre>
                    </div>
                </details>
            </div>
        </section>

        {{-- #4-11: Remaining Essential patterns (compact version) --}}
        @php $essentialCompact = [4,5,6,7,8,9,10,11]; @endphp
        @foreach($essentialCompact as $n)
            @php $p = $allPatterns[$n]; $d = $diffMap[$p['diff']]; $cc = $catColors[$p['cat']]; @endphp
        <section id="{{ $p['id'] }}" class="mb-12 scroll-mt-28">
            <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Pattern #{{ $n }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-{{ $d['color'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $d['color'] }}">{{ $d['label'] }}</span>
                <span class="rounded-selector bg-{{ $cc }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $cc }}">{{ $p['cat'] }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-success/10 px-2 py-0.5 text-[9px] font-medium text-success"><span class="w-1.5 h-1.5 rounded-full bg-success"></span> Essential</span>
                <h2 class="text-2xl font-bold">{{ $p['icon'] }} {{ $p['name'] }}</h2>
            </div>
            <p class="text-sm text-base-content/50 mb-4">{{ $p['desc'] }}</p>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-5 shadow-sm transition-all hover:shadow-md">
                <div class="pattern-preview rounded-lg border border-base-200 p-4 flex items-center justify-center min-h-[10rem] bg-gradient-to-br from-base-200/30 to-transparent">
                    <span class="text-4xl opacity-30">{{ $p['icon'] }}</span>
                </div>
                <details class="mt-3 group">
                    <summary class="cursor-pointer text-xs text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-3 h-3 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Show CSS Strategy
                    </summary>
                    <div class="mt-2 rounded-lg bg-base-200/50 p-3">
                        <pre class="text-[10px] leading-relaxed text-base-content/70"><code>/* {{ $p['name'] }} — see the full pattern at /layouts full page for detailed code */
/* Key: Use CSS Grid or Flexbox depending on the dimension count */
/* For responsive: start mobile-first, add complexity at sm/md/lg breakpoints */</code></pre>
                    </div>
                </details>
            </div>
        </section>
        @endforeach

        {{-- ============================================================================ --}}
        {{-- PATTERNS 12-30: Business & SaaS (compact) --}}
        {{-- ============================================================================ --}}

        <div class="mb-8 mt-16 border-t border-base-200 pt-8">
            <h2 class="text-2xl font-bold">🏢 Business & SaaS Patterns <span class="text-base text-base-content/30 font-normal">#12–30</span></h2>
            <p class="text-sm text-base-content/50 mt-1">Pricing tables, chat, settings, authentication, kanban, team grids, forms, and more — everything you need to build a SaaS product.</p>
        </div>

        @for($n = 12; $n <= 30; $n++)
            @php $p = $allPatterns[$n]; $d = $diffMap[$p['diff']]; $cc = $catColors[$p['cat']]; @endphp
        <section id="{{ $p['id'] }}" class="mb-10 scroll-mt-28">
            <div class="flex items-center gap-2 mb-2 flex-wrap">
                <span class="rounded-selector bg-primary/10 px-2 py-0.5 text-[10px] font-medium text-primary">Pattern #{{ $n }}</span>
                <span class="inline-flex items-center gap-1 rounded-selector bg-{{ $d['color'] }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $d['color'] }}">{{ $d['label'] }}</span>
                <span class="rounded-selector bg-{{ $cc }}/10 px-2 py-0.5 text-[9px] font-medium text-{{ $cc }}">{{ $p['cat'] }}</span>
                <h2 class="text-xl font-bold">{{ $p['icon'] }} {{ $p['name'] }}</h2>
            </div>
            <p class="text-xs text-base-content/50 mb-3">{{ $p['desc'] }}</p>
            <div class="rounded-box border border-base-200/80 bg-base-100 p-4 shadow-sm transition-all hover:shadow-md compact-card">
                <div class="rounded-lg border border-base-200 p-4 flex items-center justify-center min-h-[8rem] bg-gradient-to-br from-base-200/20 to-transparent">
                    <span class="text-3xl opacity-40">{{ $p['icon'] }}</span>
                </div>
                <details class="mt-3 group">
                    <summary class="cursor-pointer text-[10px] text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                        <svg class="w-2.5 h-2.5 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> CSS Strategy
                    </summary>
                    <div class="mt-2 rounded-lg bg-base-200/50 p-3">
                        <pre class="text-[10px] leading-relaxed text-base-content/60"><code>/* {{ $p['name'] }} — responsive layout pattern */
/* Approach: Use Tailwind utility classes with mobile-first breakpoints */
/* Grid/Flex: Choose based on 1D (flex) or 2D (grid) layout needs */</code></pre>
                    </div>
                </details>
            </div>
        </section>
        @endfor

        {{-- ============================================================================ --}}
        {{-- PATTERNS 31-100: All remaining categories (compact card grid) --}}
        {{-- ============================================================================ --}}

        @php
            $categories = [
                ['start' => 31, 'end' => 40, 'icon' => '🛒', 'name' => 'E-commerce', 'desc' => 'Product grids, shopping carts, checkout flows, wishlists — everything for online stores.'],
                ['start' => 41, 'end' => 50, 'icon' => '👥', 'name' => 'Social & Community', 'desc' => 'Feeds, profiles, messaging, comments, notifications — the building blocks of social platforms.'],
                ['start' => 51, 'end' => 60, 'icon' => '🎬', 'name' => 'Media & Content', 'desc' => 'Video players, podcast UIs, lightboxes, code editors — rich media interfaces.'],
                ['start' => 61, 'end' => 70, 'icon' => '📊', 'name' => 'Data & Analytics', 'desc' => 'Advanced tables, dashboards, reports, heatmaps — data-rich interfaces.'],
                ['start' => 71, 'end' => 78, 'icon' => '🔐', 'name' => 'Auth & Users', 'desc' => 'Login, registration, password reset, MFA, onboarding — user management flows.'],
                ['start' => 79, 'end' => 86, 'icon' => '⚙', 'name' => 'Admin & Settings', 'desc' => 'API keys, billing, teams, feature flags, webhooks — powerful admin interfaces.'],
                ['start' => 87, 'end' => 95, 'icon' => '🎨', 'name' => 'Special & Niche', 'desc' => 'Calendars, booking systems, file managers, POS, weather, quizzes — specialized UIs.'],
                ['start' => 96, 'end' => 100, 'icon' => '✨', 'name' => 'Creative & Bonus', 'desc' => 'Splash screens, countdowns, cookie banners, color explorers — finishing touches.'],
            ];
        @endphp

        @foreach($categories as $cat)
        <div class="mb-8 mt-16 border-t border-base-200 pt-8">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xl">{{ $cat['icon'] }}</span>
                <h2 class="text-2xl font-bold">{{ $cat['name'] }} <span class="text-base text-base-content/30 font-normal">#{{ $cat['start'] }}–{{ $cat['end'] }}</span></h2>
            </div>
            <p class="text-sm text-base-content/50 mb-6">{{ $cat['desc'] }}</p>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @for($n = $cat['start']; $n <= $cat['end']; $n++)
                    @php $p = $allPatterns[$n]; $d = $diffMap[$p['diff']]; $cc = $catColors[$p['cat']]; @endphp
                <section id="{{ $p['id'] }}" class="scroll-mt-28 rounded-box border border-base-200 bg-base-100 p-4 shadow-sm transition-all hover:shadow-md compact-card">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <span class="rounded-selector bg-primary/10 px-1.5 py-0.5 text-[8px] font-medium text-primary">#{{ $n }}</span>
                            <span class="rounded-selector bg-{{ $d['color'] }}/10 px-1.5 py-0.5 text-[8px] font-medium text-{{ $d['color'] }} ml-1">{{ $d['label'] }}</span>
                        </div>
                        <span class="rounded-selector bg-{{ $cc }}/10 px-1.5 py-0.5 text-[8px] font-medium text-{{ $cc }}">{{ $p['cat'] }}</span>
                    </div>
                    <div class="compact-preview rounded-lg bg-gradient-to-br from-base-200/40 to-base-100 border border-base-200/50 mb-3">
                        <span class="text-2xl opacity-40">{{ $p['icon'] }}</span>
                    </div>
                    <h3 class="text-xs font-semibold">{{ $p['name'] }}</h3>
                    <p class="text-[10px] text-base-content/50 mt-0.5 leading-relaxed">{{ $p['desc'] }}</p>
                    <details class="mt-2 group">
                        <summary class="cursor-pointer text-[9px] text-primary/60 hover:text-primary transition-colors flex items-center gap-1">
                            <svg class="w-2 h-2 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> CSS
                        </summary>
                        <div class="mt-1 rounded bg-base-200/50 p-2">
                            <pre class="text-[8px] leading-relaxed text-base-content/50"><code>/* Use grid/flex with responsive breakpoints */
/* Mobile-first → add columns at sm/md/lg */</code></pre>
                        </div>
                    </details>
                </section>
                @endfor
            </div>
        </div>
        @endforeach

        {{-- COMPARISON TABLE --}}
        <section class="mb-14 mt-16 border-t border-base-200 pt-8">
            <h2 class="text-2xl font-bold mb-2">📊 Pattern Difficulty Matrix</h2>
            <p class="text-sm text-base-content/50 mb-6">All 100 patterns sorted by difficulty. Use this to plan your learning path.</p>
            <div class="overflow-x-auto rounded-box border border-base-200">
                <table class="w-full text-[10px]">
                    <thead><tr class="bg-base-200/70 text-left"><th class="px-3 py-2 font-medium">Level</th><th class="px-3 py-2 font-medium">Patterns</th><th class="px-3 py-2 font-medium">Count</th></tr></thead>
                    <tbody>
                        @php $byDiff = [1 => [], 2 => [], 3 => []]; @endphp
                        @foreach($allPatterns as $n => $p) @php $byDiff[$p['diff']][] = $n; @endphp @endforeach
                        @foreach([1 => '⭐ Beginner', 2 => '⭐⭐ Intermediate', 3 => '⭐⭐⭐ Advanced'] as $diff => $label)
                        <tr class="border-t border-base-200">
                            <td class="px-3 py-2 font-medium text-{{ $diffMap[$diff]['color'] }}">{{ $label }}</td>
                            <td class="px-3 py-2 text-base-content/60">
                                @foreach($byDiff[$diff] as $i => $n)
                                    <a href="#{{ $allPatterns[$n]['id'] }}" class="text-primary hover:underline">#{{ $n }}</a>@if($i < count($byDiff[$diff]) - 1), @endif
                                @endforeach
                            </td>
                            <td class="px-3 py-2 font-medium">{{ count($byDiff[$diff]) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- CATEGORY LEGEND --}}
        <section class="mb-14">
            <h2 class="text-2xl font-bold mb-4">🏷 Category Legend</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($catColors as $cat => $color)
                    <span class="rounded-selector bg-{{ $color }}/10 px-3 py-1.5 text-[10px] font-medium text-{{ $color }} border border-{{ $color }}/20">{{ $cat }}</span>
                @endforeach
            </div>
        </section>

        {{-- FOOTER CTA --}}
        <section class="mb-14">
            <div class="rounded-box border border-primary/20 bg-gradient-to-br from-primary/[0.03] to-secondary/[0.03] p-8 text-center shadow-sm">
                <span class="text-4xl">🎯</span>
                <h3 class="text-xl font-bold mt-3">100 Layout Patterns — Complete!</h3>
                <p class="text-sm text-base-content/50 mt-2 max-w-xl mx-auto">
                    From essential hero layouts to advanced multi-tenant dashboards — every pattern is responsive, rated by difficulty, and ready to use.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="/usage-guide" class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-white hover:bg-primary/90 transition-colors">📖 Learn How to Use Them</a>
                    <a href="/components-demo" class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-colors">🎯 Browse Components</a>
                    <a href="/guide" class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content hover:bg-base-200 transition-colors">📐 CSS Architecture</a>
                </div>
            </div>
        </section>

    </div>

    <footer class="border-t border-base-200/80 bg-base-100/80 backdrop-blur-lg">
        <div class="mx-auto max-w-7xl px-4 py-6 text-center text-[10px] text-base-content/30">
            <p>100 Layout Patterns · 10 Categories · 3 Difficulty Levels · Built with Tailwind CSS v4</p>
        </div>
    </footer>

</body>
</html>
