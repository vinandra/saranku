<x-layouts.home>
    <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:py-16">
        <section
            class="relative overflow-hidden rounded-3xl border border-[#CCDEFD] bg-white px-5 py-8 shadow-sm shadow-[#0F4C92]/5 sm:px-10 sm:py-14">
            <div class="pointer-events-none absolute inset-0 rounded-3xl bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.06)_0,rgba(15,76,146,0.06)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
                aria-hidden="true"></div>
            <div class="relative z-10 mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex rounded-full border border-[#CCDEFD] bg-[#CCDEFD]/50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#0F4C92]">
                    Fitur
                </span>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900 sm:mt-5 sm:text-4xl">
                    Fitur Unggulan SaranDinus
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:mt-4 sm:text-base">
                    Dukungan lengkap untuk menyampaikan, melacak, dan menindaklanjuti saran kampus secara digital.
                </p>
            </div>
        </section>

        <section class="mt-10 grid gap-4 sm:mt-12 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
            @php
                $features = [
                    [
                        'icon' => 'message-square',
                        'title' => 'Kirim Saran Tanpa Ribet',
                        'desc' =>
                            'Tulis saran langsung dari halaman beranda. Tamu bisa kirim anonim, pengguna terdaftar mendapat riwayat lengkap.',
                    ],
                    [
                        'icon' => 'image-plus',
                        'title' => 'Lampiran Foto Bukti',
                        'desc' =>
                            'Unggah foto pendukung agar laporan lebih jelas dan memudahkan verifikasi oleh pihak kampus.',
                    ],
                    [
                        'icon' => 'sparkles',
                        'title' => 'Klasifikasi Otomatis',
                        'desc' =>
                            'Sistem menganalisis isi saran untuk menentukan kategori, sentimen, dan departemen tujuan secara otomatis.',
                    ],
                    [
                        'icon' => 'layout-dashboard',
                        'title' => 'Dashboard Personal',
                        'desc' =>
                            'Pantau status saran Anda, edit, atau hapus laporan yang masih dalam tahap awal proses.',
                    ],
                    [
                        'icon' => 'clock',
                        'title' => 'Pelacakan Status',
                        'desc' =>
                            'Setiap saran memiliki status: baru, dibaca, diproses, hingga selesai—transparan dari awal sampai akhir.',
                    ],
                    [
                        'icon' => 'shield-check',
                        'title' => 'Data Terkelola Aman',
                        'desc' =>
                            'Informasi pengguna dikelola sesuai peran. Saran anonim tetap bisa diproses tanpa identitas penuh.',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <article
                    class="rounded-2xl border border-[#CCDEFD] bg-white p-5 shadow-sm transition hover:shadow-md sm:p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#CCDEFD]/50 text-[#0F4C92]">
                        <i data-lucide="{{ $feature['icon'] }}" class="h-5 w-5"></i>
                    </div>
                    <h2 class="mt-4 text-base font-semibold text-slate-900 sm:text-lg">{{ $feature['title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-10 rounded-3xl border border-[#CCDEFD] bg-gradient-to-br from-blue-800 to-[#0F4C92] px-5 py-8 text-center text-white sm:mt-14 sm:px-10 sm:py-12">
            <h2 class="text-xl font-semibold sm:text-2xl">Ingin mencoba fitur-fitur ini?</h2>
            <p class="mt-2 text-sm text-blue-100 sm:text-base">Mulai kirim saran dari halaman beranda sekarang.</p>
            <a href="{{ route('home') }}"
                class="mt-6 inline-flex w-full max-w-xs items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-50 sm:w-auto">
                Ke halaman beranda
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => window.renderLucide?.());
        document.addEventListener('alpine:initialized', () => window.renderLucide?.());
    </script>
</x-layouts.home>
