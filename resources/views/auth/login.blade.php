<x-layouts.auth title="Login">
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 w-full max-w-[400px]">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center mb-8">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('img/icon/UdinusLogo.png') }}" alt="Logo Universitas Dian Nuswantoro"
                    class="h-20 w-20 object-contain">
            </div>

            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                masuk ke akun anda
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Masukkan nama dan email UDINUS di bawah untuk masuk ke akun anda
            </p>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-sm" x-data="loginForm()">
            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.perform') }}" method="POST" class="space-y-4" @submit="submit($event)">
                @csrf
                <input type="hidden" name="tipe" :value="tipe">

                <!-- Nama + Tipe dropdown -->
                <div>
                    <p class="block text-sm font-medium leading-6 text-slate-700 mb-2">Nama</p>
                    <div class="flex gap-2">
                        <div class="relative min-w-0 flex-1">
                            <input id="nama" name="nama" type="text" autocomplete="off" x-model="nama"
                                @input.debounce.300ms="fetchSuggestions()"
                                @focus="openSuggestions = suggestions.length > 0" @blur="closeSuggestionsDelayed()"
                                placeholder="Ketik nama anda"
                                :class="showNamaError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' :
                                    'border-slate-200 focus:border-slate-400 focus:ring-slate-200'"
                                class="block w-full rounded-md border bg-white py-2.5 px-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:ring-1 sm:text-sm sm:leading-6 transition-colors outline-none"
                                value="{{ old('nama') }}">

                            <ul x-show="openSuggestions && suggestions.length > 0" x-cloak
                                class="absolute z-20 mt-1 max-h-48 w-full overflow-auto rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                                <template x-for="(item, index) in suggestions" :key="index">
                                    <li>
                                        <button type="button"
                                            class="w-full px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50"
                                            @mousedown.prevent="selectSuggestion(item)" x-text="item"></button>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div class="relative shrink-0" @click.outside="tipeOpen = false">
                            <button type="button" @click="tipeOpen = !tipeOpen"
                                class="inline-flex h-[42px] min-w-30 items-center justify-between gap-1 rounded-md border border-slate-200 bg-white px-3 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                <span x-text="tipeLabel"></span>
                                <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500 transition-transform"
                                    :class="tipeOpen ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="tipeOpen" x-cloak x-transition
                                class="absolute right-0 z-20 mt-1 w-full min-w-30 overflow-hidden rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                                <button type="button" @click="setTipe('mahasiswa')"
                                    class="block w-full px-3 py-2 text-left text-sm hover:bg-slate-50"
                                    :class="tipe === 'mahasiswa' ? 'bg-slate-100 font-medium text-slate-900' : 'text-slate-700'">
                                    Mahasiswa
                                </button>
                                <button type="button" @click="setTipe('pegawai')"
                                    class="block w-full px-3 py-2 text-left text-sm hover:bg-slate-50"
                                    :class="tipe === 'pegawai' ? 'bg-slate-100 font-medium text-slate-900' : 'text-slate-700'">
                                    Pegawai
                                </button>
                            </div>
                        </div>
                    </div>
                    <p x-show="showNamaError" x-cloak class="mt-1 text-xs text-red-500" x-text="namaErrorMessage"></p>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium leading-6 text-slate-700 mb-2">Email</label>
                    <input id="email" name="email" type="email" autocomplete="off" x-model="email"
                        @blur="touched.email = true" @input="touched.email = true" placeholder="nama@dinus.ac.id"
                        :class="showEmailError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' :
                            'border-slate-200 focus:border-slate-400 focus:ring-slate-200'"
                        class="block w-full rounded-md border bg-white py-2.5 px-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:ring-1 sm:text-sm sm:leading-6 transition-colors outline-none"
                        value="{{ old('email') }}">
                    <p x-show="showEmailError" x-cloak class="mt-1 text-xs text-red-500" x-text="emailErrorMessage"></p>
                </div>

                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" value="1"
                        class="h-4 w-4 rounded border-slate-300 bg-white text-slate-900 focus:ring-offset-white focus:ring-slate-900 accent-slate-900">
                    <label for="remember" class="ml-2 block text-sm text-slate-700">Ingat saya</label>
                </div>

                <div>
                    <button type="submit" :disabled="isLoading"
                        class="flex w-full justify-center rounded-md bg-slate-900 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:opacity-70 disabled:cursor-not-allowed transition-all mt-2">
                        <span x-show="!isLoading">Masuk</span>
                        <div x-show="isLoading" x-cloak class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Masuk...
                        </div>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}"
                    class="font-medium leading-6 text-slate-900 hover:underline underline-offset-4">Daftar</a>
            </p>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                nama: @json(old('nama', '')),
                email: @json(old('email', '')),
                tipe: @json(old('tipe', 'mahasiswa')),
                tipeOpen: false,
                openSuggestions: false,
                suggestions: [],
                isLoading: false,
                touched: {
                    nama: false,
                    email: false,
                },

                get tipeLabel() {
                    return this.tipe === 'pegawai' ? 'Pegawai' : 'Mahasiswa';
                },

                get showNamaError() {
                    return this.touched.nama && this.nama.trim() === '';
                },

                get namaErrorMessage() {
                    return this.nama.trim() === '' ? 'Nama wajib diisi.' : '';
                },

                get showEmailError() {
                    return this.touched.email && (this.email === '' || !this.validateEmail(this.email));
                },

                get emailErrorMessage() {
                    if (this.email === '') return 'Email wajib diisi.';
                    if (!this.validateEmail(this.email)) return 'Masukkan email yang valid.';
                    return '';
                },

                setTipe(value) {
                    this.tipe = value;
                    this.tipeOpen = false;
                    this.suggestions = [];
                    this.openSuggestions = false;
                    if (this.nama.trim().length >= 2) {
                        this.fetchSuggestions();
                    }
                    this.$nextTick(() => window.renderLucide?.());
                },

                async fetchSuggestions() {
                    const query = this.nama.trim();
                    if (query.length < 2) {
                        this.suggestions = [];
                        this.openSuggestions = false;
                        return;
                    }

                    try {
                        const url = new URL(@json(route('login.suggest-names')));
                        url.searchParams.set('q', query);
                        url.searchParams.set('tipe', this.tipe);

                        const response = await fetch(url);
                        if (!response.ok) {
                            this.suggestions = [];
                            return;
                        }

                        this.suggestions = await response.json();
                        this.openSuggestions = this.suggestions.length > 0;
                    } catch {
                        this.suggestions = [];
                        this.openSuggestions = false;
                    }
                },

                selectSuggestion(name) {
                    this.nama = name;
                    this.openSuggestions = false;
                    this.suggestions = [];
                },

                closeSuggestionsDelayed() {
                    setTimeout(() => {
                        this.openSuggestions = false;
                    }, 150);
                },

                validateEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                },

                submit(event) {
                    this.touched.nama = true;
                    this.touched.email = true;

                    if (this.showNamaError || this.showEmailError) {
                        event.preventDefault();
                        return;
                    }

                    this.isLoading = true;
                },

                init() {
                    this.$nextTick(() => window.renderLucide?.());
                },
            };
        }
    </script>
</x-layouts.auth>
