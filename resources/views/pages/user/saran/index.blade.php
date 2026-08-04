<x-layouts.app title="Saran">
    <div class="space-y-6 pb-36">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <span>Saran</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Saran</h1>
            <p class="text-sm text-slate-500">Daftar saran yang telah Anda kirimkan</p>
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

                                @php
                                    $label = $item->klasifikasiTerbaru?->label;
                                    $sentimen = $item->klasifikasiTerbaru?->sentimen;
                                @endphp

                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium ring-1',
                                    'bg-amber-50 text-amber-700 ring-amber-100' => $label,
                                    'bg-slate-50 text-slate-600 ring-slate-200' => !$label,
                                ])>
                                    <i data-lucide="tag" class="h-3 w-3"></i>
                                    {{ $label ?? 'Belum diklasifikasi' }}
                                </span>

                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 ring-1 ring-slate-200">
                                    <i data-lucide="building-2" class="h-3 w-3"></i>
                                    {{ $item->departemen?->nama ?? 'Departemen Kampus' }}
                                </span>

                                <span @class([
                                    'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-medium ring-1',
                                    'bg-emerald-50 text-emerald-700 ring-emerald-100' => $sentimen === 'positif',
                                    'bg-rose-50 text-rose-700 ring-rose-100' => $sentimen === 'negatif',
                                    'bg-slate-50 text-slate-600 ring-slate-200' => !$sentimen || !in_array($sentimen, ['positif', 'negatif'], true),
                                ])>
                                    <i data-lucide="smile-plus" class="h-3 w-3"></i>
                                    {{ $sentimen ? ucfirst($sentimen) : 'Sentimen belum tersedia' }}
                                </span>

                                @if ($item->photo_proof)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                                        <i data-lucide="image" class="h-3 w-3"></i>
                                        Ada foto bukti
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2" x-data="{
                            isDetailOpen: false,
                            isEditOpen: false,
                            content: @js($item->content),
                            originalContent: @js($item->content),
                            error: '',
                            photoUrl: @js($item->photo_proof ? asset('storage/' . $item->photo_proof) : null),
                            responsePhotoUrl: @js($item->response_photo ? asset('storage/' . $item->response_photo) : null),
                            newPhotoUrl: null,
                            fileName: '',
                            isReading: false,
                            openDetailModal() {
                                this.isDetailOpen = true;
                            },
                            closeDetailModal() {
                                this.isDetailOpen = false;
                            },
                            openEditModal() {
                                this.isEditOpen = true;
                                this.content = this.originalContent;
                                this.error = '';
                                this.newPhotoUrl = null;
                                this.fileName = '';
                            },
                            closeEditModal() {
                                this.isEditOpen = false;
                                this.content = this.originalContent;
                                this.error = '';
                                this.newPhotoUrl = null;
                                this.fileName = '';
                                const input = document.getElementById('edit-photo-{{ $item->id }}');
                                if (input) {
                                    input.value = '';
                                }
                            },
                            validate(event) {
                                if (!this.content.trim()) {
                                    event.preventDefault();
                                    this.error = 'Saran wajib diisi.';
                                    return;
                                }

                                if (this.content.trim() === this.originalContent.trim()) {
                                    event.preventDefault();
                                    this.closeEditModal();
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
                                    this.newPhotoUrl = null;
                                    this.fileName = '';
                                    return;
                                }
                                this.fileName = file.name;
                                this.isReading = true;
                                const reader = new FileReader();
                                reader.onload = () => {
                                    this.newPhotoUrl = reader.result;
                                    this.isReading = false;
                                };
                                reader.onerror = () => {
                                    this.isReading = false;
                                };
                                reader.readAsDataURL(file);
                            }
                        }">
                            <button type="button" @click="openDetailModal()"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                            <button type="button" @click="openEditModal()"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </button>
                            <form method="POST" action="{{ route('user.saran.destroy', $item->id) }}"
                                onsubmit="return confirm('Hapus saran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-red-200 text-red-600 hover:bg-red-50">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>

                            <!-- Detail Modal -->
                            <div x-show="isDetailOpen" x-cloak
                                class="fixed inset-0 z-40 flex items-center justify-center">
                                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
                                    @click="closeDetailModal()"></div>
                                <div
                                    class="relative mx-4 max-h-[90vh] w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-900/5">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                                        <div>
                                            <h2 class="text-base font-semibold text-slate-900">Detail Saran</h2>
                                            <p class="mt-1 text-xs text-slate-500">Ringkasan saran, klasifikasi, dan
                                                tanggapan
                                            </p>
                                        </div>
                                        <button type="button" @click="closeDetailModal()"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100">
                                            <i data-lucide="x" class="h-4 w-4"></i>
                                        </button>
                                    </div>

                                    <div class="grid gap-0 border-b border-slate-100 bg-slate-50/60 px-5 py-3 text-xs">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-medium text-white">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                {{ $item->status_label }}
                                            </span>

                                            @php
                                                $label = optional($item->klasifikasiTerbaru)->label;
                                                $sentimen = optional($item->klasifikasiTerbaru)->sentimen;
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
                                                'bg-emerald-50 text-emerald-700 ring-emerald-100' =>
                                                    $sentimen === 'positif',
                                                'bg-rose-50 text-rose-700 ring-rose-100' => $sentimen === 'negatif',
                                                'bg-slate-50 text-slate-600 ring-slate-200' => !$sentimen,
                                            ])>
                                                <i data-lucide="smile-plus" class="h-3 w-3"></i>
                                                {{ $sentimen ? ucfirst($sentimen) : 'Sentimen belum tersedia' }}
                                            </span>

                                            <span
                                                class="inline-flex items-center gap-1 rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 ring-1 ring-slate-200">
                                                <i data-lucide="building-2" class="h-3 w-3"></i>
                                                {{ $item->departemen->nama ?? 'Departemen belum ditentukan' }}
                                            </span>
                                        </div>

                                        <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="calendar-clock" class="h-3 w-3"></i>
                                                {{ $item->updated_at?->format('d M Y, H:i') ?? '-' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div
                                        class="grid gap-6 px-5 py-5 text-sm text-slate-700 lg:grid-cols-[minmax(0,2fr)_minmax(0,1.3fr)]">
                                        <div class="space-y-4">
                                            <div>
                                                <p
                                                    class="mb-1.5 text-xs font-medium uppercase tracking-wide text-slate-500">
                                                    Isi Saran</p>
                                                <div
                                                    class="rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-3 text-sm text-slate-800">
                                                    <p class="whitespace-pre-line leading-relaxed">
                                                        {{ $item->content }}</p>
                                                </div>
                                            </div>

                                            <div>
                                                <p
                                                    class="mb-1.5 text-xs font-medium uppercase tracking-wide text-slate-500">
                                                    Tanggapan</p>
                                                @if ($item->response_text)
                                                    <div
                                                        class="rounded-xl border border-emerald-100 bg-emerald-50/60 px-3.5 py-3 text-sm text-emerald-900">
                                                        <p class="whitespace-pre-line leading-relaxed">
                                                            {{ $item->response_text }}</p>
                                                    </div>
                                                @else
                                                    <div
                                                        class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-3.5 py-3 text-xs text-slate-500">
                                                        Belum ada tanggapan untuk saran ini.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="space-y-4">
                                            <div class="grid gap-4 sm:grid-cols-2">
                                                <div>
                                                    <p
                                                        class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">
                                                        Bukti Foto</p>
                                                    @if ($item->photo_proof)
                                                        <img src="{{ asset('storage/' . $item->photo_proof) }}"
                                                            alt="Bukti foto"
                                                            class="h-40 w-full rounded-xl border border-slate-200 object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-40 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                                            Tidak ada bukti foto.
                                                        </div>
                                                    @endif
                                                </div>

                                                <div>
                                                    <p
                                                        class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">
                                                        Foto Tanggapan</p>
                                                    @if ($item->response_photo)
                                                        <img src="{{ asset('storage/' . $item->response_photo) }}"
                                                            alt="Foto tanggapan"
                                                            class="h-40 w-full rounded-xl border border-slate-200 object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-40 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                                            Tidak ada foto tanggapan.
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex items-center justify-end gap-2 border-t border-slate-100 px-5 py-3">
                                        <button type="button" @click="closeDetailModal()"
                                            class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Modal -->
                            <div x-show="isEditOpen" x-cloak
                                class="fixed inset-0 z-50 flex items-center justify-center">
                                <div class="absolute inset-0 bg-slate-900/40" @click="closeEditModal()"></div>
                                <div class="relative mx-4 w-full max-w-2xl rounded-2xl bg-white p-5 shadow-xl sm:p-6">
                                    <div class="flex items-center justify-between">
                                        <h2 class="text-lg font-semibold text-slate-900">Edit Saran</h2>
                                        <button type="button" @click="closeEditModal()"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100">
                                            <i data-lucide="x" class="h-4 w-4"></i>
                                        </button>
                                    </div>

                                    <form method="POST" action="{{ route('user.saran.update', $item->id) }}"
                                        class="mt-4 space-y-4" enctype="multipart/form-data" novalidate
                                        @submit="validate($event)">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label for="edit-saran-{{ $item->id }}"
                                                class="text-sm font-medium text-slate-700">Isi saran</label>
                                            <textarea id="edit-saran-{{ $item->id }}" name="saran" rows="4"
                                                x-model="content" @input="clearError()"
                                                :class="error
                                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-200'
                                                    : 'border-slate-200 focus:border-slate-300 focus:ring-slate-200'"
                                                class="mt-2 w-full rounded-xl border px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"></textarea>
                                            <p x-show="error" x-cloak x-text="error" class="mt-1 text-xs text-red-600"></p>
                                        </div>

                                        <div class="space-y-2">
                                            <p class="text-sm font-medium text-slate-700">Bukti foto</p>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <label for="edit-photo-{{ $item->id }}"
                                                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-slate-100">
                                                    <i data-lucide="image-plus" class="h-5 w-5"></i>
                                                </label>
                                                <input id="edit-photo-{{ $item->id }}" name="photo"
                                                    type="file" accept="image/*" class="hidden"
                                                    @change="preview($event)">
                                                <div class="text-xs text-slate-500">
                                                    <p class="font-medium text-slate-600">Ganti foto</p>
                                                    <p x-show="fileName" x-text="fileName"></p>
                                                </div>
                                            </div>

                                            <div x-show="photoUrl || newPhotoUrl" x-cloak>
                                                <div
                                                    class="mt-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                                    <div
                                                        class="relative h-20 w-20 overflow-hidden rounded-lg border border-slate-200 bg-white">
                                                        <div x-show="isReading"
                                                            class="absolute inset-0 flex items-center justify-center bg-white/80">
                                                            <svg class="h-5 w-5 animate-spin text-slate-400"
                                                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12"
                                                                    cy="12" r="10" stroke="currentColor"
                                                                    stroke-width="4">
                                                                </circle>
                                                                <path class="opacity-75" fill="currentColor"
                                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <img :src="newPhotoUrl || photoUrl" alt="Preview foto"
                                                            class="h-full w-full object-cover">
                                                    </div>
                                                    <div class="text-xs text-slate-600">
                                                        <p class="font-medium">Preview foto</p>
                                                        <button type="button"
                                                            class="text-slate-500 hover:text-slate-700"
                                                            @click="newPhotoUrl = null; fileName = ''; document.getElementById('edit-photo-{{ $item->id }}').value = '';">
                                                            Hapus foto baru
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                            <button type="button" @click="closeEditModal()"
                                                class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                                Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="rounded-2xl border border-dashed border-slate-200 bg-white p-6 text-center text-sm text-slate-500">
                    Belum ada saran yang dikirim.
                </div>
            @endforelse
        </div>

        <div class="flex justify-end">
            {{ $saran->links() }}
        </div>

        <div class="sticky bottom-6">
            <div class="rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                <form method="POST" action="{{ route('user.saran.store') }}" class="space-y-3"
                    enctype="multipart/form-data" x-data="saranForm(@js($errors->first('saran')))" novalidate
                    @submit="validate($event)">
                    @csrf
                    <label for="saran" class="text-sm font-medium text-slate-700">Kirim saran baru</label>
                    <textarea id="saran" name="saran" rows="4" x-model="saran" @input="clearError()"
                        :class="error
                            ? 'border-red-500 focus:border-red-500 focus:ring-red-200'
                            : 'border-slate-200 focus:border-slate-300 focus:ring-slate-200'"
                        class="w-full rounded-xl border px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                        placeholder="Masukkan saran Anda..."></textarea>
                    <p x-show="error" x-cloak x-text="error" class="text-xs text-red-600"></p>

                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <label for="photo"
                                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 hover:bg-slate-100">
                                <i data-lucide="image-plus" class="h-5 w-5"></i>
                            </label>
                            <input id="photo" name="photo" type="file" accept="image/*" class="hidden"
                                @change="preview($event)">
                            <div class="text-xs text-slate-500">
                                <p class="font-medium text-slate-600">Tambah foto</p>
                                <p x-show="fileName" x-text="fileName"></p>
                            </div>
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-slate-600 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            Kirim
                        </button>
                    </div>

                    <div x-show="previewUrl" x-cloak class="pt-2">
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div
                                class="relative h-16 w-16 overflow-hidden rounded-lg border border-slate-200 bg-white">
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
                                <img :src="previewUrl" alt="Preview foto" class="h-full w-full object-cover">
                            </div>
                            <div class="text-xs text-slate-600">
                                <p class="font-medium">Preview foto</p>
                                <button type="button" class="text-slate-500 hover:text-slate-700"
                                    @click="clear()">Hapus foto</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function saranForm(initialError = '') {
            return {
                saran: @js(old('saran', '')),
                error: initialError || '',
                previewUrl: null,
                fileName: '',
                isReading: false,
                validate(event) {
                    if (!this.saran.trim()) {
                        event.preventDefault();
                        this.error = 'Saran wajib diisi.';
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
                        this.clear();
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
                    const input = document.getElementById('photo');
                    if (input) {
                        input.value = '';
                    }
                }
            }
        }
    </script>
</x-layouts.app>
