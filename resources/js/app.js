// ==========================================================================
//   🧩 LIS COMPONENT SYSTEM — JavaScript
//   Alpine.js for interactivity + Vanilla JS utilities
//   ==========================================================================

// ─── Alpine.js Setup ───────────────────────────────────
import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import persist from '@alpinejs/persist'
import intersect from '@alpinejs/intersect'

Alpine.plugin(collapse)
Alpine.plugin(persist)
Alpine.plugin(intersect)
window.Alpine = Alpine
Alpine.start()

// ─── Data Store ────────────────────────────────────────
document.addEventListener('alpine:init', () => {
    Alpine.store('app', {
        theme: Alpine.$persist('light').as('theme-class'),
        sidebarOpen: false,
        toasts: [],
        modal: null,

        toggleTheme() {
            const html = document.documentElement
            this.theme = this.theme === 'dark' ? 'light' : 'dark'
            if (this.theme === 'dark') { html.classList.add('dark') }
            else { html.classList.remove('dark') }
        },

        applyTheme(cls) {
            const html = document.documentElement
            html.className = cls || ''
            if (this.theme === 'dark' && !cls?.includes('dark')) {
                html.classList.add('dark')
            }
            localStorage.setItem('theme-class', html.className)
        },

        addToast(message, type = 'neutral') {
            const id = Date.now()
            this.toasts.push({ id, message, type })
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id)
            }, 3000)
        },

        removeToast(id) {
            this.toasts = this.toasts.filter(t => t.id !== id)
        },

        openModal(id) {
            this.modal = id
            document.body.style.overflow = 'hidden'
        },

        closeModal() {
            this.modal = null
            document.body.style.overflow = ''
        }
    })
})

// ─── Toast Container ──────────────────────────────────
const toastStyles = {
    neutral: 'bg-neutral text-neutral-content',
    success: 'bg-success text-success-content',
    error: 'bg-error text-error-content',
    warning: 'bg-warning text-warning-content',
    info: 'bg-info text-info-content',
    primary: 'bg-primary text-primary-content'
}

// ─── Vanilla JS: Mobile Sidebar ────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('mobile-sidebar-overlay')
    const panel = document.getElementById('mobile-sidebar-panel')
    const toggleBtns = document.querySelectorAll('[data-toggle-mobile-menu]')
    const closeBtns = document.querySelectorAll('[data-close-mobile-menu]')
    const body = document.body
    let lastToggleBtn = null

    if (!overlay || !panel) return

    const firstFocusable = panel.querySelector(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    )

    function open() {
        overlay.classList.add('is-open')
        panel.classList.add('is-open')
        body.style.overflow = 'hidden'
        toggleBtns.forEach(btn => btn.setAttribute('aria-expanded', 'true'))
        if (firstFocusable) firstFocusable.focus()
    }

    function close() {
        overlay.classList.remove('is-open')
        panel.classList.remove('is-open')
        body.style.overflow = ''
        toggleBtns.forEach(btn => btn.setAttribute('aria-expanded', 'false'))
        if (lastToggleBtn) lastToggleBtn.focus()
    }

    toggleBtns.forEach(btn => {
        btn.setAttribute('aria-expanded', 'false')
        btn.addEventListener('click', function () {
            lastToggleBtn = this
            open()
        })
    })

    closeBtns.forEach(btn => btn.addEventListener('click', close))

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && panel.classList.contains('is-open')) close()
    })
})

// ─── Global Theme Switcher ─────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Dark mode toggle buttons with data-dark-toggle
    document.querySelectorAll('[data-dark-toggle]').forEach(btn => {
        btn.addEventListener('click', function () {
            const html = document.documentElement
            html.classList.toggle('dark')
            localStorage.setItem('theme-class', html.className)
        })
    })

    // Theme select with data-theme-select
    document.querySelectorAll('[data-theme-select]').forEach(select => {
        select.addEventListener('change', function () {
            const html = document.documentElement
            html.className = this.value || ''
            const isDark = localStorage.getItem('theme-class')?.includes('dark')
            if (isDark && !this.value.includes('dark')) html.classList.add('dark')
            localStorage.setItem('theme-class', html.className)
        })
    })
})

// ─── Dropdown Toggle (data-dropdown-toggle) ────────────
document.addEventListener('click', function (e) {
    const toggle = e.target.closest('[data-dropdown-toggle]')
    if (toggle) {
        e.preventDefault()
        const target = document.querySelector(toggle.dataset.dropdownToggle)
        if (target) {
            const isOpen = target.classList.contains('open')
            document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'))
            if (!isOpen) target.classList.add('open')
        }
    }
    // Close dropdowns on outside click
    if (!e.target.closest('.dropdown-menu') && !e.target.closest('[data-dropdown-toggle]')) {
        document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'))
    }
})

// ─── Accordion (data-accordion) ────────────────────────
document.addEventListener('click', function (e) {
    const trigger = e.target.closest('[data-accordion-trigger]')
    if (trigger) {
        const content = trigger.nextElementSibling
        if (content && content.dataset.accordionContent !== undefined) {
            const parent = trigger.closest('[data-accordion]')
            if (parent?.dataset.accordionMode !== 'multiple') {
                parent.querySelectorAll('[data-accordion-content].open').forEach(el => {
                    if (el !== content) {
                        el.classList.remove('open')
                        el.style.maxHeight = '0'
                        const icon = el.parentElement.querySelector('[data-accordion-icon]')
                        if (icon) icon.style.transform = ''
                    }
                })
            }
            const isOpen = content.classList.contains('open')
            content.classList.toggle('open')
            content.style.maxHeight = isOpen ? '0' : content.scrollHeight + 'px'
            const icon = trigger.querySelector('[data-accordion-icon]')
            if (icon) icon.style.transform = isOpen ? '' : 'rotate(180deg)'
        }
    }
})

// ─── Tabs (data-tabs) ─────────────────────────────────
document.addEventListener('click', function (e) {
    const tab = e.target.closest('[data-tab]')
    if (tab) {
        const container = tab.closest('[data-tabs]')
        if (container) {
            container.querySelectorAll('[data-tab]').forEach(t => {
                t.classList.remove('active')
            })
            tab.classList.add('active')
            const panelId = tab.dataset.tab
            container.querySelectorAll('[data-tab-panel]').forEach(p => {
                p.classList.remove('active')
                if (p.dataset.tabPanel === panelId) p.classList.add('active')
            })
        }
    }
})

// ─── Modal (data-modal) ────────────────────────────────
document.addEventListener('click', function (e) {
    const openBtn = e.target.closest('[data-modal-open]')
    if (openBtn) {
        const id = openBtn.dataset.modalOpen
        const modal = document.getElementById(id)
        if (modal) {
            modal.classList.add('open')
            document.body.style.overflow = 'hidden'
        }
    }
    const closeBtn = e.target.closest('[data-modal-close]')
    if (closeBtn) {
        const modal = closeBtn.closest('[data-modal]')
        if (modal) {
            modal.classList.remove('open')
            document.body.style.overflow = ''
        }
    }
    // Click backdrop to close
    const modal = e.target.closest('[data-modal]')
    if (modal && e.target === modal) {
        modal.classList.remove('open')
        document.body.style.overflow = ''
    }
})

// ─── Copy to Clipboard (data-copy) ─────────────────────
document.addEventListener('click', function (e) {
    const copyBtn = e.target.closest('[data-copy]')
    if (copyBtn) {
        const target = copyBtn.dataset.copy
        const text = target
            ? document.querySelector(target)?.textContent || target
            : copyBtn.textContent
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('toast-global')
            if (toast) {
                toast.textContent = '✓ Copied!'
                toast.style.display = 'block'
                setTimeout(() => { toast.style.display = 'none' }, 2000)
            }
        })
    }
})

// ─── File Upload Preview (data-upload-preview) ─────────
document.addEventListener('change', function (e) {
    const input = e.target.closest('[data-upload-preview]')
    if (input && input.files?.length) {
        const preview = document.querySelector(input.dataset.uploadPreview)
        if (preview) {
            preview.innerHTML = ''
            Array.from(input.files).slice(0, 5).forEach(file => {
                const div = document.createElement('div')
                div.className = 'flex items-center gap-3 rounded-field border border-base-200 bg-base-100 px-4 py-3 text-xs'
                div.innerHTML = `
                    <span class="text-lg">📄</span>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium truncate">${file.name}</p>
                        <p class="text-base-content/40">${(file.size / 1024).toFixed(1)} KB</p>
                    </div>
                    <button type="button" class="text-base-content/30 hover:text-error">&times;</button>
                `
                preview.appendChild(div)
            })
        }
    }
})

// ─── Scroll Reveal (data-reveal) ───────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const revealElements = document.querySelectorAll('[data-reveal]')
    if (revealElements.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed')
                    observer.unobserve(entry.target)
                }
            })
        }, { threshold: 0.1 })
        revealElements.forEach(el => {
            el.style.opacity = '0'
            el.style.transform = 'translateY(1rem)'
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease'
            observer.observe(el)
        })
        // Add revealed class style
        const style = document.createElement('style')
        style.textContent = '.revealed { opacity: 1 !important; transform: translateY(0) !important; }'
        document.head.appendChild(style)
    }
})

// ─── Counter Animation (data-counter) ──────────────────
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-counter]').forEach(el => {
        const target = parseInt(el.dataset.counter) || 0
        const duration = parseInt(el.dataset.counterDuration) || 1500
        const suffix = el.dataset.counterSuffix || ''
        let current = 0
        const step = Math.ceil(target / (duration / 16))
        const timer = setInterval(() => {
            current += step
            if (current >= target) {
                current = target
                clearInterval(timer)
            }
            el.textContent = current.toLocaleString() + suffix
        }, 16)
    })
})

// ─── Range Value Display (data-range-display) ──────────
document.addEventListener('input', function (e) {
    if (e.target.matches('[data-range-display]')) {
        const display = document.querySelector(e.target.dataset.rangeDisplay)
        if (display) display.textContent = e.target.value
    }
})

// ─── Live Clock (data-clock) ───────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const clocks = document.querySelectorAll('[data-clock]')
    if (clocks.length) {
        function updateClock() {
            const now = new Date()
            const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
            clocks.forEach(el => { el.textContent = time })
        }
        updateClock()
        setInterval(updateClock, 1000)
    }
})

// ─── Progress Bar Animation (data-progress) ────────────
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-progress]').forEach(el => {
        const value = Math.min(Math.max(parseInt(el.dataset.progress) || 0, 0), 100)
        setTimeout(() => {
            el.style.width = value + '%'
        }, 300)
    })
})

// ─── Tooltip Initialization ───────────────────────────
// Tooltips work via CSS .tooltip classes; no JS needed

// ─── Chart.js Initialization ───────────────────────────
import { Chart, registerables } from 'chart.js'
Chart.register(...registerables)

// ─── Console Greeting ─────────────────────────────────
console.log('%c🧩 Lis Component System v3.0', 'font-size:1.5rem;font-weight:bold;color:oklch(62% 0.20 48)')
console.log('%c50+ CSS components · Alpine.js · 200+ themes · Chart.js', 'font-size:0.875rem;color:oklch(52% 0.19 275)')
