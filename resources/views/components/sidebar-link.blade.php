@props(['active' => false, 'href', 'icon'])

<a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ $active ? 'bg-blue-200 text-blue-600' : 'text-slate-600 hover:bg-slate-100' }}"
    :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="{{ $href }}">
    <i data-lucide="{{ $icon }}" class="h-4 w-4 {{ $active ? 'text-blue-600' : 'text-slate-500' }}"></i>
    <span x-show="!sidebarCollapsed">{{ $slot }}</span>
</a>
