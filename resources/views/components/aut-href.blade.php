@props(['active' => false, 'href'])

<a href="{{ $href }}"
    class="px-4 py-2 rounded-full {{ $active ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-900 hover:bg-slate-200' }}">{{ $slot }}</a>
