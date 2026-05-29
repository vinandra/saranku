<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon/svg-image.svg') }}">
    <title>Beranda SaranKu</title>
    @vite(['resources/css/app.css', 'resources/js/alpine.js', 'resources/js/lucide.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900" x-data="guestSaranForm()">
    <div class="min-h-screen">
        <header class="border-b border-slate-100 bg-white">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4">
                <div class="flex items-center gap-2 text-slate-900">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i data-lucide="navigation" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm font-semibold">SaranKu</span>
                </div>
                <nav class="hidden items-center gap-6 text-sm text-slate-500 md:flex">
                    <a href="#" class="hover:text-slate-900">Tentang</a>
                    <a href="#" class="hover:text-slate-900">Fitur</a>
                    <a href="#" class="hover:text-slate-900">Panduan</a>
                    <a href="#" class="hover:text-slate-900">Layanan</a>
                    <a href="#" class="hover:text-slate-900">Kontak</a>
                </nav>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900">Log in</a>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-slate-900 px-4 py-2 text-white hover:bg-slate-800">Sign up</a>
                </div>
            </div>
        </header>

        <main class="mx-auto flex w-full max-w-6xl justify-center px-4 py-16">
            <div class="w-full max-w-2xl">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="mx-auto max-w-xl text-center space-y-3">
                        <span
                            class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[10px] uppercase tracking-[0.3em] text-slate-500">
                            Universitas Dian Nuswantoro
                        </span>
                        <h1 class="text-2xl font-semibold text-slate-900 sm:text-3xl">saran seluruh sivitas
                            akademika</h1>
                        <p class="text-sm text-slate-500">
                            Tulis saran atau keluhan kalian. Lakukan login jika ingin mendapatkan fitur lengkap yang
                            diperlukan untuk
                            tracking proses saran.
                        </p>
                    </div>

                    <form x-ref="form" method="POST" action="{{ route('guest.saran.store') }}" class="mt-6 space-y-4"
                        enctype="multipart/form-data" @submit.prevent="handleSubmit()">
                        @csrf
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                            <div class="flex items-start gap-3">

                                <div class="flex-1 space-y-2">
                                    <textarea name="saran" rows="4"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                        placeholder="Tulis saran Anda di sini..." required>{{ old('saran') }}</textarea>
                                    @error('saran')
                                        <p class="text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                            <span>Saran disimpan sebagai user anonim.</span>
                            <label for="guest-photo"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs text-slate-600 hover:bg-slate-100">
                                <i data-lucide="image-plus" class="h-4 w-4"></i>
                                Tambah foto
                            </label>
                            <input id="guest-photo" type="file" name="photo" accept="image/*" class="hidden"
                                @change="preview($event)">
                        </div>

                        <div x-show="previewUrl" x-cloak>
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
                                    <p x-show="fileName" x-text="fileName"></p>
                                    <button type="button" class="text-slate-500 hover:text-slate-700"
                                        @click="clear()">Hapus foto</button>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-slate-600 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                                :disabled="isSubmitting">
                                <span x-show="!isSubmitting">Kirim saran</span>
                                <span x-show="isSubmitting" x-cloak>Mengirim...</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <div x-show="confirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-slate-900/40" @click="confirmOpen = false"></div>
        <div class="relative mx-4 w-full max-w-sm rounded-2xl bg-white p-5 shadow-xl">
            <h2 class="text-lg font-semibold text-slate-900">Kirim saran dengan foto?</h2>
            <p class="mt-2 text-sm text-slate-500">
                Foto yang kamu unggah akan ikut diproses sebagai bukti.
            </p>
            <div class="mt-4 flex items-center justify-end gap-2">
                <button type="button" @click="confirmOpen = false"
                    class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button type="button" @click="confirmAndSubmit()"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Ya, kirim
                </button>
            </div>
        </div>
    </div>

    <div x-show="isSubmitting" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40">
    </div>

    <script>
        function guestSaranForm() {
            return {
                previewUrl: null,
                fileName: '',
                isReading: false,
                isSubmitting: false,
                confirmOpen: false,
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
                    const input = document.getElementById('guest-photo');
                    if (input) {
                        input.value = '';
                    }
                },
                handleSubmit() {
                    if (this.previewUrl) {
                        this.confirmOpen = true;
                        return;
                    }
                    this.confirmAndSubmit();
                },
                confirmAndSubmit() {
                    this.confirmOpen = false;
                    this.isSubmitting = true;
                    this.$refs.form.submit();
                }
            }
        }
    </script>
    <script>
        document.addEventListener('alpine:initialized', () => {
            if (typeof window.renderLucide === 'function') {
                window.renderLucide();
            }
        });
    </script>
</body>

</html>
