<x-layouts.app title="Daftar Saran">
    @php
        $staffType = optional(auth()->user()->staff)->jenis_staff;
        $routePrefixMap = [
            'fasilitas' => 'fasilitas',
            'akademik' => 'akademik',
            'tu' => 'tu',
            'kemahasiswaan' => 'kemahasiswaan',
            'keuangan' => 'keuangan',
            'umum' => 'fasilitas',
        ];
        $routePrefix = $routePrefixMap[$staffType] ?? 'fasilitas';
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
                <span>Daftar Saran</span>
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
                                <span>
                                    Dari:
                                    {{ $item->user?->nama ?? 'Anonim' }}
                                    ({{ $item->user?->email ?? '-' }})
                                </span>
                                <span>·</span>
                                <span>Label: {{ $item->label ?? '-' }}</span>
                                <span>·</span>
                                <span>Departemen: {{ $item->departemen ?? '-' }}</span>
                                <span>·</span>
                                <span>Sentimen: {{ $item->sentimen ?? '-' }}</span>
                                @if ($item->photo_proof)
                                    <span>·</span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600">
                                        <i data-lucide="image" class="h-3 w-3"></i>
                                        Ada foto
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400">
                                Diterima: {{ $item->created_at?->format('d/m/Y, H:i') }}
                            </p>
                        </div>

                        <div class="flex w-full flex-wrap items-center justify-end gap-3 sm:w-auto">
                            <div x-data="{ open: false }" class="relative">
                                <button type="button" @click="open = true"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>

                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                                    <div class="absolute inset-0 bg-slate-900/40" @click="open = false"></div>
                                    <div class="relative mx-4 w-full max-w-2xl rounded-2xl bg-white p-5 shadow-xl sm:p-6">
                                        <div class="flex items-center justify-between">
                                            <h2 class="text-lg font-semibold text-slate-900">Detail Saran</h2>
                                            <button type="button" @click="open = false"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </div>
                                        <div class="mt-4 space-y-4 text-sm text-slate-700">
                                            <div>
                                                <p class="text-xs font-medium text-slate-500">Isi saran</p>
                                                <p class="mt-1 text-slate-900">{{ $item->content }}</p>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                                <span>Status: {{ $statusLabels[$item->status] ?? $item->status }}</span>
                                                <span>·</span>
                                                <span>Label: {{ $item->label ?? '-' }}</span>
                                                <span>·</span>
                                                <span>Departemen: {{ $item->departemen ?? '-' }}</span>
                                                <span>·</span>
                                                <span>Sentimen: {{ $item->sentimen ?? '-' }}</span>
                                            </div>
                                            @if ($item->photo_proof)
                                                <div>
                                                    <p class="text-xs font-medium text-slate-500">Bukti foto</p>
                                                    <div class="mt-2 overflow-hidden rounded-xl border border-slate-200">
                                                        <img src="{{ asset('storage/' . $item->photo_proof) }}" alt="Foto bukti"
                                                            class="h-56 w-full object-cover">
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route($routePrefix . '.daftarSaran.update', $item) }}"
                                x-data="{ saving: false }" @submit="saving = true">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center gap-2">
                                    <select name="status"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-slate-300 focus:outline-none"
                                        @change="$el.form.requestSubmit()">
                                        <option value="new" @selected($item->status === 'new')>Baru</option>
                                        <option value="processing" @selected($item->status === 'processing')>Sedang diproses</option>
                                        <option value="completed" @selected($item->status === 'completed')>Selesai</option>
                                    </select>
                                    <span x-show="saving" x-cloak class="text-xs text-slate-400">Menyimpan...</span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada saran masuk.
                </div>
            @endforelse
        </div>

        <div class="flex justify-end">
            {{ $saran->links() }}
        </div>
    </div>
</x-layouts.app>
