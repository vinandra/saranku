@php
    $stats = $stats ?? ['total' => 0, 'baru' => 0, 'processing' => 0, 'completed' => 0];
    $chartLabels = $chartLabels ?? [];
    $chartValues = $chartValues ?? [];
    $recentSaran = $recentSaran ?? [];
@endphp

<div class="space-y-6 pb-36">
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <span>Dashboard</span>
            <span>›</span>
            <span>Overview</span>
        </div>
        <h1 class="text-2xl font-semibold text-slate-900">Overview</h1>
        <p class="text-sm text-slate-500">
            Selamat datang, {{ auth()->user()->role->name }} {{ auth()->user()->nama }}
        </p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-600">Total Saran</p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-slate-700">
                    <i data-lucide="trending-up" class="h-3 w-3"></i>
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($stats['total']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Total saran yang telah diterima dan disimpan</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-600">Total Saran Baru</p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-slate-700">
                    <i data-lucide="forward" class="h-3 w-3"></i>
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold tracking-tight text-blue-500">{{ number_format($stats['baru']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Status new dan read</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-600">Saran Diproses</p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-slate-700">
                    <i data-lucide="package-search" class="h-3 w-3"></i>
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold tracking-tight text-yellow-500">{{ number_format($stats['processing']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Status processing</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-slate-600">Saran Selesai</p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-slate-700">
                    <i data-lucide="check-circle" class="h-3 w-3"></i>
                </span>
            </div>
            <p class="mt-3 text-2xl font-semibold tracking-tight text-green-500">{{ number_format($stats['completed']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Status completed</p>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-base font-semibold text-slate-900">Grafik Saran per Departemen</p>
                    <p class="text-sm text-slate-500">Jumlah saran berdasarkan departemen</p>
                </div>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium text-slate-700">
                    <i data-lucide="chart-line" class="h-3 w-3"></i>
                </span>
            </div>
            <div class="mt-6 h-72">
                <canvas id="saranDepartemenChart"></canvas>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-base font-semibold text-slate-900">Saran Terbaru</p>
            <p class="text-sm text-slate-500">5 saran terakhir dari mahasiswa dan pegawai</p>

            <ul class="mt-6 space-y-5">
                @forelse ($recentSaran as $item)
                    <li class="flex items-start gap-3">
                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold text-slate-600">
                            {{ $item['initial'] }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">{{ $item['title'] }}</p>
                            <p class="text-xs leading-relaxed text-slate-500">{{ $item['content'] }}</p>
                        </div>
                    </li>
                @empty
                    <li class="rounded-lg border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">
                        Belum ada saran.
                    </li>
                @endforelse
            </ul>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('saranDepartemenChart');
        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const labels = @json($chartLabels);
        const values = @json($chartValues);

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Jumlah Saran',
                    data: values,
                    backgroundColor: '#0754A5',
                    borderRadius: 6,
                    maxBarThickness: 48,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: '#f1f5f9',
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });

        if (window.lucide) {
            window.lucide.createIcons();
        }
    });
</script>
