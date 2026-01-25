<x-layouts.auth title="Register" class="py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-[600px] space-y-8">

        <!-- Header Section -->
        <div class="text-center">
            <!-- Logo Icon -->
            <div class="flex justify-center mb-6">
                <i data-lucide="navigation" class="h-8 w-8 text-white fill-white transform rotate-45"
                    style="transform: rotate(45deg);"></i>
            </div>

            <!-- Heading -->
            <h2 class="text-2xl font-semibold tracking-tight text-white">
                Create an account
            </h2>

            <!-- Subtitle -->
            <p class="mt-2 text-sm text-zinc-400">
                Enter your details below to create your account
            </p>
        </div>

        <!-- Form Section -->
        <div class="bg-black/50 sm:rounded-lg" x-data="signupForm()">
            <form class="mt-8 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2" @submit.prevent="submit">

                <!-- Nama Lengkap (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="nama" class="block text-sm font-medium leading-6 text-white mb-2">Nama
                        Lengkap</label>
                    <div class="relative">
                        <input id="nama" name="nama" type="text" autocomplete="name"
                            placeholder="Rahendra Maheshwari" x-model="formData.nama"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 px-3 text-white shadow-sm placeholder:text-zinc-600 focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                </div>

                <!-- NIM (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="nim" class="block text-sm font-medium leading-6 text-white mb-2">NIM</label>
                    <div class="relative">
                        <input id="nim" name="nim" type="text" placeholder="A11.2022.123456"
                            x-model="formData.nim"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 px-3 text-white shadow-sm placeholder:text-zinc-600 focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                </div>

                <!-- Email (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium leading-6 text-white mb-2">Email</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email"
                            placeholder="111202212340@gmail.com" x-model="formData.email" @blur="touched.email = true"
                            @input="touched.email = true"
                            :class="showEmailError ? 'border-red-500 focus:border-red-500 focus:ring-red-500' :
                                'border-zinc-800 focus:border-white focus:ring-white'"
                            class="block w-full rounded-md border bg-transparent py-2.5 px-3 text-white shadow-sm placeholder:text-zinc-600 focus:ring-1 sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                    <p x-show="showEmailError" x-cloak class="mt-1 text-xs text-red-500" x-text="emailErrorMessage"></p>
                </div>

                <!-- Password -->
                <div class="sm:col-span-1">
                    <label for="password" class="block text-sm font-medium leading-6 text-white mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                            placeholder="........" x-model="formData.password"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm placeholder:text-zinc-600 focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500 hover:text-white focus:outline-none cursor-pointer"
                            tabindex="-1">
                            <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="sm:col-span-1">
                    <label for="confirm-password" class="block text-sm font-medium leading-6 text-white mb-2">Confirm
                        Password</label>
                    <div class="relative">
                        <input id="confirm-password" name="confirm-password"
                            :type="showConfirmPassword ? 'text' : 'password'" placeholder="........"
                            x-model="formData.confirmPassword"
                            :class="{
                                'border-red-500 focus:border-red-500 focus:ring-red-500': !passwordsMatch && formData
                                    .confirmPassword
                            }"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm placeholder:text-zinc-600 focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500 hover:text-white focus:outline-none cursor-pointer"
                            tabindex="-1">
                            <i :data-lucide="showConfirmPassword ? 'eye-off' : 'eye'" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <p x-show="!passwordsMatch && formData.confirmPassword" x-cloak class="mt-1 text-xs text-red-500">
                        Passwords do not match</p>
                </div>

                <!-- Jenis Kelamin -->
                <div class="sm:col-span-1">
                    <label for="gender" class="block text-sm font-medium leading-6 text-white mb-2">Jenis
                        Kelamin</label>
                    <div class="relative">
                        <select id="gender" name="gender" x-model="formData.gender"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih jenis
                                kelamin</option>
                            <option value="L" class="bg-zinc-900">Laki-laki</option>
                            <option value="P" class="bg-zinc-900">Perempuan</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Date of Birth -->
                <div class="sm:col-span-1">
                    <label for="dob" class="block text-sm font-medium leading-6 text-white mb-2">Date of
                        Birth</label>
                    <div class="relative">
                        <input id="dob" name="dob" type="date" x-model="formData.dob"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 px-3 text-white shadow-sm placeholder:text-zinc-600 focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none [&::-webkit-calendar-picker-indicator]:opacity-0 [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:w-full">
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
                            <i data-lucide="calendar" class="h-4 w-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Fakultas -->
                <div class="sm:col-span-1">
                    <label for="fakultas" class="block text-sm font-medium leading-6 text-white mb-2">Fakultas</label>
                    <div class="relative">
                        <select id="fakultas" name="fakultas" x-model="formData.fakultas"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih fakultas
                            </option>
                            <option value="ilkom" class="bg-zinc-900">Ilmu Komputer</option>
                            <option value="ekonomi" class="bg-zinc-900">Ekonomi & Bisnis</option>
                            <option value="teknik" class="bg-zinc-900">Teknik</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Prodi -->
                <div class="sm:col-span-1">
                    <label for="prodi" class="block text-sm font-medium leading-6 text-white mb-2">Prodi</label>
                    <div class="relative">
                        <select id="prodi" name="prodi" x-model="formData.prodi"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih program
                                studi</option>
                            <option value="ti" class="bg-zinc-900">Teknik Informatika</option>
                            <option value="si" class="bg-zinc-900">Sistem Informasi</option>
                            <option value="dkv" class="bg-zinc-900">Desain Komunikasi Visual</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Status (Full Width) -->
                <div class="sm:col-span-2">
                    <label for="status" class="block text-sm font-medium leading-6 text-white mb-2">Status</label>
                    <div class="relative">
                        <select id="status" name="status" x-model="formData.status"
                            class="block w-full rounded-md border border-zinc-800 bg-transparent py-2.5 pl-3 pr-10 text-white shadow-sm focus:border-white focus:ring-1 focus:ring-white sm:text-sm sm:leading-6 transition-colors outline-none">
                            <option value="" disabled selected class="bg-zinc-900 text-zinc-500">Pilih status
                            </option>
                            <option value="mahasiswa" class="bg-zinc-900">Mahasiswa</option>
                            <option value="dosen" class="bg-zinc-900">Dosen</option>
                            <option value="alumni" class="bg-zinc-900">Alumni</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-500">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="sm:col-span-2 mt-4">
                    <button type="submit" :disabled="isLoading || !passwordsMatch"
                        class="flex w-full justify-center rounded-md bg-white px-3 py-2.5 text-sm font-semibold leading-6 text-black shadow-[0_0_0_1px_rgba(255,255,255,0.1)] hover:bg-zinc-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white disabled:opacity-70 disabled:cursor-not-allowed transition-all">
                        <span x-show="!isLoading">Create account</span>
                        <div x-show="isLoading" x-cloak class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg"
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

            <p class="mt-8 text-center text-sm text-zinc-400">
                Already have an account?
                <a href="{{ route('login') }}"
                    class="font-medium leading-6 text-white hover:underline underline-offset-4">Log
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
                    nama: '',
                    nim: '',
                    email: '',
                    password: '',
                    confirmPassword: '',
                    gender: '',
                    dob: '',
                    fakultas: '',
                    prodi: '',
                    status: ''
                },
                touched: {
                    email: false
                },
                showPassword: false,
                showConfirmPassword: false,
                isLoading: false,

                get passwordsMatch() {
                    if (this.formData.confirmPassword === '') return true; // Don't show error if empty
                    return this.formData.password === this.formData.confirmPassword;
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

                submit() {
                    this.touched.email = true;

                    if (this.showEmailError) {
                        return;
                    }

                    if (!this.passwordsMatch) {
                        alert("Passwords do not match!");
                        return;
                    }

                    this.isLoading = true;

                    console.log('Form Submitted', this.formData);

                    // Simulate API Call
                    setTimeout(() => {
                        this.isLoading = false;
                        alert('Account created successfully!');
                    }, 1500);
                }
            }
        }
    </script>
</x-layouts.auth>
