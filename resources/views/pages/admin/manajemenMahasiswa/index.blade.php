<x-layouts.app title="Kelola Akun Mahasiswa">
    <div class="space-y-6">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Manajemen Akun</span>
                <span>›</span>
                <span>Kelola Akun Mahasiswa</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Kelola Akun Mahasiswa</h1>
            <p class="text-sm text-slate-500">
                Kelola akun mahasiswa yang terdaftar di sistem
            </p>
        </div>

        <form method="GET" action="{{ route('admin.manajemenMahasiswa.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <i data-lucide="search"
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama mahasiswa..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('admin.manajemenMahasiswa.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                No
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Nama
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Email
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                NIM
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Fakultas
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Prodi
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($mahasiswa as $item)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $mahasiswa->firstItem() + $loop->index }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $item->user?->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->user?->email ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->nim }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->fakultas ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->prodi ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $item->status_mahasiswa ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                    @if ($search)
                                        Tidak ada mahasiswa dengan nama "{{ $search }}".
                                    @else
                                        Belum ada mahasiswa terdaftar.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">
                @if ($mahasiswa->total() > 0)
                    Menampilkan {{ $mahasiswa->firstItem() }}–{{ $mahasiswa->lastItem() }} dari
                    {{ $mahasiswa->total() }} mahasiswa
                @endif
            </p>
            <div>
                {{ $mahasiswa->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
