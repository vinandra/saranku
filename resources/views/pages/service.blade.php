<x-layouts.home>
    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
        <section
            class="relative overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white px-5 py-8 shadow-sm shadow-[#0F4C92]/5 sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute inset-0 rounded-3xl bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.06)_0,rgba(15,76,146,0.06)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                aria-hidden="true"></div>
            <div class="relative z-10 mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex rounded-full border border-[#CCDEFD] bg-[#CCDEFD]/50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#0F4C92]">
                    Layanan
                </span>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:mt-5 sm:text-4xl">
                    Layanan SaranDinus
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:mt-4 sm:text-base">
                    SaranDinus menghubungkan sivitas akademika dengan unit kampus yang bertanggung jawab menindaklanjuti
                    setiap masukan.
                </p>
            </div>
        </section>

        <section class="mt-10 space-y-4 sm:mt-12">
            @php
                $services = [
                    [
                        'icon' => 'users',
                        'title' => 'Layanan untuk Sivitas Akademika',
                        'items' => [
                            'Mahasiswa: saran perkuliahan, kemahasiswaan, dan fasilitas kampus.',
                            'Dosen & staff: masukan terkait layanan internal dan pengelolaan kampus.',
                            'Tamu/anonim: penyampaian cepat tanpa harus membuat akun.',
                        ],
                    ],
                    [
                        'icon' => 'building',
                        'title' => 'Penanganan per Departemen',
                        'items' => [
                            'Saran diklasifikasi ke departemen: Fasilitas, Akademik, TU, Kemahasiswaan, Keuangan.',
                            'Staff departemen meninjau dan memproses laporan sesuai kewenangan.',
                            'Status diperbarui agar pelapor dapat memantau progres.',
                        ],
                    ],
                    [
                        'icon' => 'life-buoy',
                        'title' => 'Dukungan & Eskalasi',
                        'items' => [
                            'Laporan dengan bukti foto mendapat prioritas verifikasi visual.',
                            'Admin memantau arus saran secara keseluruhan di tingkat universitas.',
                            'Masukan serius (keamanan, pelecehan) ditangani sesuai prosedur kampus.',
                        ],
                    ],
                ];
            @endphp

            @foreach ($services as $service)
                <article class="overflow-hidden rounded-2xl border border-[#CCDEFD] bg-white shadow-sm">
                    <div class="flex items-center gap-3 border-b border-[#CCDEFD]/60 bg-[#CCDEFD]/25 px-4 py-4 sm:px-6">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-800 text-white">
                            <i data-lucide="{{ $service['icon'] }}" class="h-5 w-5"></i>
                        </div>
                        <h2 class="text-base font-semibold text-slate-900 sm:text-lg">{{ $service['title'] }}</h2>
                    </div>
                    <ul class="space-y-3 px-4 py-4 sm:px-6 sm:py-5">
                        @foreach ($service['items'] as $item)
                            <li class="flex gap-3 text-sm leading-relaxed text-slate-600">
                                <i data-lucide="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#0F4C92]"></i>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </section>

        <section class="mt-10 grid gap-4 sm:grid-cols-2 sm:mt-12">
            <div class="rounded-2xl border border-[#CCDEFD] bg-white p-5 sm:p-6">
                <i data-lucide="clock" class="h-5 w-5 text-[#0F4C92]"></i>
                <h3 class="mt-3 text-base font-semibold text-slate-900">Jam layanan sistem</h3>
                <p class="mt-2 text-sm text-slate-600">Platform dapat diakses 24 jam. Proses tindak lanjut mengikuti jam
                    operasional unit terkait di kampus.</p>
            </div>
            <div class="rounded-2xl border border-[#CCDEFD] bg-white p-5 sm:p-6">
                <i data-lucide="mail" class="h-5 w-5 text-[#0F4C92]"></i>
                <h3 class="mt-3 text-base font-semibold text-slate-900">Kontak & registrasi</h3>
                <p class="mt-2 text-sm text-slate-600">Gunakan email UDINUS untuk login. Mahasiswa dan pegawai dapat
                    mendaftar melalui halaman registrasi.</p>
            </div>
        </section>

        <section class="mt-10 flex flex-col items-center gap-4 rounded-2xl border border-[#CCDEFD] bg-[#CCDEFD]/30 px-5 py-8 text-center sm:mt-12 sm:px-8">
            <h2 class="text-lg font-semibold text-slate-900 sm:text-xl">Butuh menyampaikan saran sekarang?</h2>
            <div class="flex w-full max-w-md flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('home') }}"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-blue-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-900 sm:flex-none">
                    Lapor pengaduan
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex flex-1 items-center justify-center rounded-full border border-[#CCDEFD] bg-white px-5 py-3 text-sm font-semibold text-[#0F4C92] transition hover:bg-white/80 sm:flex-none">
                    Masuk akun
                </a>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</x-layouts.home>
