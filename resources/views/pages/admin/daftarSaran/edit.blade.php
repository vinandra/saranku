<x-layouts.app title="Edit Saran">
    @php
        $statusLabels = [
            'new' => 'Baru',
            'read' => 'Dibaca',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
        ];
    @endphp

    <div class="space-y-6" x-data="{
        deleteOpen: false,
        cancelMessage: '',
        showCancelMessage() {
            this.cancelMessage = 'Penghapusan saran dibatalkan.';
            setTimeout(() => this.cancelMessage = '', 4000);
        }
    }">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div x-show="cancelMessage" x-cloak x-transition
            class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            <span x-text="cancelMessage"></span>
        </div>

        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <span>Dashboard</span>
                <span>›</span>
                <a href="{{ route('admin.daftarSaran.index') }}" class="hover:text-slate-700">Daftar Saran</a>
                <span>›</span>
                <span>Edit Saran</span>
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">Edit Saran</h1>
            <p class="text-sm text-slate-500">
                Lihat detail saran, ubah departemen, atau hapus saran
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Data Saran</h2>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">ID</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $daftarSaran->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $statusLabels[$daftarSaran->status] ?? $daftarSaran->status }}
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Isi Saran</dt>
                            <dd class="mt-1 whitespace-pre-line rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-3 text-sm leading-relaxed text-slate-800">
                                {{ $daftarSaran->content }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pengirim</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $daftarSaran->user?->nama ?? 'Anonim' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Email</dt>
                            <dd class="mt-1 text-sm text-slate-900">{{ $daftarSaran->user?->email ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Diterima</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $daftarSaran->created_at?->format('d/m/Y, H:i') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Diperbarui</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $daftarSaran->updated_at?->format('d/m/Y, H:i') }}
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tanggapan Staff</dt>
                            <dd class="mt-1 text-sm text-slate-900">
                                {{ $daftarSaran->response_text ?? 'Belum ada tanggapan.' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Lampiran</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">Bukti Foto</p>
                            @if ($daftarSaran->photo_proof)
                                <img src="{{ asset('storage/' . $daftarSaran->photo_proof) }}" alt="Bukti foto"
                                    class="h-48 w-full rounded-xl border border-slate-200 object-cover">
                            @else
                                <div
                                    class="flex h-48 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                    Tidak ada bukti foto.
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-medium uppercase tracking-wide text-slate-500">Foto Tanggapan</p>
                            @if ($daftarSaran->response_photo)
                                <img src="{{ asset('storage/' . $daftarSaran->response_photo) }}" alt="Foto tanggapan"
                                    class="h-48 w-full rounded-xl border border-slate-200 object-cover">
                            @else
                                <div
                                    class="flex h-48 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                                    Belum ada foto tanggapan.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Klasifikasi</h2>
                    @if ($daftarSaran->klasifikasi->isNotEmpty())
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">ID</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Model</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Label</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Sub Label</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Subsub Label</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Skor</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Sentimen</th>
                                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($daftarSaran->klasifikasi as $klasifikasi)
                                        <tr>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->id }}</td>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->model }}</td>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->label }}</td>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->sub_label ?? '-' }}</td>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->subsub_label ?? '-' }}</td>
                                            <td class="px-3 py-3 text-slate-700">
                                                {{ $klasifikasi->model_score !== null ? number_format($klasifikasi->model_score, 4) : '-' }}
                                            </td>
                                            <td class="px-3 py-3 text-slate-700">{{ $klasifikasi->sentimen ?? '-' }}</td>
                                            <td class="px-3 py-3 text-slate-500">
                                                {{ $klasifikasi->created_at?->format('d/m/Y, H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-slate-500">Belum ada data klasifikasi.</p>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <form method="POST" action="{{ route('admin.daftarSaran.update', $daftarSaran) }}"
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    x-data="{
                        original: @js((string) ($daftarSaran->departemen_id ?? '')),
                        selected: @js((string) ($daftarSaran->departemen_id ?? '')),
                    }"
                    @submit="
                        if (selected === original) {
                            $event.preventDefault();
                            return;
                        }
                        if (!confirm('Lakukan perubahan departemen?')) {
                            $event.preventDefault();
                        }
                    ">
                    @csrf
                    @method('PUT')

                    <h2 class="text-sm font-semibold text-slate-900">Ubah Departemen</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Label klasifikasi terbaru akan disesuaikan dengan mapping departemen.
                    </p>

                    <div class="mt-4">
                        <label for="departemen_id" class="text-xs font-medium uppercase tracking-wide text-slate-500">
                            Departemen
                        </label>
                        <select id="departemen_id" name="departemen_id" x-model="selected"
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200">
                            @foreach ($departemen as $dept)
                                <option value="{{ $dept->id }}" @selected($daftarSaran->departemen_id === $dept->id)>
                                    {{ $dept->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('departemen_id')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 text-xs text-slate-600">
                        <p class="font-medium text-slate-700">Label saat ini</p>
                        <p class="mt-1">{{ $daftarSaran->klasifikasiTerbaru?->label ?? '-' }}</p>
                    </div>

                    <button type="submit"
                        class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="selected === original">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan Perubahan
                    </button>
                </form>

                <div class="rounded-2xl border border-red-200 bg-red-50/50 p-5">
                    <h2 class="text-sm font-semibold text-red-700">Hapus Saran</h2>
                    <p class="mt-1 text-xs text-red-600/80">
                        Saran beserta seluruh riwayat klasifikasinya akan dihapus permanen.
                    </p>
                    <button type="button" @click="deleteOpen = true"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                        Hapus Saran
                    </button>
                </div>

                <a href="{{ route('admin.daftarSaran.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <div x-show="deleteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
            <div class="absolute inset-0 bg-slate-900/40" @click="deleteOpen = false; showCancelMessage()"></div>
            <div class="relative mx-4 w-full max-w-md overflow-hidden rounded-2xl bg-white p-5 shadow-xl">
                <div class="flex items-start gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-600">
                        <i data-lucide="triangle-alert" class="h-5 w-5"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-semibold text-red-600">Hapus Saran</h2>
                        <p class="mt-1 text-sm text-slate-500">Konfirmasi penghapusan</p>
                    </div>
                    <button type="button" @click="deleteOpen = false; showCancelMessage()"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                        aria-label="Tutup">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-slate-600">
                    Apakah Anda yakin ingin menghapus saran ini? Data saran beserta klasifikasinya akan dihapus
                    permanen dan tidak dapat dikembalikan.
                </p>

                <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
                    <button type="button" @click="deleteOpen = false; showCancelMessage()"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('admin.daftarSaran.destroy', $daftarSaran) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 sm:w-auto">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
