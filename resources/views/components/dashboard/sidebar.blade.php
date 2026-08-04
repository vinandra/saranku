<aside class="hidden min-h-screen flex-col border-r border-slate-200 bg-white transition-all md:flex"
    :class="sidebarCollapsed ? 'w-20 px-3 py-6' : 'w-64 p-6'">
    <div class="flex items-center gap-2">
        <div class="flex items-center gap-2">
            <img src="{{ asset('img/icon/UdinusLogo-icon.png') }}" alt="Logo Universitas Dian Nuswantoro"
                class="h-10 w-10 shrink-0 object-contain">
            <div x-show="!sidebarCollapsed">
                <p class="text-sm text-slate-500">Saranku</p>
                <p class="text-base font-semibold">Platform</p>
            </div>
        </div>
    </div>

    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_ADMIN)
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <x-sidebar-link href="{{ route('admin.dashboard') }}" icon="layout-dashboard"
                active="{{ request()->is('admin/dashboard') }}">Dashboard</x-sidebar-link>
            <x-sidebar-link href="{{ route('admin.daftarSaran.index') }}" icon="ListChecks"
                active="{{ request()->is('admin/daftarSaran*') }}">Kelola Saran</x-sidebar-link>
            <x-dashboard.sidebar-dropdown icon="users" label="Manajemen Akun" :default-open="true" :active="request()->is('admin/akunManajemen*')">
                <x-dashboard.sidebar-sublink href="{{ route('admin.manajemenPegawai.index') }}" :active="request()->is('admin/akunManajemen/akun*')">
                    Akun Pegawai
                </x-dashboard.sidebar-sublink>
                <x-dashboard.sidebar-sublink href="{{ route('admin.manajemenMahasiswa.index') }}" :active="request()->is('admin/akunManajemen/akun*')">
                    Akun Mahasiswa
                </x-dashboard.sidebar-sublink>
            </x-dashboard.sidebar-dropdown>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_STAFF)
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <x-sidebar-link href="{{ route('staff.dashboard') }}" icon="layout-dashboard"
                active="{{ request()->is('staff/dashboard') }}">Dashboard</x-sidebar-link>
            <x-sidebar-link href="{{ route('staff.kelolaSaran.index') }}" icon="ListChecks"
                active="{{ request()->is('staff/kelolaSaran*') }}">Kelola Saran</x-sidebar-link>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role_id === \App\Models\Role::ROLE_USER)
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <x-sidebar-link href="{{ route('user.dashboard') }}" icon="layout-dashboard"
                active="{{ request()->is('user/dashboard') }}">Dashboard</x-sidebar-link>
            <x-sidebar-link href="{{ route('user.saran.index') }}" icon="pencil-line"
                active="{{ request()->is('user/saran*') }}">Saran</x-sidebar-link>
        </nav>
    @endif


    <div
        class="sticky bottom-4 mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white/95 p-2 text-sm text-slate-500 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur">
        <div class="relative">
            <button class="flex w-full items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-left hover:bg-slate-100"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" @click="profileOpen = !profileOpen">
                @php
                    $accountName = trim(auth()->user()->nama ?? '');
                    $accountParts = preg_split('/\s+/', $accountName, -1, PREG_SPLIT_NO_EMPTY);
                    $accountInitials = '';
                    if (!empty($accountParts)) {
                        $accountInitials = mb_substr($accountParts[0], 0, 1);
                        if (count($accountParts) > 1) {
                            $accountInitials .= mb_substr($accountParts[1], 0, 1);
                        }
                    }
                @endphp
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold">
                    {{ $accountInitials }}
                </div>
                <div class="flex-1" x-show="!sidebarCollapsed">
                    <p class="font-medium text-slate-700">
                        {{ auth()->user()->nama }}
                    </p>
                </div>
                <i data-lucide="chevron-up" class="h-4 w-4 text-slate-500" :class="profileOpen ? 'rotate-180' : ''"
                    x-show="!sidebarCollapsed"></i>
            </button>
            <div x-show="profileOpen" x-transition @click.away="profileOpen = false"
                class="absolute bottom-14 left-0 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-lg"
                :class="sidebarCollapsed ? 'left-full ml-2 w-60' : ''">
                <div class="rounded-xl bg-slate-50 px-3 py-2">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                </div>
                <a class="mt-2 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50"
                    href="#">
                    <i data-lucide="settings" class="h-4 w-4"></i>
                    Settings
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
@include('components.dashboard.mobileSidebar')
