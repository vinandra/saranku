<header class="sticky top-0 z-20 border-b border-slate-200 bg-white/80 backdrop-blur">
    <div class="flex items-center justify-between px-4 py-4 md:px-8">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = true"
                class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
            <div class="flex items-center gap-3">

                <button
                    class="hidden md:inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500"
                    @click="sidebarCollapsed = !sidebarCollapsed">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="h-4 w-4 transition"
                        :class="sidebarCollapsed ? 'rotate-180' : ''">
                        <path d="m11 17-5-5 5-5"></path>
                        <path d="m18 17-5-5 5-5"></path>
                    </svg>
                </button>
                <div>
                    <p class="text-xs text-slate-500">Dashboard</p>
                    <h1 class="text-lg font-semibold">Overview</h1>
                </div>
            </div>
        </div>
        <div class="relative flex items-center gap-3">
            <button
                class="relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200"
                @click="bellOpen = !bellOpen">
                <i data-lucide="bell" class="h-5 w-5"></i>
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500"></span>
            </button>
            <div x-show="bellOpen" x-transition @click.away="bellOpen = false"
                class="absolute right-0 top-12 w-72 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold">Notifications</p>
                    <button class="text-xs text-slate-500" @click="bellOpen = false">Close</button>
                </div>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start gap-3 rounded-lg bg-slate-50 px-3 py-2">
                        <i data-lucide="sparkles" class="mt-0.5 h-4 w-4 text-slate-600"></i>
                        <div>
                            <p class="font-medium">New feature released</p>
                            <p class="text-xs text-slate-500">Just now</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-lg px-3 py-2">
                        <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 text-rose-500"></i>
                        <div>
                            <p class="font-medium">Server alert</p>
                            <p class="text-xs text-slate-500">15 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-lg px-3 py-2">
                        <i data-lucide="message-square" class="mt-0.5 h-4 w-4 text-blue-500"></i>
                        <div>
                            <p class="font-medium">New comment</p>
                            <p class="text-xs text-slate-500">1 hour ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
