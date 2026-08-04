<div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/40 md:hidden"
    @click="sidebarOpen = false"></div>
<aside x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-white p-6 md:hidden"
    @click.away="sidebarOpen = false">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <img src="{{ asset('img/icon/UdinusLogo-icon.png') }}" alt="Logo Universitas Dian Nuswantoro"
                class="h-10 w-10 shrink-0 object-contain">
            <div>
                <p class="text-sm text-slate-500">Saranku</p>
                <p class="text-base font-semibold">Platform</p>
            </div>
        </div>
        <button class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200"
            @click="sidebarOpen = false">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>
    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_ADMIN)
        <nav class="mt-8 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('admin/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('admin.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                Dashboard
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('admin/daftarSaran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('admin.daftarSaran.index') }}">
                <i data-lucide="ListChecks"
                    class="h-4 w-4 {{ request()->is('admin/daftarSaran*') ? 'text-white' : 'text-slate-500' }}"></i>
                Kelola Saran
            </a>
            <x-dashboard.sidebar-dropdown icon="users" label="Manajemen Pegawai" :default-open="true"
                :active="request()->is('admin/akunManajemen*')">
                <x-dashboard.sidebar-sublink href="#" :active="request()->is('admin/akunManajemen/pegawai*')">
                    Daftar Pegawai
                </x-dashboard.sidebar-sublink>
                <x-dashboard.sidebar-sublink href="#" :active="request()->is('admin/akunManajemen/akun*')">
                    Kelola Akun
                </x-dashboard.sidebar-sublink>
            </x-dashboard.sidebar-dropdown>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_STAFF)
        <nav class="mt-8 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('staff/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('staff.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('staff/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                Dashboard
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('staff/kelolaSaran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('staff.kelolaSaran.index') }}">
                <i data-lucide="ListChecks"
                    class="h-4 w-4 {{ request()->is('staff/kelolaSaran*') ? 'text-white' : 'text-slate-500' }}"></i>
                Kelola Saran
            </a>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_USER)
        <nav class="mt-8 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('user/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('user.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('user/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                Dashboard
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('user/saran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                href="{{ route('user.saran.index') }}">
                <i data-lucide="pencil-line"
                    class="h-4 w-4 {{ request()->is('user/saran*') ? 'text-white' : 'text-slate-500' }}"></i>
                Saran
            </a>
        </nav>
    @endif
    <div
        class="sticky bottom-4 mt-6 rounded-2xl border border-slate-200 bg-white/95 p-2 text-sm text-slate-500 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur">
        <div class="relative">
            <button class="flex w-full items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-left hover:bg-slate-100"
                @click="profileOpen = !profileOpen">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold">
                    {{ $accountInitials }}
                </div>
                <div class="flex-1">
                    <p class="font-medium text-slate-700">
                        {{ auth()->user()->nama }}
                    </p>
                </div>
                <i data-lucide="chevron-up" class="h-4 w-4 text-slate-500" :class="profileOpen ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="profileOpen" x-transition @click.away="profileOpen = false"
                class="absolute bottom-14 left-0 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-lg">
                <div class="rounded-xl bg-slate-50 px-3 py-2">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <a class="mt-2 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50"
                    href="#">
                    <i data-lucide="settings" class="h-4 w-4"></i>
                    Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
