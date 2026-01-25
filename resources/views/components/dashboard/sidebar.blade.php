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

    <nav class="mt-10 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
        <a class="flex items-center gap-3 rounded-lg bg-slate-900 px-3 py-2 text-white"
            :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="#">
            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
            <span x-show="!sidebarCollapsed">Dashboard</span>
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100"
            :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="#">
            <i data-lucide="users" class="h-4 w-4"></i>
            <span x-show="!sidebarCollapsed">Customers</span>
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100"
            :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="#">
            <i data-lucide="credit-card" class="h-4 w-4"></i>
            <span x-show="!sidebarCollapsed">Billing</span>
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100"
            :class="sidebarCollapsed ? 'justify-center px-0' : ''" href="#">
            <i data-lucide="bar-chart-3" class="h-4 w-4"></i>
            <span x-show="!sidebarCollapsed">Analytics</span>
        </a>
    </nav>

    <div
        class="sticky bottom-4 mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white/95 p-2 text-sm text-slate-500 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur">
        <div class="relative">
            <button class="flex w-full items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-left hover:bg-slate-100"
                :class="sidebarCollapsed ? 'justify-center px-0' : ''" @click="profileOpen = !profileOpen">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold">
                    VF
                </div>
                <div class="flex-1" x-show="!sidebarCollapsed">
                    <p class="font-medium text-slate-700">vinandra fitriansyah</p>
                    <p class="text-xs text-slate-500">andra@gmail.com</p>
                </div>
                <i data-lucide="chevron-up" class="h-4 w-4 text-slate-500" :class="profileOpen ? 'rotate-180' : ''"
                    x-show="!sidebarCollapsed"></i>
            </button>
            <div x-show="profileOpen" x-transition @click.away="profileOpen = false"
                class="absolute bottom-14 left-0 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-lg"
                :class="sidebarCollapsed ? 'left-full ml-2 w-52' : ''">
                <a class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50"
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

{{-- Mobile sidebar --}}
<div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/40 md:hidden"
    @click="sidebarOpen = false"></div>
<aside x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-white p-6 md:hidden"
    @click.away="sidebarOpen = false">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                <i data-lucide="sparkles" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-sm text-slate-500">Laravel Starter Kit</p>
                <p class="text-base font-semibold">Platform</p>
            </div>
        </div>
        <button class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200"
            @click="sidebarOpen = false">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>
    <nav class="mt-8 flex-1 space-y-2 overflow-y-auto pr-1 text-sm font-medium pb-28">
        <a class="flex items-center gap-3 rounded-lg bg-slate-900 px-3 py-2 text-white" href="#">
            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
            Dashboard
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100" href="#">
            <i data-lucide="users" class="h-4 w-4"></i>
            Customers
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100" href="#">
            <i data-lucide="credit-card" class="h-4 w-4"></i>
            Billing
        </a>
        <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-100" href="#">
            <i data-lucide="bar-chart-3" class="h-4 w-4"></i>
            Analytics
        </a>
    </nav>
    <div
        class="sticky bottom-4 mt-6 rounded-2xl border border-slate-200 bg-white/95 p-2 text-sm text-slate-500 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur">
        <div class="relative">
            <button class="flex w-full items-center gap-3 rounded-lg bg-slate-50 px-3 py-2 text-left hover:bg-slate-100"
                @click="profileOpen = !profileOpen">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold">
                    VF
                </div>
                <div class="flex-1">
                    <p class="font-medium text-slate-700">vinandra fitriansyah</p>
                    <p class="text-xs text-slate-500">andra@gmail.com</p>
                </div>
                <i data-lucide="chevron-up" class="h-4 w-4 text-slate-500" :class="profileOpen ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="profileOpen" x-transition @click.away="profileOpen = false"
                class="absolute bottom-14 left-0 w-full rounded-2xl border border-slate-200 bg-white p-2 shadow-lg">
                <a class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50"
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
