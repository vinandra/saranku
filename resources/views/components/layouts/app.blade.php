<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon/UdinusLogo-icon.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Dashboard' }}</title>
    <x-meta.open-graph :title="($title ?? 'Dashboard') . ' | SaranDinus'"
        description="Dashboard SaranDinus — fasilitas saran dan keluhan kampus Universitas Dian Nuswantoro." />
    @vite(['resources/css/app.css', 'resources/js/alpine.js', 'resources/js/lucide.js'])
</head>

<body class="bg-slate-100 text-slate-900">
    <x-preloader />

    <div id="app" x-data="dashboard()" class="min-h-screen">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            @include('components.dashboard.sidebar')

            <div class="flex-1">
                <!-- Topbar -->
                @include('components.dashboard.navbar')

                <main class="px-4 pb-10 pt-6 md:px-8">
                    <!-- Hero cards -->
                    {{ $slot }}
                    {{-- <div>
                        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-500">Active Users</p>
                                        <h3 class="text-2xl font-semibold">12,480</h3>
                                    </div>
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                        <i data-lucide="users" class="h-5 w-5"></i>
                                    </div>
                                </div>
                                <p class="mt-4 text-xs text-emerald-600">+12% from last week</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-500">Revenue</p>
                                        <h3 class="text-2xl font-semibold">$94,200</h3>
                                    </div>
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                        <i data-lucide="dollar-sign" class="h-5 w-5"></i>
                                    </div>
                                </div>
                                <p class="mt-4 text-xs text-emerald-600">+8.4% from last week</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-500">Conversion</p>
                                        <h3 class="text-2xl font-semibold">4.6%</h3>
                                    </div>
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                        <i data-lucide="trending-up" class="h-5 w-5"></i>
                                    </div>
                                </div>
                                <p class="mt-4 text-xs text-emerald-600">+1.2% from last week</p>
                            </div>
                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-500">Tickets</p>
                                        <h3 class="text-2xl font-semibold">128</h3>
                                    </div>
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                                        <i data-lucide="life-buoy" class="h-5 w-5"></i>
                                    </div>
                                </div>
                                <p class="mt-4 text-xs text-rose-500">-3% from last week</p>
                            </div>
                        </section>

                        <!-- Insights + Tasks -->
                        <section class="mt-6 grid gap-4 lg:grid-cols-3">
                            <div class="rounded-2xl bg-white p-5 shadow-sm lg:col-span-2">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold">Weekly Performance</h3>
                                        <p class="text-xs text-slate-500">Realtime update summary</p>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Live
                                    </div>
                                </div>
                                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                                        <p class="text-xs text-slate-500">Uptime</p>
                                        <p class="text-lg font-semibold">99.9%</p>
                                        <p class="text-xs text-emerald-600">Stable</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                                        <p class="text-xs text-slate-500">Avg. response</p>
                                        <p class="text-lg font-semibold">320ms</p>
                                        <p class="text-xs text-emerald-600">Improving</p>
                                    </div>
                                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                                        <p class="text-xs text-slate-500">Error rate</p>
                                        <p class="text-lg font-semibold">0.02%</p>
                                        <p class="text-xs text-emerald-600">Low</p>
                                    </div>
                                </div>
                                <div class="mt-6 h-40 rounded-xl border border-dashed border-slate-200 bg-slate-50">
                                </div>
                            </div>

                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold">Quick Tasks</h3>
                                    <span
                                        class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-500">Today</span>
                                </div>
                                <div class="mt-5 space-y-4 text-sm">
                                    <label class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2">
                                        <input type="checkbox"
                                            class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900" />
                                        Update onboarding flow
                                    </label>
                                    <label class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2">
                                        <input type="checkbox"
                                            class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900" />
                                        Review weekly metrics
                                    </label>
                                    <label class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2">
                                        <input type="checkbox"
                                            class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900" />
                                        Prepare stakeholder report
                                    </label>
                                </div>
                                <button
                                    class="mt-6 w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                                    Create new task
                                </button>
                            </div>
                        </section>

                        <!-- Table + Activity -->
                        <section class="mt-6 grid gap-4 lg:grid-cols-3">
                            <div class="rounded-2xl bg-white p-5 shadow-sm lg:col-span-2">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold">Recent Transactions</h3>
                                    <button class="text-sm text-slate-500">View all</button>
                                </div>
                                <div class="mt-4 overflow-x-auto">
                                    <table class="min-w-full text-sm">
                                        <thead class="text-left text-xs uppercase text-slate-400">
                                            <tr>
                                                <th class="py-2">Customer</th>
                                                <th class="py-2">Status</th>
                                                <th class="py-2">Amount</th>
                                                <th class="py-2">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            <tr>
                                                <td class="py-3">Nabila D.</td>
                                                <td class="py-3">
                                                    <span
                                                        class="rounded-full bg-emerald-50 px-2 py-1 text-xs text-emerald-700">Paid</span>
                                                </td>
                                                <td class="py-3">$1,240</td>
                                                <td class="py-3 text-slate-500">Jan 12</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3">Budi P.</td>
                                                <td class="py-3">
                                                    <span
                                                        class="rounded-full bg-amber-50 px-2 py-1 text-xs text-amber-700">Pending</span>
                                                </td>
                                                <td class="py-3">$560</td>
                                                <td class="py-3 text-slate-500">Jan 13</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3">Laras T.</td>
                                                <td class="py-3">
                                                    <span
                                                        class="rounded-full bg-rose-50 px-2 py-1 text-xs text-rose-700">Refund</span>
                                                </td>
                                                <td class="py-3">$420</td>
                                                <td class="py-3 text-slate-500">Jan 14</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3">David R.</td>
                                                <td class="py-3">
                                                    <span
                                                        class="rounded-full bg-emerald-50 px-2 py-1 text-xs text-emerald-700">Paid</span>
                                                </td>
                                                <td class="py-3">$980</td>
                                                <td class="py-3 text-slate-500">Jan 15</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-white p-5 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold">Team Activity</h3>
                                    <button class="text-sm text-slate-500">View</button>
                                </div>
                                <div class="mt-5 space-y-4 text-sm">
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                                            <i data-lucide="check" class="h-4 w-4"></i>
                                        </span>
                                        <div>
                                            <p class="font-medium">Release v2.3 shipped</p>
                                            <p class="text-xs text-slate-500">24 minutes ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                            <i data-lucide="alert-triangle" class="h-4 w-4"></i>
                                        </span>
                                        <div>
                                            <p class="font-medium">Incident on API latency</p>
                                            <p class="text-xs text-slate-500">2 hours ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                            <i data-lucide="message-square" class="h-4 w-4"></i>
                                        </span>
                                        <div>
                                            <p class="font-medium">New comment in report</p>
                                            <p class="text-xs text-slate-500">4 hours ago</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1 flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-600">
                                            <i data-lucide="calendar" class="h-4 w-4"></i>
                                        </span>
                                        <div>
                                            <p class="font-medium">Planning meeting scheduled</p>
                                            <p class="text-xs text-slate-500">Tomorrow</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div> --}}
                </main>
            </div>
        </div>

        <!-- Mobile sidebar -->

    </div>

    @stack('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        const dashboard = () => ({
            sidebarOpen: false,
            sidebarCollapsed: false,
            bellOpen: false,
            profileOpen: false,
        });

        window.addEventListener("DOMContentLoaded", () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>

</html>
