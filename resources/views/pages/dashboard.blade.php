<x-layouts.app title="Dashboard {{ optional(auth()->user()->staff)->jenis_staff ?? auth()->user()->role }}">
    <h1>ini adalah halaman dashboard
        {{ 'staff ' . optional(auth()->user()->staff)->jenis_staff ?? auth()->user()->role . '/dashboard' }}</h1>
</x-layouts.app>
