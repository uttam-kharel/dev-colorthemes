// ==========================================================================
//   📱 MOBILE SIDEBAR — slide-in navigation
//   ==========================================================================
//   Works with data-toggle-mobile-menu and data-close-mobile-menu attributes.
//   Add class="is-open" to the overlay & panel to show the sidebar.
//   Manages aria-expanded on toggle buttons for accessibility.
//   Manages focus: moves into panel on open, returns to toggle on close.
//   ==========================================================================

document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('mobile-sidebar-overlay');
    const panel = document.getElementById('mobile-sidebar-panel');
    const toggleBtns = document.querySelectorAll('[data-toggle-mobile-menu]');
    const closeBtns = document.querySelectorAll('[data-close-mobile-menu]');
    const body = document.body;
    let lastToggleBtn = null;

    if (!overlay || !panel) return;

    const firstFocusable = panel.querySelector(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );

    function open() {
        overlay.classList.add('is-open');
        panel.classList.add('is-open');
        body.style.overflow = 'hidden';

        toggleBtns.forEach(function (btn) {
            btn.setAttribute('aria-expanded', 'true');
        });

        // Move focus into the panel
        if (firstFocusable) {
            firstFocusable.focus();
        }
    }

    function close() {
        overlay.classList.remove('is-open');
        panel.classList.remove('is-open');
        body.style.overflow = '';

        toggleBtns.forEach(function (btn) {
            btn.setAttribute('aria-expanded', 'false');
        });

        // Return focus to the button that opened the sidebar
        if (lastToggleBtn) {
            lastToggleBtn.focus();
        }
    }

    // Toggle buttons (e.g., hamburger icon)
    toggleBtns.forEach(function (btn) {
        btn.setAttribute('aria-expanded', 'false');
        btn.addEventListener('click', function () {
            lastToggleBtn = this;
            open();
        });
    });

    // Close buttons (e.g., X icon, overlay backdrop)
    closeBtns.forEach(function (btn) {
        btn.addEventListener('click', close);
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && panel.classList.contains('is-open')) {
            close();
        }
    });
});
