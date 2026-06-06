@props(['icon' => 'users', 'label' => '', 'defaultOpen' => true, 'active' => false])

<div x-data="{ open: @json($defaultOpen) }">
    <button type="button" @click="open = !open; $nextTick(() => window.renderLucide?.())"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left transition {{ $active ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-100' }}"
        :class="sidebarCollapsed ? 'justify-center px-0' : ''">
        <i data-lucide="{{ $icon }}"
            class="h-4 w-4 shrink-0 {{ $active ? 'text-slate-700' : 'text-slate-500' }}"></i>
        <span class="flex-1 truncate" x-show="!sidebarCollapsed">{{ $label }}</span>
        <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200"
            :class="open ? 'rotate-0' : '-rotate-90'" x-show="!sidebarCollapsed"></i>
    </button>

    <div x-show="open && !sidebarCollapsed" x-cloak class="mt-1">
        <div class="ml-5 space-y-0.5 border-l border-slate-200 pl-3">
            {{ $slot }}
        </div>
    </div>
</div>
