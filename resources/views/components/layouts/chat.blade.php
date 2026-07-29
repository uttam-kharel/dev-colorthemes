@props([
    'contactListClass' => '',
    'conversationClass' => '',
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'layout-chat ' . $class]) }}
     x-data="{ selectedContact: null, showContacts: true, isDesktop: window.matchMedia('(min-width: 768px)').matches }"
     x-init="window.matchMedia('(min-width: 768px)').addEventListener('change', e => isDesktop = e.matches); showContacts = isDesktop">
    {{-- Contact List --}}
    <div class="{{ $contactListClass ?: 'bg-base-200/50 border-r border-base-200 overflow-y-auto' }}"
         x-show="showContacts || isDesktop"
         x-transition:enter="transition-transform duration-200"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         :class="{'fixed inset-y-0 left-0 z-40 w-64 md:relative md:w-auto': !isDesktop}">
        <div class="p-3 space-y-1">
            {{ $contacts ?? '' }}
        </div>
    </div>
    {{-- Conversation --}}
    <div class="flex flex-col {{ $conversationClass ?: 'bg-base-100' }}">
        <div class="p-3 border-b border-base-200 flex items-center gap-2">
            <button @click="showContacts = !showContacts" class="md:hidden flex h-7 w-7 items-center justify-center rounded-field hover:bg-base-200 transition-colors">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="text-xs font-semibold">{{ $header ?? 'Conversation' }}</span>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            {{ $messages ?? $slot }}
        </div>
        <div class="p-3 border-t border-base-200">
            {{ $input ?? '' }}
        </div>
    </div>
</div>
