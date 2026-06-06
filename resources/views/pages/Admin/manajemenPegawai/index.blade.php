<x-layouts.app title="Kelola Akun Pegawai">
    @php
        $jenisPegawaiLabels = [
            'staff' => 'Staff',
            'dosen' => 'Dosen',
        ];
    @endphp

    <div class="space-y-6">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Manajemen Pegawai</span>
                <span>›</span>
                <span>Kelola Akun Pegawai</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Kelola Akun Pegawai</h1>
            <p class="text-sm text-slate-500">
                Kelola akun pegawai yang terdaftar di sistem
            </p>
        </div>

        <form method="GET" action="{{ route('admin.manajemenPegawai.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <i data-lucide="search"
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama pegawai..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Cari
                </button>
                @if ($search)
                    <a href="{{ route('admin.manajemenPegawai.index') }}"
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
                                NIP
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Jenis Pegawai
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Departemen
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pegawai as $item)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $pegawai->firstItem() + $loop->index }}
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $item->user?->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->user?->email ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->nip }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $jenisPegawaiLabels[$item->jenis_pegawai] ?? $item->jenis_pegawai ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->departemen?->nama ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                    @if ($search)
                                        Tidak ada pegawai dengan nama "{{ $search }}".
                                    @else
                                        Belum ada pegawai terdaftar.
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
                @if ($pegawai->total() > 0)
                    Menampilkan {{ $pegawai->firstItem() }}–{{ $pegawai->lastItem() }} dari {{ $pegawai->total() }}
                    pegawai
                @endif
            </p>
            <div>
                {{ $pegawai->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
