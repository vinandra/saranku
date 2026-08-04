<x-layouts.app title="Kelola Saran">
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
                <span>Kelola Saran</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Kelola Saran</h1>
            <p class="text-sm text-slate-500">
                Kelola saran mahasiswa yang terkait dengan departemen Anda
            </p>
        </div>

        <form method="GET" action="{{ route('staff.kelolaSaran.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="flex-1">
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    <option value="">Semua status</option>
                    <option value="new" @selected($statusFilter === 'new')>Baru</option>
                    <option value="processing" @selected($statusFilter === 'processing')>Sedang Diproses</option>
                    <option value="completed" @selected($statusFilter === 'completed')>Selesai</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                    Filter
                </button>
                @if ($statusFilter)
                    <a href="{{ route('staff.kelolaSaran.index') }}"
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
                                {{ $item->content }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium',
                                    'bg-slate-900 text-white' => $item->status === 'new',
                                    'bg-amber-50 text-amber-700 ring-1 ring-amber-100' => $item->status === 'processing',
                                    'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' => $item->status === 'completed',
                                ])>
                                    <span @class([
                                        'h-1.5 w-1.5 rounded-full',
                                        'bg-emerald-400' => $item->status === 'new',
                                        'bg-amber-400' => $item->status === 'processing',
                                        'bg-emerald-500' => $item->status === 'completed',
                                    ])></span>
                                    {{ $item->status_label }}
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
                                    {{ $item->departemen?->nama ?? 'Departemen Kampus' }}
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

                        <div class="flex w-full items-center justify-end gap-2 sm:w-auto" x-data="{
                            isOpen: false,
                            isConfirming: false,
                            current: @js((string) ($item->departemen_id ?? '')),
                            selected: @js((string) ($item->departemen_id ?? '')),
                            open() {
                                this.isOpen = true;
                                this.isConfirming = false;
                                this.selected = this.current;
                            },
                            close() {
                                this.isOpen = false;
                                this.isConfirming = false;
                                this.selected = this.current;
                            },
                            askConfirm() {
                                if (this.selected === this.current) return;
                                this.isConfirming = true;
                            },
                            backToForm() {
                                this.isConfirming = false;
                            },
                        }">
                            <button type="button" @click="open()"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <i data-lucide="arrow-right-left" class="h-4 w-4"></i>
                                <span class="hidden sm:inline">Pindah Departemen</span>
                            </button>
                            <a href="{{ route('staff.kelolaSaran.show', $item) }}"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                <span class="hidden sm:inline">Tanggapi Saran</span>
                            </a>

                            <div x-show="isOpen" x-cloak
                                class="fixed inset-0 z-50 flex items-center justify-center">
                                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="close()"></div>
                                <div
                                    class="relative mx-4 w-full max-w-md rounded-2xl bg-white p-5 shadow-xl sm:p-6">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <h2 class="text-base font-semibold text-slate-900"
                                                x-text="isConfirming ? 'Konfirmasi Pemindahan' : 'Pindah Departemen'"></h2>
                                            <p class="mt-1 text-xs text-slate-500"
                                                x-show="!isConfirming">
                                                Pilih departemen tujuan untuk saran ini.
                                            </p>
                                        </div>
                                        <button type="button" @click="close()"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100">
                                            <i data-lucide="x" class="h-4 w-4"></i>
                                        </button>
                                    </div>

                                    <div x-show="!isConfirming" class="mt-4 space-y-4">
                                        <div>
                                            <label for="departemen_id_{{ $item->id }}"
                                                class="text-sm font-medium text-slate-700">Departemen tujuan</label>
                                            <select id="departemen_id_{{ $item->id }}" x-model="selected"
                                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                                <option value="">Departemen Kampus</option>
                                                @foreach ($departemen as $dept)
                                                    <option value="{{ $dept->id }}">{{ $dept->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                            <button type="button" @click="close()"
                                                class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                                Batal
                                            </button>
                                            <button type="button" @click="askConfirm()"
                                                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                                                :disabled="selected === current">
                                                Lanjutkan
                                            </button>
                                        </div>
                                    </div>

                                    <div x-show="isConfirming" x-cloak class="mt-4 space-y-4">
                                        <div
                                            class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                                            <p class="font-medium">Saran ini akan keluar dari daftar departemen Anda.</p>
                                            <p class="mt-1 text-xs leading-relaxed text-amber-800">
                                                Setelah dipindahkan, saran tidak lagi tampil di Kelola Saran departemen
                                                ini dan akan diteruskan ke departemen tujuan untuk ditindaklanjuti.
                                            </p>
                                        </div>

                                        <form method="POST"
                                            action="{{ route('staff.kelolaSaran.updateDepartemen', $item) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="departemen_id" :value="selected">

                                            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                <button type="button" @click="backToForm()"
                                                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                                    Kembali
                                                </button>
                                                <button type="submit"
                                                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                                    Pindahkan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    @if ($statusFilter)
                        Tidak ada saran dengan status ini.
                    @else
                        Belum ada saran masuk.
                    @endif
                </div>
            @endforelse
        </div>

        <div class="flex justify-end">
            {{ $saran->links() }}
        </div>
    </div>
</x-layouts.app>
