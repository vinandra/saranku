<!DOCTYPE html>
<html lang="en" class="h-full bg-white">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon/UdinusLogo.png') }}">
    <title>{{ $title ?? 'Login' }}</title>
    @vite(['resources/css/app.css', 'resources/js/alpine.js', 'resources/js/lucide.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Inter', sans-serif;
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

<body
    {{ $attributes->class('relative min-h-screen antialiased bg-slate-50 text-slate-900 flex items-start sm:items-center justify-center overflow-y-auto') }}>
    <a href="{{ route('home') }}"
        class="absolute top-4 left-4 z-10 inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Beranda
    </a>
    {{ $slot }}
    {!! app('flasher')->render() !!}

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</body>

</html>
