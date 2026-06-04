<x-layouts.home>
    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
        {{-- Hero --}}
        <section
            class="relative overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white px-6 py-10 shadow-sm shadow-[#0F4C92]/5 sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute inset-0 rounded-3xl border border-[#CCDEFD]/80 bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.06)_0,rgba(15,76,146,0.06)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                aria-hidden="true"></div>
            <div class="relative z-10 mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex rounded-full border border-[#CCDEFD] bg-[#CCDEFD]/50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-[#0F4C92]">
                    Tentang SaranDinus
                </span>
                <h1 class="mt-5 text-2xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Fasilitas Saran & Keluhan Kampus untuk Seluruh Sivitas Akademika
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Sampaikan saran, keluhan, atau laporan Anda dengan mudah dan aman. Kami berkomitmen memproses setiap
                    masukan dengan cepat dan transparan.
                </p>
                <a href="{{ route('home') }}"
                    class="mt-8 inline-flex items-center gap-2 rounded-full bg-blue-800 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-[#CCDEFD] focus:ring-offset-2">
                    Lapor pengaduan
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </section>

        {{-- Intro + mockup --}}
        <section class="mt-12 grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div class="space-y-4">
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    Sampaikan keluhan dan aspirasi Anda dengan cepat
                </h2>
                <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                    Lewat sistem pengaduan yang mudah digunakan, Anda tidak perlu datang ke departemen atau mengisi
                    formulir manual. Setiap saran tercatat sistematis dan diteruskan ke departemen terkait.
                </p>
            </div>
            <div class="relative overflow-hidden rounded-2xl border border-[#CCDEFD] bg-[#CCDEFD]/20 p-4 sm:p-6">
                <div class="pointer-events-none absolute inset-0 rounded-2xl bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.05)_0,rgba(15,76,146,0.05)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                    aria-hidden="true"></div>
                <img src="{{ asset('img/CTA Dashboard Mockup.svg') }}" alt="Dashboard mockup SaranDinus"
                    class="relative z-10 w-full rounded-xl">
            </div>
        </section>

        {{-- Sistem mudah --}}
        <section class="mt-16 grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
            <div
                class="relative order-2 overflow-hidden rounded-2xl border border-[#CCDEFD] bg-white p-4 sm:p-6 lg:order-1">
                <img src="{{ asset('img/CTA Dashboard Mockup.svg') }}" alt="Sistem pengaduan SaranDinus"
                    class="w-full rounded-xl">
            </div>
            <div class="order-1 space-y-4 lg:order-2">
                <div
                    class="inline-flex items-center gap-2 rounded-lg bg-[#CCDEFD]/40 px-3 py-1.5 text-sm font-medium text-[#0F4C92]">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Mudah digunakan
                </div>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    Sistem Pengaduan yang Mudah Digunakan
                </h2>
                <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                    Cukup isi saran di halaman beranda. Saran atau keluhan di lingkungan kampus akan tercatat dan
                    otomatis dikirim ke departemen yang bersangkutan untuk ditindaklanjuti.
                </p>
            </div>
        </section>

        {{-- Transparansi --}}
        <section
            class="mt-16 rounded-3xl border border-[#CCDEFD] bg-gradient-to-br from-blue-800 to-[#0F4C92] px-6 py-10 text-white sm:px-10 sm:py-12">
            <div class="mx-auto max-w-3xl text-center">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                    <i data-lucide="shield-check" class="h-6 w-6 text-white"></i>
                </div>
                <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                    Transparansi dan kecepatan dalam setiap proses
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-blue-100 sm:text-base">
                    Dengan pelacakan status laporan, klasifikasi saran, dan dokumentasi digital, proses menjadi lebih
                    akuntabel—mendorong lingkungan kampus yang responsif terhadap kebutuhan sivitas akademika.
                </p>
            </div>
        </section>

        {{-- Kategori --}}
        <section class="mt-16">
            <div class="text-center">
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    Apa saja yang bisa kamu sampaikan?
                </h2>
                <p class="mt-3 text-sm text-slate-600 sm:text-base">
                    Berikut adalah kategori yang otomatis terdeteksi melalui text yang Anda kirimkan.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $categories = [
                        [
                            'title' => 'Sarana Prasarana',
                            'icon' => 'building',
                            'desc' =>
                                'Saran atau keluhan tentang fasilitas kampus: ruang kelas, toilet, AC, proyektor, WiFi, laboratorium, area parkir, kebersihan, keamanan, dan fasilitas pendukung lainnya.',
                        ],
                        [
                            'title' => 'Pendidikan',
                            'icon' => 'graduation-cap',
                            'desc' =>
                                'Hal yang berkaitan dengan belajar mengajar: cara penyampaian materi, bahan ajar, jadwal kuliah, tugas, ujian, penilaian, dan proses perkuliahan.',
                        ],
                        [
                            'title' => 'Manajemen',
                            'icon' => 'chart-no-axes-gantt',
                            'desc' =>
                                'Pengelolaan layanan kampus: administrasi, pelayanan staf, informasi, aturan kampus, koordinasi antar bagian, dan proses layanan yang perlu diperbaiki.',
                        ],
                        [
                            'title' => 'Kemahasiswaan',
                            'icon' => 'book-open',
                            'desc' =>
                                'Kegiatan dan layanan mahasiswa: UKM, organisasi, kegiatan kampus, lomba, beasiswa, pembinaan, serta dukungan minat dan bakat.',
                        ],
                        [
                            'title' => 'Keuangan',
                            'icon' => 'banknote',
                            'desc' =>
                                'Pembayaran dan informasi biaya: tagihan kuliah, biaya tambahan, kendala pembayaran, atau informasi keuangan yang kurang jelas.',
                        ],
                        [
                            'title' => 'Lain-lain',
                            'icon' => 'search-alert',
                            'desc' =>
                                'Saran lain terkait lingkungan kampus di luar kategori di atas, termasuk kenyamanan, keamanan, perundungan, pelecehan, ancaman, atau gangguan serius lainnya.',
                        ],
                    ];
                @endphp

                @foreach ($categories as $category)
                    <article
                        class="group relative overflow-hidden rounded-2xl border border-[#CCDEFD] bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#CCDEFD]/50 text-[#0F4C92] transition group-hover:bg-blue-800 group-hover:text-white">
                            <i data-lucide="{{ $category['icon'] }}" class="h-5 w-5"></i>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-slate-900">{{ $category['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $category['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- CTA bawah --}}
        <section class="mt-16 text-center">
            <div
                class="relative overflow-hidden rounded-2xl border border-[#CCDEFD] bg-[#CCDEFD]/30 px-6 py-10 sm:px-10">
                <h2 class="text-xl font-semibold text-slate-900 sm:text-2xl">Siap menyampaikan saran?</h2>
                <p class="mt-2 text-sm text-slate-600">Mulai dari halaman beranda—prosesnya cepat dan terjamin untuk
                    seluruh
                    sivitas akademika.</p>
                <a href="{{ route('home') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-full bg-blue-800 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-blue-900">
                    Lapor pengaduan sekarang
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</x-layouts.home>
