<x-layouts.app title="kelola Saran">
    @php
        $statusLabels = [
            'new' => 'Baru',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
        ];
    @endphp

    <div class="space-y-6">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <span>kelola Saran</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Daftar Saran</h1>
            <p class="text-sm text-slate-500">
                Kelola saran mahasiswa yang terkait dengan departemen Anda
            </p>
        </div>

        <div class="space-y-4">
            @forelse ($saran as $item)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 space-y-2">
                            <p class="text-sm font-medium text-slate-900">
                                {{ $item->content }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-medium text-white">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    {{ $statusLabels[$item->status] ?? $item->status }}
                                </span>
                                @if ($item->klasifikasiTerbaru)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-700 ring-1 ring-amber-100">
                                        <i data-lucide="tag" class="h-3 w-3"></i>
                                        {{ $item->klasifikasiTerbaru->label ?? '-' }}
                                    </span>
                                @endif
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 ring-1 ring-slate-200">
                                    <i data-lucide="building-2" class="h-3 w-3"></i>
                                    {{ $item->departemen?->nama ?? '-' }}
                                </span>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-600">
                                    <i data-lucide="smile-plus" class="h-3 w-3"></i>
                                    {{ $item->klasifikasiTerbaru?->sentimen ?? '-' }}
                                </span>
                                @if ($item->photo_proof)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                                        <i data-lucide="image" class="h-3 w-3"></i>
                                        Ada foto bukti
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
                                <span>
                                    Dari:
                                    {{ $item->user?->nama ?? 'Anonim' }}
                                    ({{ $item->user?->email ?? '-' }})
                                </span>
                                <span>·</span>
                                <span>Diterima: {{ $item->created_at?->format('d/m/Y, H:i') }}</span>
                            </div>
                        </div>

                        <div class="flex w-full items-center justify-end gap-2 sm:w-auto">
                            <a href="{{ route('staff.kelolaSaran.show', $item) }}"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                                <span class="hidden sm:inline">Lihat &amp; tanggapi</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada saran masuk.
                </div>
            @endforelse
        </div>

        <div class="flex justify-end">
            {{ $saran->links() }}
        </div>
    </div>
</x-layouts.app>
