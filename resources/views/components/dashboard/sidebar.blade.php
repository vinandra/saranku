<aside class="hidden min-h-screen flex-col border-r border-slate-200 bg-white transition-all md:flex"
    :class="sidebarCollapsed ? 'w-20 px-3 py-6' : 'w-64 p-6'">
    <div class="flex items-center gap-2">
        <div class="flex items-center gap-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                <i data-lucide="Navigation" class="h-5 w-5"></i>
            </div>
            <div x-show="!sidebarCollapsed">
                <p class="text-sm text-slate-500">Saranku</p>
                <p class="text-base font-semibold">Platform</p>
            </div>
        </div>
    </div>

    @if (auth()->check() && auth()->user()->role === 'admin')
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('admin/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="{{ route('admin.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('admin/daftarSaran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="{{ route('admin.daftarSaran.index') }}">
                <i data-lucide="ListChecks"
                    class="h-4 w-4 {{ request()->is('admin/daftarSaran*') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Daftar Saran</span>
            </a>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role === 'mahasiswa')
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('mahasiswa/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="{{ route('mahasiswa.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('mahasiswa/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is('mahasiswa/saran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="{{ route('mahasiswa.saran.index') }}">
                <i data-lucide="pencil-line"
                    class="h-4 w-4 {{ request()->is('mahasiswa/saran*') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Saran</span>
            </a>
        </nav>
    @endif

    @if (auth()->check() && auth()->user()->role === 'staff')
        <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is(optional(auth()->user()->staff)->jenis_staff . '/dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                href="{{ route(optional(auth()->user()->staff)->jenis_staff . '.dashboard') }}">
                <i data-lucide="layout-dashboard"
                    class="h-4 w-4 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->is(optional(auth()->user()->staff)->jenis_staff . '/daftarSaran*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                href="{{ route(optional(auth()->user()->staff)->jenis_staff . '.daftarSaran.index') }}">
                <i data-lucide="ListChecks"
                    class="h-4 w-4 {{ request()->is('admin/dashboard') ? 'text-white' : 'text-slate-500' }}"></i>
                <span x-show="!sidebarCollapsed">Daftar Saran</span>
            </a>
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
