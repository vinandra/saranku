<x-layouts.app title="Ubah Departemen Saran">
    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <a href="{{ route('staff.kelolaSaran.index') }}" class="hover:text-slate-700">Daftar Saran</a>
                <span>›</span>
                <span>Ubah Departemen</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Ubah Departemen Saran</h1>
            <p class="text-sm text-slate-500">
                Koreksi departemen jika hasil klasifikasi SVM tidak sesuai. Label akan disesuaikan otomatis.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-900">Detail Saran</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $saran->status_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Departemen Saat Ini</dt>
                        <dd class="mt-1 text-sm text-slate-900">
                            {{ $saran->departemen?->nama ?? 'Departemen Kampus' }}
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Isi Saran</dt>
                        <dd class="mt-1 whitespace-pre-line rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-3 text-sm leading-relaxed text-slate-800">
                            {{ $saran->content }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pengirim</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $saran->user?->nama ?? 'Anonim' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Diterima</dt>
                        <dd class="mt-1 text-sm text-slate-900">
                            {{ $saran->created_at?->format('d/m/Y, H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <form method="POST" action="{{ route('staff.kelolaSaran.updateDepartemen', $saran) }}"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                @csrf
                @method('PUT')

                <h2 class="text-sm font-semibold text-slate-900">Pilih Departemen Baru</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Label klasifikasi terbaru akan disesuaikan dengan mapping departemen.
                </p>

                <div class="mt-4">
                    <label for="departemen_id" class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Departemen
                    </label>
                    <select id="departemen_id" name="departemen_id"
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="" @selected(is_null($saran->departemen_id))>
                            Departemen Kampus (-)
                        </option>
                        @foreach ($departemen as $dept)
                            <option value="{{ $dept->id }}" @selected($saran->departemen_id === $dept->id)>
                                {{ $dept->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('departemen_id')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 text-xs text-slate-600">
                    <p class="font-medium text-slate-700">Label saat ini</p>
                    <p class="mt-1">{{ $saran->klasifikasiTerbaru?->label ?? '-' }}</p>
                </div>

                <p class="mt-3 text-xs text-slate-500">
                    <span class="font-medium text-slate-600">Departemen Kampus (-)</span> untuk saran yang tidak masuk
                    ke salah satu dari 5 kategori departemen dan ditangani admin.
                </p>

                <div class="mt-5 flex flex-col gap-2">
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('staff.kelolaSaran.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        <i data-lucide="arrow-left" class="h-4 w-4"></i>
                        Kembali ke Daftar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
