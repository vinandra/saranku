<x-layouts.auth title="Login">

    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8 w-full max-w-[400px]">

        <div class="sm:mx-auto sm:w-full sm:max-w-sm text-center mb-8">
            <!-- Logo Icon -->
            <div class="flex justify-center mb-6">
                <i data-lucide="navigation" class="h-8 w-8 text-slate-900 transform rotate-45"
                    style="transform: rotate(45deg);"></i>
            </div>

            <!-- Heading -->
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Log in to your account
            </h2>

            <!-- Subtitle -->
            <p class="mt-2 text-sm text-slate-500">
                Enter your email and password below to log in
            </p>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-sm" x-data="loginForm()">
            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="{{ route('login.perform') }}" method="POST" class="space-y-4"
                @submit="submit($event)">
                @csrf
                <!-- Email Input -->
                <div>
                    <label id="email" for="email" class="sr-only">Email address</label>
                    <!-- Hidden label for accessibility/design match -->
                    <p class="block text-sm font-medium leading-6 text-slate-700 mb-2">Email address</p>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email"
                            placeholder="m@example.com" x-model="email" @blur="touched.email = true"
                            @input="touched.email = true"
                            :class="{
                                'border-red-500 focus:ring-red-200': showEmailError,
                                'border-slate-200 focus:ring-slate-200': !
                                    showEmailError
                            }"
                            class="block w-full rounded-md border bg-white py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-transparent placeholder:text-slate-400 focus:ring-1 focus:ring-inset sm:text-sm sm:leading-6 transition-colors outline-none">
                    </div>
                    <p x-show="showEmailError" x-cloak class="mt-1 text-xs text-red-500" x-text="emailErrorMessage"></p>
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label id="password" for="password"
                            class="block text-sm font-medium leading-6 text-slate-700">Password</label>
                        <div class="text-sm">
                            <a href="#"
                                class="font-medium text-slate-500 hover:text-slate-900 underline-offset-4 hover:underline">Forgot
                                password?</a>
                        </div>
                    </div>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                            autocomplete="current-password" placeholder="" x-model="password"
                            @blur="touched.password = true" @input="touched.password = true"
                            :class="{
                                'border-red-500 focus:ring-red-200': showPasswordError,
                                'border-slate-200 focus:ring-slate-200':
                                    !showPasswordError
                            }"
                            class="block w-full rounded-md border bg-white py-2.5 pl-3 pr-10 text-slate-900 shadow-sm ring-1 ring-inset ring-transparent placeholder:text-slate-400 focus:ring-1 focus:ring-inset sm:text-sm sm:leading-6 transition-colors outline-none">
                        <!-- Show/Hide Password Button -->
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 focus:outline-none cursor-pointer"
                            tabindex="-1">
                            <span x-show="!showPassword">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </span>
                            <span x-show="showPassword" x-cloak>
                                <i data-lucide="eye-off" class="h-4 w-4"></i>
                            </span>
                        </button>
                    </div>
                    <p x-show="showPasswordError" x-cloak class="mt-1 text-xs text-red-500">Password is required.</p>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 rounded border-slate-300 bg-white text-slate-900 focus:ring-offset-white focus:ring-slate-900 accent-slate-900">
                    <label for="remember" class="ml-2 block text-sm text-slate-700">Remember me</label>
                </div>

                <!-- Login Button -->
                <div>
                    <button type="submit" :disabled="isLoading"
                        class="flex w-full justify-center rounded-md bg-slate-900 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:opacity-70 disabled:cursor-not-allowed transition-all mt-6">
                        <span x-show="!isLoading">Log in</span>
                        <div x-show="isLoading" x-cloak class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Signing in...
                        </div>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register') }}"
                    class="font-medium leading-6 text-slate-900 hover:underline underline-offset-4">Sign
                    up</a>
            </p>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                email: '',
                password: '',
                showPassword: false,
                isLoading: false,
                touched: {
                    email: false,
                    password: false
                },

                get showEmailError() {
                    return this.touched.email && (this.email === '' || !this.validateEmail(this.email));
                },

                get emailErrorMessage() {
                    if (this.email === '') return 'Email is required.';
                    if (!this.validateEmail(this.email)) return 'Please enter a valid email address.';
                    return '';
                },

                get showPasswordError() {
                    return this.touched.password && this.password === '';
                },

                validateEmail(email) {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return re.test(email);
                },

                submit(event) {
                    this.touched.email = true;
                    this.touched.password = true;

                    if (this.showEmailError || this.showPasswordError) {
                        event.preventDefault();
                        return;
                    }

                    this.isLoading = true;
                }
            }
        }
    </script>
</x-layouts.auth>
