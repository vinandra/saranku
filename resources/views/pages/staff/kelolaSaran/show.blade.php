<x-layouts.app title="Detail Saran">
    <div class="space-y-6 pb-10">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <span>Daftar Saran</span>
                <span>›</span>
                <span>Detail &amp; Tanggapan</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Detail &amp; Tanggapan Saran</h1>
            <p class="text-sm text-slate-500">
                Lihat detail saran mahasiswa dan berikan tanggapan sebagai staff departemen terkait.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)]">
            <div class="space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium',
                                    'bg-slate-900 text-white' => $saran->status === 'new',
                                    'bg-amber-50 text-amber-700 ring-1 ring-amber-100' => $saran->status === 'processing',
                                    'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' => $saran->status === 'completed',
                                ])>
                                    <span @class([
                                        'h-1.5 w-1.5 rounded-full',
                                        'bg-emerald-400' => $saran->status === 'new',
                                        'bg-amber-400' => $saran->status === 'processing',
                                        'bg-emerald-500' => $saran->status === 'completed',
                                    ])></span>
                                    {{ $saran->status_label }}
                                </span>

                                @php
                                    $label = optional($saran->klasifikasiTerbaru)->label;
                                    $sentimen = optional($saran->klasifikasiTerbaru)->sentimen;
                                @endphp

                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium ring-1',
                                    'bg-amber-50 text-amber-700 ring-amber-100' => $label,
                                    'bg-slate-50 text-slate-600 ring-slate-200' => !$label,
                                ])>
                                    <i data-lucide="tag" class="h-3 w-3"></i>
                                    {{ $label ?? 'Belum diklasifikasi' }}
                                </span>

                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium ring-1',
                                    'bg-emerald-50 text-emerald-700 ring-emerald-100' => $sentimen === 'positif',
                                    'bg-rose-50 text-rose-700 ring-rose-100' => $sentimen === 'negatif',
                                    'bg-slate-50 text-slate-600 ring-slate-200' => !$sentimen,
                                ])>
                                    <i data-lucide="smile-plus" class="h-3 w-3"></i>
                                    {{ $sentimen ? ucfirst($sentimen) : 'Sentimen belum tersedia' }}
                                </span>

                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 ring-1 ring-slate-200">
                                    <i data-lucide="building-2" class="h-3 w-3"></i>
                                    {{ $saran->departemen?->nama ?? 'Departemen Kampus' }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Isi Saran</p>
                                <div
                                    class="rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-3 text-sm text-slate-800">
                                    <p class="whitespace-pre-line leading-relaxed">
                                        {{ $saran->content }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-1 text-xs text-slate-500">
                                <p>
                                    Dikirim oleh
                                    <span class="font-medium text-slate-700">
                                        {{ $saran->user?->nama ?? 'Anonim' }}
                                    </span>
                                    ({{ $saran->user?->email ?? '-' }})
                                </p>
                                <p>
                                    Diterima:
                                    <span class="font-medium text-slate-700">
                                        {{ $saran->created_at?->format('d/m/Y, H:i') }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Lampiran</h2>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">
                                Bukti Foto dari Mahasiswa
                            </p>
                            @if ($saran->photo_proof)
                                <img src="{{ asset('storage/' . $saran->photo_proof) }}" alt="Bukti foto"
                                    class="h-48 w-full rounded-xl border border-slate-200 object-cover">
                            @else
                                <div
                                    class="flex h-48 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                    Tidak ada bukti foto yang dikirim.
                                </div>
                            @endif
                        </div>

                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">
                                Foto Tanggapan Staff
                            </p>
                            @if ($saran->response_photo)
                                <img src="{{ asset('storage/' . $saran->response_photo) }}" alt="Foto tanggapan"
                                    class="h-48 w-full rounded-xl border border-slate-200 object-cover">
                            @else
                                <div
                                    class="flex h-48 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                    Belum ada foto tanggapan.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($saran->response_text)
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Tanggapan Saat Ini</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-emerald-900">
                            {{ $saran->response_text }}
                        </p>
                    </div>
                @endif
            </div>

            <div>
                <div
                    class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:max-h-[calc(100vh-8rem)] lg:overflow-auto">
                    <h2 class="text-base font-semibold text-slate-900">Form Tanggapan Staff</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Ubah status, isi tanggapan, dan tambahkan foto pendukung jika diperlukan.
                    </p>

                    <form method="POST" action="{{ route('staff.kelolaSaran.update', $saran) }}"
                        class="mt-4 space-y-4" enctype="multipart/form-data" novalidate
                        x-data="responseForm({
                            initialUrl: @js($saran->response_photo ? asset('storage/' . $saran->response_photo) : null),
                            responseText: @js(old('response_text', $saran->response_text ?? '')),
                            originalText: @js($saran->response_text ?? ''),
                            initialError: @js($errors->first('response_text')),
                        })"
                        @submit="validate($event)">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="status" class="text-sm font-medium text-slate-700">Status Saran</label>
                            @if ($saran->status === 'completed')
                                <input type="hidden" name="status" value="completed">
                                <select id="status" disabled
                                    class="mt-1.5 w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
                                    <option selected>{{ $saran->status_label }}</option>
                                </select>
                                <p class="mt-1 text-xs text-slate-500">Saran sudah selesai dan status tidak dapat diubah.</p>
                            @else
                                <select id="status" name="status"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                    <option value="{{ $saran->status }}" @selected(old('status', $saran->status) === $saran->status)>
                                        {{ $saran->status_label }} (saat ini)
                                    </option>
                                    @if ($saran->status === 'new')
                                        <option value="processing" @selected(old('status') === 'processing')>Sedang Diproses</option>
                                        <option value="completed" @selected(old('status') === 'completed')>Selesai</option>
                                    @elseif ($saran->status === 'processing')
                                        <option value="completed" @selected(old('status') === 'completed')>Selesai</option>
                                    @endif
                                </select>
                            @endif
                            @error('status')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="response_text" class="text-sm font-medium text-slate-700">Teks Tanggapan</label>
                            <textarea id="response_text" name="response_text" rows="4"
                                x-model="responseText" @input="clearError()"
                                :class="error
                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-200'
                                    : 'border-slate-200 focus:border-slate-300 focus:ring-slate-200'"
                                class="mt-1.5 w-full rounded-xl border px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                                placeholder="Tulis tanggapan Anda kepada mahasiswa..." maxlength="5000"></textarea>
                            <p x-show="error" x-cloak x-text="error" class="mt-1 text-xs text-red-600"></p>
                        </div>

                        <div class="space-y-2">
                            <p class="text-sm font-medium text-slate-700">Foto Tanggapan (opsional)</p>
                            <div class="flex items-center gap-3">
                                <label for="response_photo"
                                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-slate-100">
                                    <i data-lucide="image-plus" class="h-5 w-5"></i>
                                </label>
                                <input id="response_photo" name="response_photo" type="file" accept="image/*"
                                    class="hidden" @change="preview($event)">
                                <div class="text-xs text-slate-500">
                                    <p class="font-medium text-slate-600">Tambah / ganti foto</p>
                                    <p x-show="fileName" x-text="fileName"></p>
                                </div>
                            </div>
                            @error('response_photo')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror

                            <div x-show="previewUrl" x-cloak class="pt-2">
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                    <div
                                        class="relative h-20 w-20 overflow-hidden rounded-lg border border-slate-200 bg-white">
                                        <div x-show="isReading"
                                            class="absolute inset-0 flex items-center justify-center bg-white/80">
                                            <svg class="h-5 w-5 animate-spin text-slate-400"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                        </div>
                                        <img :src="previewUrl" alt="Preview foto tanggapan"
                                            class="h-full w-full object-cover">
                                    </div>
                                    <div class="text-xs text-slate-600">
                                        <p class="font-medium">Preview foto</p>
                                        <button type="button" class="text-slate-500 hover:text-slate-700"
                                            @click="clear()">Hapus foto</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-between sm:items-center">
                            <a href="{{ route('staff.kelolaSaran.index') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i>
                                Kembali ke daftar
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                <i data-lucide="send" class="mr-2 h-4 w-4"></i>
                                Simpan Tanggapan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function responseForm({
            initialUrl = null,
            responseText = '',
            originalText = '',
            initialError = '',
        } = {}) {
            return {
                previewUrl: initialUrl,
                fileName: '',
                isReading: false,
                responseText,
                originalText,
                error: initialError || '',
                validate(event) {
                    if (!this.responseText.trim()) {
                        event.preventDefault();
                        this.error = 'Tanggapan wajib diisi.';
                        return;
                    }

                    if (this.responseText.trim() === this.originalText.trim()) {
                        event.preventDefault();
                        return;
                    }

                    this.error = '';
                },
                clearError() {
                    if (this.error) {
                        this.error = '';
                    }
                },
                preview(event) {
                    const file = event.target.files?.[0];
                    if (!file) {
                        return;
                    }
                    this.fileName = file.name;
                    this.isReading = true;
                    const reader = new FileReader();
                    reader.onload = () => {
                        this.previewUrl = reader.result;
                        this.isReading = false;
                    };
                    reader.onerror = () => {
                        this.isReading = false;
                    };
                    reader.readAsDataURL(file);
                },
                clear() {
                    this.previewUrl = null;
                    this.fileName = '';
                    const input = document.getElementById('response_photo');
                    if (input) {
                        input.value = '';
                    }
                },
            };
        }
    </script>
</x-layouts.app>
