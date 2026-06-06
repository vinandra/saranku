@props(['active' => false, 'href'])

<a href="{{ $href }}"
    class="block rounded-lg  py-2 pl-3 pr-2 text-sm transition {{ $active ? ' bg-blue-50 font-medium text-blue-600' : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
    {{ $slot }}
</a>
