<x-layouts.auth title="Register" class="py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-[600px] space-y-8">

        <!-- Header Section -->
        <div class="text-center">
            <!-- Logo Icon -->
            <div class="flex justify-center mb-6">
                <i data-lucide="navigation" class="h-8 w-8 text-slate-900 transform rotate-45"
                    style="transform: rotate(45deg);"></i>
            </div>

            <!-- Heading -->
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Create an account
            </h2>

            <!-- Subtitle -->
            <p class="mt-2 text-sm text-slate-500">
                Enter your details below to create your account
            </p>
        </div>

        <!-- Form Section -->
        <div class="rounded-2xl" x-data="signupForm()">
            <form action="{{ route('register.perform') }}" method="POST"
                class="mt-8 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2" @submit="submit($event)">
                @csrf
                <!-- Nama Lengkap (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="nama" class="block text-sm font-medium leading-6 text-slate-700 mb-2">Nama
                        Lengkap</label>
                    <div class="relative">
                        <input id="nama" name="nama" type="text" autocomplete="name"
                            placeholder="Rahendra Maheshwari" x-model="formData.nama"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                    @error('nama')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIM (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="nim" class="block text-sm font-medium leading-6 text-slate-700 mb-2">NIM</label>
                    <div class="relative">
                        <input id="nim" name="nim" type="text" placeholder="A11.2022.123456"
                            x-model="formData.nim"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                    @error('nim')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium leading-6 text-slate-700 mb-2">Email</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email"
                            placeholder="111202212340@gmail.com" x-model="formData.email" @blur="touched.email = true"
                            @input="touched.email = true"
                            :class="showEmailError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' :
                                'border-slate-200 focus:border-slate-400 focus:ring-slate-200'"
                            class="block w-full rounded-md border bg-white py-2.5 px-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:ring-1 sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                    <p x-show="showEmailError" x-cloak class="mt-1 text-xs text-red-500" x-text="emailErrorMessage"></p>
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="sm:col-span-1">
                    <label for="password"
                        class="block text-sm font-medium leading-6 text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                            placeholder="........" x-model="formData.password"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 pl-3 pr-10 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 focus:outline-none cursor-pointer"
                            tabindex="-1">
                            <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="h-4 w-4"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="sm:col-span-1">
                    <label for="password_confirmation"
                        class="block text-sm font-medium leading-6 text-slate-700 mb-2">Confirm
                        Password</label>
                    <div class="relative">
                        <input id="password_confirmation" name="password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'" placeholder="........"
                            x-model="formData.password_confirmation"
                            :class="{
                                'border-red-500 focus:border-red-500 focus:ring-red-500': !passwordsMatch && formData
                                    .password_confirmation
                            }"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 pl-3 pr-10 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 focus:outline-none cursor-pointer"
                            tabindex="-1">
                            <i :data-lucide="showConfirmPassword ? 'eye-off' : 'eye'" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <p x-show="!passwordsMatch && formData.password_confirmation" x-cloak
                        class="mt-1 text-xs text-red-500">
                        Passwords do not match</p>
                    @error('password_confirmation')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div class="sm:col-span-1">
                    <label for="jenis_kelamin" class="block text-sm font-medium leading-6 text-slate-700 mb-2">Jenis
                        Kelamin</label>
                    <div class="relative">
                        <select id="jenis_kelamin" name="jenis_kelamin" x-model="formData.jenis_kelamin"
                            style="appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled @selected(old('jenis_kelamin') == null)
                                class="bg-white text-slate-500">Pilih jenis
                                kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin') == 'L') class="bg-white">Laki Laki</option>
                            <option value="P" @selected(old('jenis_kelamin') == 'P') class="bg-white">Perempuan</option>
                        </select>
                    </div>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div class="sm:col-span-1">
                    <label for="tanggal_lahir" class="block text-sm font-medium leading-6 text-slate-700 mb-2">
                        Date of Birth
                    </label>
                    <div class="relative">
                        <input
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            type="date"
                            x-model="formData.tanggal_lahir"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 pl-3 pr-10 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none"
                        >
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 focus:outline-none"
                            onclick="document.getElementById('tanggal_lahir')?.showPicker?.()"
                            tabindex="-1"
                        >
                            <i data-lucide="calendar" class="h-4 w-4"></i>
                        </button>
                    </div>
                    @error('tanggal_lahir')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fakultas -->
                <div class="sm:col-span-1">
                    <label for="fakultas"
                        class="block text-sm font-medium leading-6 text-slate-700 mb-2">Fakultas</label>
                    <div class="relative">
                        <select id="fakultas" name="fakultas" x-model="formData.fakultas"
                            style="appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled @selected(old('fakultas') == null)
                                class="bg-white text-slate-500">Pilih fakultas
                            </option>
                            @foreach ([(object) ['label' => 'Falkultas Ilmu Komputer', 'value' => 'FIK'], (object) ['label' => 'Falkultas Ekonomi & Budaya', 'value' => 'FEB'], (object) ['label' => 'Falkultas Kesehatan', 'value' => 'FKes'], (object) ['label' => 'Falkultas Teknologi', 'value' => 'FT'], (object) ['label' => 'Falkultas Kedokteran', 'value' => 'FK']] as $item)
                                <option value="{{ $item->value }}" @selected(old('fakultas') == $item->value) class="bg-white">
                                    {{ $item->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('fakultas')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prodi -->
                <div class="sm:col-span-1">
                    <label for="prodi"
                        class="block text-sm font-medium leading-6 text-slate-700 mb-2">Prodi</label>
                    <div class="relative">
                        <select id="prodi" name="prodi" x-model="formData.prodi"
                            style="appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled @selected(old('prodi') == null)
                                class="bg-white text-slate-500">Pilih program
                                studi</option>
                            @foreach ([
        (object)
[
            'label' => 'Teknik Informatika',
            'value' => 'Teknik Informatika',
        ],
        (object) [
            'label' => 'Sistem Informasi',
            'value' => 'Sistem Informasi',
        ],
        (object) [
            'label' => 'Desain Komunikasi Visual',
            'value' => 'Desain Komunikasi Visual',
        ],
        (object) [
            'label' => 'Kesehatan Masyarakat',
            'value' => 'Kesehatan Masyarakat',
        ],
        (object) [
            'label' => 'Teknik Biomedis',
            'value' => 'Teknik Biomedis',
        ],
        (object) [
            'label' => 'Akutansi',
            'value' => 'Akutansi',
        ],
        (object) [
            'label' => 'Managen',
            'value' => 'Managen',
        ],
        (object) [
            'label' => 'Sastra Inggris',
            'value' => 'Sastra Inggris',
        ],
        (object) [
            'label' => 'Teknik Elektro',
            'value' => 'Teknik Elektro',
        ],
    ] as $item)
                                <option value="{{ $item->value }}" @selected(old('prodi') == $item->value) class="bg-white">
                                    {{ $item->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('prodi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="status_mahasiswa"
                        class="block text-sm font-medium leading-6 text-slate-700 mb-2">Status</label>
                    <div class="relative">
                        <select id="status_mahasiswa" name="status_mahasiswa" x-model="formData.status_mahasiswa"
                            style="appearance: auto; -webkit-appearance: auto; -moz-appearance: auto;"
                            class="block w-full rounded-md border border-slate-200 bg-white py-2.5 px-3 text-slate-900 shadow-sm focus:border-slate-400 focus:ring-1 focus:ring-slate-200 sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled @selected(old('status_mahasiswa') == null)
                                class="bg-white text-slate-500">Pilih status
                            </option>
                            @foreach ([
        (object)
[
            'label' => 'Aktif',
            'value' => 'aktif',
        ],
        (object) [
            'label' => 'Cuti',
            'value' => 'cuti',
        ],
        (object) [
            'label' => 'Lulus',
            'value' => 'lulus',
        ],
        (object) [
            'label' => 'Drop Out',
            'value' => 'dropout',
        ],
    ] as $item)
                                <option value="{{ $item->value }}" @selected(old('status_mahasiswa') == $item->value) class="bg-white">
                                    {{ $item->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('status_mahasiswa')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="sm:col-span-2 mt-4">
                    <button type="submit" :disabled="isLoading || !passwordsMatch"
                        class="flex w-full justify-center rounded-md bg-slate-900 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:opacity-70 disabled:cursor-not-allowed transition-all">
                        <span x-show="!isLoading">Create account</span>
                        <div x-show="isLoading" x-cloak class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Creating account...
                        </div>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}"
                    class="font-medium leading-6 text-slate-900 hover:underline underline-offset-4">Log
                    in</a>
            </p>
        </div>
    </div>

    <script>
        // Init Lucide icons
        lucide.createIcons();

        function signupForm() {
            return {
                formData: {
                    nama: @json(old('nama', '')),
                    nim: @json(old('nim', '')),
                    email: @json(old('email', '')),
                    password: '',
                    password_confirmation: '',
                    jenis_kelamin: @json(old('jenis_kelamin', '')),
                    tanggal_lahir: @json(old('tanggal_lahir', '')),
                    fakultas: @json(old('fakultas', '')),
                    prodi: @json(old('prodi', '')),
                    status_mahasiswa: @json(old('status_mahasiswa', ''))
                },
                touched: {
                    email: false
                },
                showPassword: false,
                showConfirmPassword: false,
                isLoading: false,

                get passwordsMatch() {
                    if (this.formData.password_confirmation === '') return true; // Don't show error if empty
                    return this.formData.password === this.formData.password_confirmation;
                },

                get showEmailError() {
                    return this.touched.email && (this.formData.email === '' || !this.validateEmail(this.formData
                        .email));
                },

                get emailErrorMessage() {
                    if (this.formData.email === '') return 'Email is required.';
                    if (!this.validateEmail(this.formData.email)) return 'Please enter a valid email address.';
                    return '';
                },

                validateEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                },

                submit(event) {
                    this.touched.email = true;

                    if (this.showEmailError) {
                        event.preventDefault();
                        return;
                    }

                    if (!this.passwordsMatch) {
                        event.preventDefault();
                        return;
                    }

                    this.isLoading = true;
                }
            }
        }
    </script>
</x-layouts.auth>
