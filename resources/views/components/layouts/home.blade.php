<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon/UdinusLogo.png') }}">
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
        @php
            $homeNavItems = [
                'Tentang' => route('about'),
                'Fitur' => route('features'),
                'Panduan' => route('guide'),
                'Layanan' => route('service'),
            ];
        @endphp

        <div x-data="{ mobileNavOpen: false }" @keydown.escape.window="mobileNavOpen = false">
            <header class="sticky top-0 z-30 border-b border-blue-900/40 bg-blue-800 shadow-sm">
                <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
                    <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-white">
                        <img src="{{ asset('img/icon/UdinusLogo.png') }}" alt="Logo Universitas Dian Nuswantoro"
                            class="h-9 w-9 shrink-0 rounded-full bg-white object-contain p-0.5">
                        <span class="text-base font-semibold tracking-tight">SaranDinus</span>
                    </a>

                    <nav class="hidden items-center gap-1 md:flex">
                        @foreach ($homeNavItems as $label => $navRoute)
                            <a href="{{ $navRoute }}"
                                class="rounded-md px-3 py-2 text-sm font-medium text-blue-100 transition hover:bg-blue-700/60 hover:text-white {{ url()->current() === $navRoute ? 'bg-blue-700/60 text-white' : '' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="hidden items-center gap-2 md:flex sm:gap-3">
                        <a href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium text-blue-100 transition hover:bg-blue-700/60 hover:text-white">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-50">
                            Sign up
                        </a>
                    </div>

                    <button type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-600/60 text-blue-100 transition hover:bg-blue-700/60 hover:text-white md:hidden"
                        @click="mobileNavOpen = !mobileNavOpen; $nextTick(() => window.renderLucide?.())"
                        :aria-expanded="mobileNavOpen" aria-controls="home-mobile-nav" aria-label="Buka menu navigasi">
                        <span x-show="!mobileNavOpen">
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </span>
                        <span x-show="mobileNavOpen" x-cloak>
                            <i data-lucide="x" class="h-5 w-5"></i>
                        </span>
                    </button>
                </div>
            </header>

            <div x-show="mobileNavOpen" x-cloak x-transition.opacity
                class="fixed inset-0 z-40 bg-slate-900/50 md:hidden" @click="mobileNavOpen = false"></div>

            <aside id="home-mobile-nav" x-show="mobileNavOpen" x-cloak
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col bg-white shadow-xl md:hidden"
                @click.away="mobileNavOpen = false">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('img/icon/UdinusLogo.png') }}" alt="Logo Universitas Dian Nuswantoro"
                            class="h-9 w-9 shrink-0 rounded-full bg-white object-contain ring-1 ring-slate-200">
                        <div>
                            <p class="text-xs text-slate-500">Menu</p>
                            <p class="text-sm font-semibold text-slate-900">SaranDinus</p>
                        </div>
                    </div>
                    <button type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50"
                        @click="mobileNavOpen = false" aria-label="Tutup menu">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    @foreach ($homeNavItems as $label => $navRoute)
                        <a href="{{ $navRoute }}" @click="mobileNavOpen = false"
                            class="flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition {{ url()->current() === $navRoute ? 'bg-blue-800 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="space-y-2 border-t border-slate-100 p-4">
                    <a href="{{ route('login') }}" @click="mobileNavOpen = false"
                        class="flex w-full items-center justify-center rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" @click="mobileNavOpen = false"
                        class="flex w-full items-center justify-center rounded-full bg-blue-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900">
                        Sign up
                    </a>
                </div>
            </aside>
        </div>

        {{ $slot }}
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</body>

</html>
