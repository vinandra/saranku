<x-layouts.home>
    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
        <section
            class="relative overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white px-5 py-8 shadow-sm shadow-[#0F4C92]/5 sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute inset-0 rounded-3xl bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.06)_0,rgba(15,76,146,0.06)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                aria-hidden="true"></div>
            <div class="relative z-10 mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex rounded-full border border-[#CCDEFD] bg-[#CCDEFD]/50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#0F4C92]">
                    Panduan
                </span>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:mt-5 sm:text-4xl">
                    Panduan Penggunaan SaranDinus
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:mt-4 sm:text-base">
                    Ikuti langkah berikut untuk menyampaikan saran atau keluhan dengan benar dan cepat.
                </p>
            </div>
        </section>

        {{-- Tamu --}}
        <section class="mt-10 sm:mt-12">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-[#CCDEFD]/50 px-3 py-1 text-xs font-semibold uppercase text-[#0F4C92]">
                    Tanpa akun
                </span>
                <h2 class="w-full text-xl font-semibold text-slate-900 sm:w-auto sm:text-2xl">Kirim saran sebagai tamu</h2>
            </div>

            <ol class="mt-6 space-y-4">
                @foreach ([
                    ['icon' => 'navigation', 'title' => 'Buka halaman beranda', 'desc' => 'Kunjungi halaman utama SaranDinus dari menu atau tombol di navbar.'],
                    ['icon' => 'message-square', 'title' => 'Tulis saran Anda', 'desc' => 'Isi kolom saran dengan keluhan, aspirasi, atau laporan yang ingin disampaikan. Jelaskan secara singkat dan jelas.'],
                    ['icon' => 'image-plus', 'title' => 'Tambah foto (opsional)', 'desc' => 'Jika ada bukti visual, unggah foto melalui tombol "Tambah foto" sebelum mengirim.'],
                    ['icon' => 'check-circle', 'title' => 'Kirim saran', 'desc' => 'Tekan "Kirim saran". Saran akan diproses sebagai pengguna anonim dan diteruskan ke departemen terkait.'],
                ] as $index => $step)
                    <li
                        class="flex gap-4 rounded-2xl border border-[#CCDEFD] bg-white p-4 shadow-sm sm:p-5">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-800 text-sm font-bold text-white">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <i data-lucide="{{ $step['icon'] }}" class="h-4 w-4 shrink-0 text-[#0F4C92]"></i>
                                <h3 class="text-sm font-semibold text-slate-900 sm:text-base">{{ $step['title'] }}</h3>
                            </div>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Pengguna terdaftar --}}
        <section class="mt-12 sm:mt-14">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-blue-800/10 px-3 py-1 text-xs font-semibold uppercase text-blue-800">
                    Dengan akun
                </span>
                <h2 class="w-full text-xl font-semibold text-slate-900 sm:w-auto sm:text-2xl">Mahasiswa & pegawai terdaftar</h2>
            </div>

            <ol class="mt-6 space-y-4">
                @foreach ([
                    ['icon' => 'log-in', 'title' => 'Masuk ke akun', 'desc' => 'Login dengan nama dan email UDINUS. Pilih tipe Mahasiswa atau Pegawai sesuai status Anda.'],
                    ['icon' => 'layout-dashboard', 'title' => 'Buka dashboard', 'desc' => 'Setelah masuk, Anda diarahkan ke dashboard sesuai peran untuk mengelola saran.'],
                    ['icon' => 'list-checks', 'title' => 'Kelola saran', 'desc' => 'Buat saran baru, lihat riwayat, edit, atau hapus saran yang masih berstatus baru.'],
                    ['icon' => 'clock', 'title' => 'Pantau progres', 'desc' => 'Cek pembaruan status hingga saran ditindaklanjuti dan diselesaikan oleh pihak kampus.'],
                ] as $index => $step)
                    <li
                        class="flex gap-4 rounded-2xl border border-[#CCDEFD] bg-white p-4 shadow-sm sm:p-5">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0F4C92] text-sm font-bold text-white">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <i data-lucide="{{ $step['icon'] }}" class="h-4 w-4 shrink-0 text-[#0F4C92]"></i>
                                <h3 class="text-sm font-semibold text-slate-900 sm:text-base">{{ $step['title'] }}</h3>
                            </div>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="mt-10 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-5 sm:px-6">
            <div class="flex gap-3">
                <i data-lucide="circle-help" class="mt-0.5 h-5 w-5 shrink-0 text-amber-700"></i>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-amber-900 sm:text-base">Tips penulisan saran</h3>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-amber-800/90">
                        <li>Sertakan lokasi, waktu, dan detail kejadian bila relevan.</li>
                        <li>Hindari data pribadi orang lain yang tidak perlu.</li>
                        <li>Gunakan bahasa yang sopan dan objektif.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="mt-10 text-center sm:mt-12">
            <a href="{{ route('home') }}"
                class="inline-flex w-full max-w-sm items-center justify-center gap-2 rounded-full bg-blue-800 px-6 py-3.5 text-sm font-semibold text-white shadow-md transition hover:bg-blue-900 sm:w-auto">
                Mulai kirim saran
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
            <p class="mt-4 text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-medium text-[#0F4C92] hover:underline">Daftar di sini</a>
            </p>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</x-layouts.home>
