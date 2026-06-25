<!DOCTYPE html>
<html lang="en" class="h-full bg-white">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon/UdinusLogo-icon.png') }}">
    <title>{{ $title ?? 'Login' }}</title>
    <x-meta.open-graph
        :title="($title ?? 'Login') . ' | SaranDinus'"
        description="Masuk ke SaranDinus untuk mengelola saran dan keluhan kampus Universitas Dian Nuswantoro."
    />
    @vite(['resources/css/app.css', 'resources/js/alpine.js', 'resources/js/lucide.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Fallback kritis jika Tailwind/Vite gagal dimuat saat production */
        .auth-beranda-link {
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
        }

        .auth-beranda-link:hover {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .auth-page-center {
            display: flex;
            min-height: 100vh;
            width: 100%;
            align-items: flex-start;
            justify-content: center;
            padding: 3.5rem 1rem 2rem;
        }

        @media (min-width: 640px) {
            .auth-page-center {
                align-items: center;
                padding-top: 2rem;
            }
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            caret-color: #0f172a;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
    </style>
</head>

<body {{ $attributes->class('relative min-h-screen antialiased bg-slate-50 text-slate-900 overflow-y-auto') }}>
    <x-preloader />

    <a href="{{ route('home') }}"
        class="auth-beranda-link absolute top-4 left-4 z-10 inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"
            aria-hidden="true">
            <path d="m12 19-7-7 7-7" />
            <path d="M19 12H5" />
        </svg>
        Beranda
    </a>

    <div class="auth-page-center flex w-full items-start justify-center sm:items-center">
        {{ $slot }}
    </div>

    {!! app('flasher')->render() !!}

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</body>

</html>
