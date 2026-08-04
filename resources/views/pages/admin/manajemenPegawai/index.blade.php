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
                <span>Manajemen Akun</span>
                <span>›</span>
                <span>Kelola Akun Pegawai</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Kelola Akun Pegawai</h1>
            <p class="text-sm text-slate-500">
                Kelola akun pegawai yang terdaftar di sistem
            </p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.manajemenPegawai.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <i data-lucide="search"
                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama pegawai..."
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
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                No
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Nama
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Email
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                NIP
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Jenis Pegawai
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Departemen
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Aksi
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
                                        {{ $jenisPegawaiLabels[$item->jenis_pegawai] ?? ($item->jenis_pegawai ?? '-') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $item->departemen?->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div x-data="{
                                        open: false,
                                        originalDepartemenId: @js((string) ($item->departemen_id ?? '')),
                                        departemenId: @js((string) ($item->departemen_id ?? '')),
                                    }">
                                        <button type="button" @click="open = true; departemenId = originalDepartemenId"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </button>

                                        <div x-show="open" x-cloak
                                            class="fixed inset-0 z-50 flex items-center justify-center">
                                            <div class="absolute inset-0 bg-slate-900/40" @click="open = false"></div>
                                            <div
                                                class="relative mx-4 w-full max-w-lg rounded-2xl bg-white p-5 shadow-xl sm:p-6">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <h2 class="text-lg font-semibold text-slate-900">Kelola Akun
                                                            Pegawai</h2>
                                                        <p class="mt-1 text-sm text-slate-500">
                                                            {{ $item->user?->nama ?? '-' }}
                                                        </p>
                                                    </div>
                                                    <button type="button" @click="open = false"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:bg-slate-100">
                                                        <i data-lucide="x" class="h-4 w-4"></i>
                                                    </button>
                                                </div>

                                                <form method="POST"
                                                    action="{{ route('admin.manajemenPegawai.update', $item) }}"
                                                    class="mt-5 space-y-4"
                                                    @submit="
                                                        if (departemenId === originalDepartemenId) {
                                                            $event.preventDefault();
                                                            open = false;
                                                            return;
                                                        }
                                                        if (!confirm('Lakukan perubahan departemen?')) {
                                                            $event.preventDefault();
                                                        }
                                                    ">
                                                    @csrf
                                                    @method('PUT')
                                                    @if ($search)
                                                        <input type="hidden" name="search" value="{{ $search }}">
                                                    @endif
                                                    @if (request('page'))
                                                        <input type="hidden" name="page"
                                                            value="{{ request('page') }}">
                                                    @endif

                                                    <div class="grid gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm">
                                                        <div class="flex justify-between gap-4">
                                                            <span class="text-slate-500">Email</span>
                                                            <span
                                                                class="text-right font-medium text-slate-900">{{ $item->user?->email ?? '-' }}</span>
                                                        </div>
                                                        <div class="flex justify-between gap-4">
                                                            <span class="text-slate-500">NIP</span>
                                                            <span
                                                                class="font-medium text-slate-900">{{ $item->nip }}</span>
                                                        </div>
                                                        <div class="flex justify-between gap-4">
                                                            <span class="text-slate-500">Jenis Pegawai</span>
                                                            <span class="font-medium text-slate-900"
                                                                x-text="departemenId ? 'Staff' : 'Dosen'">
                                                                {{ $item->departemen_id ? 'Staff' : 'Dosen' }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label for="departemen-{{ $item->id }}"
                                                            class="text-sm font-medium text-slate-700">Departemen</label>
                                                        <select id="departemen-{{ $item->id }}" name="departemen_id"
                                                            x-model="departemenId"
                                                            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                                            <option value="">Tidak berada di departemen</option>
                                                            @foreach ($departemen as $dept)
                                                                <option value="{{ $dept->id }}"
                                                                    @selected($item->departemen_id == $dept->id)>
                                                                    {{ $dept->nama }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <p class="mt-2 text-xs text-slate-500">
                                                            Pegawai yang masuk departemen otomatis menjadi Staff.
                                                            Tanpa departemen, jenis pegawai menjadi Dosen.
                                                        </p>
                                                    </div>

                                                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                        <button type="button" @click="open = false"
                                                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                                                            :disabled="departemenId === originalDepartemenId"
                                                            :class="departemenId === originalDepartemenId ? 'cursor-not-allowed opacity-50' : ''">
                                                            Simpan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-500">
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
