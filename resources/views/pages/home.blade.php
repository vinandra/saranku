<x-layouts.home>
    <main class="relative mx-auto w-full max-w-6xl px-4 py-12 sm:py-16">
        <div class="mx-auto w-full max-w-2xl">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('login'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <div class="relative">
                <div
                    class="relative z-10 overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white p-6 shadow-sm shadow-[#0F4C92]/5 sm:p-8 {{ count($previewSaran ?? []) ? 'rounded-b-none border-b-0' : '' }}">
                    <div class="relative z-10 mx-auto max-w-xl space-y-3 text-center">
                        <span
                            class="inline-flex rounded-full border border-[#CCDEFD] bg-[#CCDEFD]/60 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-[#0F4C92]">
                            Universitas Dian Nuswantoro
                        </span>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                            Ceritakan apa yang kamu rasakan
                        </h1>
                        <p class="text-sm text-slate-500">
                            Sampaikan saran dan masukan untuk UDINUS secara mudah, aman, dan terjamin kerahasiaannya.
                            Setiap masukan akan diteruskan kepada unit terkait untuk ditindaklanjuti.
                        </p>
                    </div>

                    <form x-ref="form" method="POST"
                        action="{{ $isLoggedIn ? route('user.saran.store') : route('guest.saran.store') }}"
                        class="relative z-10 mt-6 space-y-4" enctype="multipart/form-data" novalidate
                        @submit.prevent="handleSubmit()">
                        @csrf

                        <div class="relative overflow-hidden rounded-2xl">
                            <div class="pointer-events-none absolute inset-0 rounded-2xl border border-[#CCDEFD] bg-[#CCDEFD]/25 bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.10)_0,rgba(15,76,146,0.10)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                                aria-hidden="true"></div>

                            <div class="relative z-10 p-4 sm:p-5">
                                <div class="flex items-start gap-3">
                                    <div class="flex-1 space-y-2">
                                        <textarea name="saran" rows="7" x-model="saran"
                                            @input="clearSaranError()"
                                            :class="saranError
                                                ? 'border-red-500 focus:border-red-500 focus:ring-red-200'
                                                : 'border-[#CCDEFD] focus:border-[#0F4C92]/40 focus:ring-[#CCDEFD]'"
                                            class="w-full rounded-xl border bg-white px-3 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2"
                                            placeholder="Bisa tentang fasilitas, layanan akademik, dosen, sistem, atau apa pun. Tulis sejujurnya — nama kamu tidak akan pernah tersimpan."></textarea>
                                        <p x-show="saranError" x-cloak x-text="saranError" class="text-xs text-red-600"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                            @if ($isLoggedIn)
                                <span>Saran akan dikirim menggunakan akun Anda.</span>
                            @else
                                <span>🔒 Saran dapat dikirim tanpa login dan tanpa mencantumkan identitas pribadi.</span>
                            @endif
                            <label for="guest-photo"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#CCDEFD] bg-white px-3 py-2 text-xs text-[#0F4C92] hover:bg-[#CCDEFD]/40">
                                <i data-lucide="image-plus" class="h-4 w-4"></i>
                                Lampirkan Foto (Opsional)
                            </label>
                            <input id="guest-photo" type="file" name="photo" accept="image/*" class="hidden"
                                @change="preview($event)">
                        </div>

                        <div x-show="previewUrl" x-cloak>
                            <div class="relative overflow-hidden rounded-xl">
                                <div class="pointer-events-none absolute inset-0 rounded-xl border border-[#CCDEFD] bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.05)_0,rgba(15,76,146,0.05)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                                    aria-hidden="true"></div>
                                <div class="relative z-10 flex items-center gap-3 p-3">
                                    <div
                                        class="relative h-16 w-16 overflow-hidden rounded-lg border border-[#CCDEFD] bg-white">
                                        <div x-show="isReading"
                                            class="absolute inset-0 flex items-center justify-center bg-white/80">
                                            <svg class="h-5 w-5 animate-spin text-[#0F4C92]/50"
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
                                        <button type="button" class="text-[#0F4C92]/70 hover:text-[#0F4C92]"
                                            @click="clear()">Hapus foto</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-[#0F4C92] bg-[#0F4C92] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#0c3d75]"
                                :disabled="isSubmitting">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                                <span x-show="!isSubmitting">Kirim dengan Aman</span>
                                <span x-show="isSubmitting" x-cloak>Mengirim...</span>
                            </button>
                        </div>
                    </form>
                </div>

                @if (count($previewSaran ?? []) > 0)
                    <div class="relative z-0 overflow-hidden rounded-b-3xl border border-t-0 border-[#CCDEFD] bg-gradient-to-b from-[#F5F9FF] to-white px-5 pb-5 pt-4 shadow-sm shadow-[#0F4C92]/5 sm:px-6 sm:pb-6"
                        x-data="saranPreview(@js($previewSaran))" x-init="start()" @mouseenter="pause()"
                        @mouseleave="resume()">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0F4C92]/70">
                                    Saran terkirim
                                </p>
                            </div>
                            <div class="flex items-center gap-1.5" x-show="items.length > 1">
                                <template x-for="(item, i) in items" :key="i">
                                    <button type="button" @click="goTo(i)"
                                        class="h-1.5 rounded-full transition-all duration-500"
                                        :class="index === i ? 'w-5 bg-[#0F4C92]' : 'w-1.5 bg-[#CCDEFD] hover:bg-[#0F4C92]/40'"
                                        :aria-label="'Lihat saran ' + (i + 1)"></button>
                                </template>
                            </div>
                        </div>

                        <div class="relative min-h-[5.5rem] overflow-hidden rounded-2xl border border-[#CCDEFD]/80 bg-white/90 p-4 shadow-sm">
                            <template x-for="(item, i) in items" :key="i">
                                <div x-show="index === i" x-cloak
                                    x-transition:enter="transition ease-out duration-500"
                                    x-transition:enter-start="translate-y-3 opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition ease-in duration-300 absolute inset-0"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="-translate-y-2 opacity-0"
                                    class="flex items-start gap-3">
                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#CCDEFD] text-sm font-semibold text-[#0F4C92]"
                                        x-text="item.initial"></div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-semibold text-slate-900" x-text="item.title"></p>
                                            <span
                                                class="inline-flex rounded-full bg-[#CCDEFD]/50 px-2 py-0.5 text-[10px] font-medium uppercase tracking-wide text-[#0F4C92]">
                                                Anonim
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500" x-text="item.content"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Ringkasan publik: grafik saran per departemen --}}
        <section class="mx-auto mt-12 w-full max-w-4xl sm:mt-16">
            <div class="mb-6 text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#0F4C92]/70">Transparansi</p>
                <h2 class="mt-2 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">
                    Saran yang sudah kami terima
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Ringkasan distribusi saran berdasarkan unit terkait — tanpa menampilkan identitas pengirim.
                </p>
            </div>

            <div class="mb-5 grid gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-[#CCDEFD] bg-white px-4 py-4 text-center shadow-sm shadow-[#0F4C92]/5">
                    <p class="text-xs font-medium text-slate-500">Total saran</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</p>
                </div>
                <div class="rounded-2xl border border-[#CCDEFD] bg-white px-4 py-4 text-center shadow-sm shadow-[#0F4C92]/5">
                    <p class="text-xs font-medium text-slate-500">Sedang diproses</p>
                    <p class="mt-1 text-2xl font-semibold text-amber-500">{{ number_format($stats['processing'] ?? 0) }}</p>
                </div>
                <div class="rounded-2xl border border-[#CCDEFD] bg-white px-4 py-4 text-center shadow-sm shadow-[#0F4C92]/5">
                    <p class="text-xs font-medium text-slate-500">Selesai ditindaklanjuti</p>
                    <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ number_format($stats['completed'] ?? 0) }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white p-5 shadow-sm shadow-[#0F4C92]/5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-base font-semibold text-slate-900">Grafik saran per departemen</p>
                        <p class="text-sm text-slate-500">Jumlah saran yang masuk ke masing-masing unit</p>
                    </div>
                    <span class="inline-flex items-center gap-1 text-slate-400">
                        <i data-lucide="chart-column" class="h-4 w-4"></i>
                    </span>
                </div>
                <div class="mt-6 h-64 sm:h-72">
                    <canvas id="homeDepartemenChart"></canvas>
                </div>
            </div>
        </section>
    </main>

    <x-homeModal />

    <div x-show="isSubmitting" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40">
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js"></script>
    <script>
        function guestSaranForm() {
            return {
                isLoggedIn: @json($isLoggedIn),
                saran: @js(old('saran', '')),
                saranError: @js($errors->first('saran')),
                previewUrl: null,
                fileName: '',
                isReading: false,
                isSubmitting: false,
                confirmOpen: false,
                modalStep: 'warning',
                saranText: '',
                loginNama: '',
                loginEmail: '',
                loginTipe: 'mahasiswa',
                loginTipeOpen: false,
                loginOpenSuggestions: false,
                loginSuggestions: [],
                loginTouched: {
                    nama: false,
                    email: false,
                },

                get loginTipeLabel() {
                    return this.loginTipe === 'pegawai' ? 'Pegawai' : 'Mahasiswa';
                },

                get loginShowNamaError() {
                    return this.loginTouched.nama && this.loginNama.trim() === '';
                },

                get loginShowEmailError() {
                    return this.loginTouched.email && (this.loginEmail === '' || !this.validateEmail(this.loginEmail));
                },

                get loginEmailErrorMessage() {
                    if (this.loginEmail === '') return 'Email wajib diisi.';
                    if (!this.validateEmail(this.loginEmail)) return 'Masukkan email yang valid.';
                    return '';
                },

                clearSaranError() {
                    if (this.saranError) {
                        this.saranError = '';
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
                    const input = document.getElementById('guest-photo');
                    if (input) {
                        input.value = '';
                    }
                },

                handleSubmit() {
                    if (!this.saran.trim()) {
                        this.saranError = 'Saran wajib diisi.';
                        return;
                    }

                    this.saranError = '';

                    if (this.isLoggedIn) {
                        this.isSubmitting = true;
                        this.$refs.form.submit();
                        return;
                    }

                    this.saranText = this.saran;
                    this.confirmOpen = true;
                    this.modalStep = 'warning';
                    this.$nextTick(() => window.renderLucide?.());
                },

                closeModal() {
                    this.confirmOpen = false;
                    this.modalStep = 'warning';
                    this.loginTouched = {
                        nama: false,
                        email: false
                    };
                },

                openLoginStep() {
                    this.modalStep = 'login';
                    this.$nextTick(() => window.renderLucide?.());
                },

                submitAnonymous() {
                    this.confirmOpen = false;
                    this.isSubmitting = true;
                    this.$refs.form.action = @json(route('guest.saran.store'));
                    this.$refs.form.submit();
                },

                setLoginTipe(value) {
                    this.loginTipe = value;
                    this.loginTipeOpen = false;
                    this.loginSuggestions = [];
                    this.loginOpenSuggestions = false;
                    if (this.loginNama.trim().length >= 2) {
                        this.fetchLoginSuggestions();
                    }
                    this.$nextTick(() => window.renderLucide?.());
                },

                async fetchLoginSuggestions() {
                    const query = this.loginNama.trim();
                    if (query.length < 2) {
                        this.loginSuggestions = [];
                        this.loginOpenSuggestions = false;
                        return;
                    }

                    try {
                        const url = new URL(@json(route('login.suggest-names')));
                        url.searchParams.set('q', query);
                        url.searchParams.set('tipe', this.loginTipe);

                        const response = await fetch(url);
                        if (!response.ok) {
                            this.loginSuggestions = [];
                            return;
                        }

                        this.loginSuggestions = await response.json();
                        this.loginOpenSuggestions = this.loginSuggestions.length > 0;
                    } catch {
                        this.loginSuggestions = [];
                        this.loginOpenSuggestions = false;
                    }
                },

                selectLoginSuggestion(name) {
                    this.loginNama = name;
                    this.loginOpenSuggestions = false;
                    this.loginSuggestions = [];
                },

                closeLoginSuggestionsDelayed() {
                    setTimeout(() => {
                        this.loginOpenSuggestions = false;
                    }, 150);
                },

                validateEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                },

                submitWithLogin(event) {
                    this.loginTouched.nama = true;
                    this.loginTouched.email = true;

                    if (this.loginShowNamaError || this.loginShowEmailError) {
                        event.preventDefault();
                        return;
                    }

                    this.saranText = this.saran;

                    const photoInput = this.$refs.form.querySelector('[name=photo]');
                    const loginPhotoInput = this.$refs.loginPhotoInput;
                    if (photoInput?.files?.[0] && loginPhotoInput) {
                        const dt = new DataTransfer();
                        dt.items.add(photoInput.files[0]);
                        loginPhotoInput.files = dt.files;
                    }

                    this.isSubmitting = true;
                },

                init() {
                    @if ($errors->has('login') && old('saran'))
                        this.saran = @json(old('saran'));
                        this.saranText = @json(old('saran'));
                        this.confirmOpen = true;
                        this.modalStep = 'login';
                        this.$nextTick(() => window.renderLucide?.());
                    @endif
                },
            }
        }

        function saranPreview(items = []) {
            return {
                items,
                index: 0,
                timer: null,
                paused: false,
                start() {
                    if (this.items.length <= 1) {
                        return;
                    }
                    this.resume();
                },
                pause() {
                    this.paused = true;
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                resume() {
                    this.paused = false;
                    if (this.items.length <= 1 || this.timer) {
                        return;
                    }
                    this.timer = setInterval(() => {
                        if (!this.paused) {
                            this.next();
                        }
                    }, 4200);
                },
                next() {
                    this.index = (this.index + 1) % this.items.length;
                },
                goTo(i) {
                    this.index = i;
                    this.pause();
                    this.resume();
                },
                destroy() {
                    this.pause();
                },
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('homeDepartemenChart');
            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            const labels = @json($chartLabels ?? []);
            const values = @json($chartValues ?? []);

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Jumlah Saran',
                        data: values,
                        backgroundColor: '#0F4C92',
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
        });
    </script>
    <script>
        document.addEventListener('alpine:initialized', () => {
            if (typeof window.renderLucide === 'function') {
                window.renderLucide();
            }
        });
    </script>
</x-layouts.home>
