<x-layouts.app title="Dashboard {{ auth()->user()->role->name }}">
    <h1>ini adalah halaman dashboard
        {{ auth()->user()->role->name }}</h1>
</x-layouts.app>
