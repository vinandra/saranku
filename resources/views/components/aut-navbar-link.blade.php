<nav class="p-1 flex items-center justify-center rounded-full shadow-md bg-slate-100 gap-x-0.5 w-fit mx-auto">
    <x-aut-href href="{{ route('register') }}" :active="request()->routeIs('register')">Mahasiswa</x-aut-href>
    <x-aut-href href="{{ route('register.staff') }}" :active="request()->routeIs('register.staff')">Staff</x-aut-href>
    <x-aut-href href="{{ route('register.wali') }}" :active="request()->routeIs('register.wali')">Wali</x-aut-href>
    <x-aut-href href="{{ route('register.tamu') }}" :active="request()->routeIs('register.tamu')">Tamu</x-aut-href>
</nav>
