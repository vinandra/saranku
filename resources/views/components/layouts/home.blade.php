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
        <header class="border-b border-slate-100 bg-white">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4">
                <div class="flex items-center gap-2 text-slate-900">
                    <img src="{{ asset('img/icon/UdinusLogo.png') }}" alt="Logo Universitas Dian Nuswantoro"
                        class="h-9 w-9 shrink-0 object-contain">
                    <span class="text-sm font-semibold">SaranKu</span>
                </div>
                <nav class="hidden items-center gap-6 text-sm text-slate-500 md:flex">
                    <a href="#" class="hover:text-slate-900">Tentang</a>
                    <a href="#" class="hover:text-slate-900">Fitur</a>
                    <a href="#" class="hover:text-slate-900">Panduan</a>
                    <a href="#" class="hover:text-slate-900">Layanan</a>
                </nav>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900">Log in</a>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-slate-900 px-4 py-2 text-white hover:bg-slate-800">Sign up</a>
                </div>
            </div>
        </header>

        {{ $slot }}
    </div>
</body>

</html>
