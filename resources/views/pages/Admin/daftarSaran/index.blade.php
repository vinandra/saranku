<x-layouts.app title="Daftar Saran">
    @php
        $statusLabels = [
            'new' => 'Baru',
            'read' => 'Dibaca',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
        ];
    @endphp

    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-1">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <span>Daftar Saran</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Daftar Saran</h1>
            <p class="text-sm text-slate-500">
                Kelola semua saran yang masuk dari mahasiswa maupun anonim
            </p>
        </div>

        <form method="GET" action="{{ route('admin.daftarSaran.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="flex-1">
                <label for="departemen_id" class="sr-only">Filter departemen</label>
                <select id="departemen_id" name="departemen_id"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    <option value="">Semua departemen</option>
                    @foreach ($departemen as $dept)
                        <option value="{{ $dept->id }}" @selected((string) $departemenFilter === (string) $dept->id)>
                            {{ $dept->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                    Filter
                </button>
                @if ($departemenFilter)
                    <a href="{{ route('admin.daftarSaran.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="space-y-4">
            @forelse ($saran as $item)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 space-y-2">
                            <p class="text-sm font-medium text-slate-900">
                                {{ Str::limit($item->content, 120) }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span>
                                    Dari:
                                    {{ $item->user?->nama ?? 'Anonim' }}
                                    ({{ $item->user?->email ?? '-' }})
                                </span>
                                <span>·</span>
                                <span>Label: {{ $item->klasifikasiTerbaru?->label ?? '-' }}</span>
                                <span>·</span>
                                <span>Departemen: {{ $item->departemen?->nama ?? '-' }}</span>
                                <span>·</span>
                                <span>Status: {{ $statusLabels[$item->status] ?? $item->status }}</span>
                                <span>·</span>
                                <span>Sentimen: {{ $item->klasifikasiTerbaru?->sentimen ?? '-' }}</span>
                                @if ($item->photo_proof)
                                    <span>·</span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600">
                                        <i data-lucide="image" class="h-3 w-3"></i>
                                        Ada foto
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400">
                                Diterima: {{ $item->created_at?->format('d/m/Y, H:i') }}
                            </p>
                        </div>

                        <div class="flex w-full items-center justify-end sm:w-auto">
                            <a href="{{ route('admin.daftarSaran.edit', $item) }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                Edit Saran
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    @if ($departemenFilter)
                        Tidak ada saran untuk departemen yang dipilih.
                    @else
                        Belum ada saran masuk.
                    @endif
                </div>
            @endforelse
        </div>

        @if ($saran->hasPages())
            <div class="flex justify-end">
                {{ $saran->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
