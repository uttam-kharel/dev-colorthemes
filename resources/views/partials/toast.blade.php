{{-- 
  🧩 Global Toast Container (Alpine.js)
  Uses Alpine.store('app').toasts reactive array from app.js.
  Call with: $store.app.addToast('Your message', 'primary') 
  Types: neutral (default), success, error, warning, info, primary
--}}
<div id="toast-alpine" 
     x-data 
     class="fixed bottom-6 left-1/2 z-[999] -translate-x-1/2 flex flex-col items-center gap-2 pointer-events-none">
    <template x-for="toast in $store.app.toasts" :key="toast.id">
        <div x-show="toast" 
             x-transition:enter="animate-slide-up"
             x-transition:leave="animate-fade-out"
             @click="$store.app.removeToast(toast.id)"
             class="pointer-events-auto cursor-pointer rounded-selector px-5 py-2.5 text-xs font-medium shadow-lg"
             :class="{
                 'bg-neutral text-neutral-content': toast.type === 'neutral',
                 'bg-primary text-primary-content': toast.type === 'primary',
                 'bg-success text-success-content': toast.type === 'success',
                 'bg-error text-error-content': toast.type === 'error',
                 'bg-warning text-warning-content': toast.type === 'warning',
                 'bg-info text-info-content': toast.type === 'info'
             }"
             x-text="toast.message">
        </div>
    </template>
</div>
