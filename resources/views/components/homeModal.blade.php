<div x-show="confirmOpen && modalStep === 'warning'" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/40" @click="closeModal()"></div>
    <div class="relative mx-4 w-full max-w-md overflow-hidden rounded-2xl bg-white p-5 shadow-xl">
        <div class="pointer-events-none absolute inset-0 rounded-2xl border border-[#CCDEFD] bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.04)_0,rgba(15,76,146,0.04)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
            aria-hidden="true"></div>
        <div class="relative z-10">
            <div class="flex items-start gap-3">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#CCDEFD] bg-[#CCDEFD]/25 text-red-600">
                    <i data-lucide="triangle-alert" class="h-5 w-5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-lg font-semibold text-red-600">Peringatan</h2>
                    <p class="mt-1 text-sm text-slate-500">Konfirmasi sebelum mengirim</p>
                </div>
                <button type="button" @click="closeModal()"
                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-[#CCDEFD]/30 hover:text-slate-600"
                    aria-label="Tutup">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="mt-4 space-y-3">
                <div
                    class="flex gap-3 rounded-xl border border-[#CCDEFD] bg-white/80 p-3.5 shadow-sm shadow-[#0F4C92]/5">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#CCDEFD] bg-white text-[#0F4C92]">
                        <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-600">
                        <span class="font-semibold text-slate-900">Masuk ke akun Anda</span> untuk mendapatkan
                        fitur pelacakan dan rekap saran yang telah dikirim.
                    </p>
                </div>

                <div
                    class="flex gap-3 rounded-xl border border-[#CCDEFD] bg-white/80 p-3.5 shadow-sm shadow-[#0F4C92]/5">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#CCDEFD] bg-white text-[#0F4C92]">
                        <i data-lucide="ghost" class="h-4 w-4"></i>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-600">
                        Jika tidak masuk, saran akan dikirim sebagai
                        <span class="font-semibold text-slate-900 underline decoration-[#CCDEFD] underline-offset-2">
                            user anonim
                        </span>
                        dan tetap diproses dengan cara yang sama.
                    </p>
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
                <button type="button" @click="openLoginStep()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#CCDEFD] px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-[#CCDEFD]/30">
                    <i data-lucide="log-in" class="h-4 w-4 text-[#0F4C92]"></i>
                    Masuk akun
                </button>
                <button type="button" @click="submitAnonymous()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F4C92] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0F4C92]/90">
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Kirim anonim
                </button>
            </div>
        </div>
    </div>
</div>

<div x-show="confirmOpen && modalStep === 'login'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/40" @click="closeModal()"></div>
    <div class="relative mx-4 w-full max-w-md overflow-hidden rounded-2xl bg-white p-5 shadow-xl">
        <div class="pointer-events-none absolute inset-0 rounded-2xl border border-[#CCDEFD] bg-[image:repeating-linear-gradient(315deg,rgba(15,76,146,0.04)_0,rgba(15,76,146,0.04)_1px,transparent_0,transparent_50%)] bg-[size:10px_10px]"
            aria-hidden="true"></div>
        <div class="relative z-10">
            <button type="button" @click="modalStep = 'warning'"
                class="mb-3 inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-700">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                Kembali
            </button>
            <h2 class="text-lg font-semibold text-slate-900">Masuk ke akun Anda</h2>
            <p class="mt-1 text-sm text-slate-500">
                Masukkan nama dan email UDINUS untuk mengirim saran dengan akun Anda.
            </p>

            <form x-ref="loginForm" method="POST" action="{{ route('guest.saran.login') }}" class="mt-4 space-y-3"
                enctype="multipart/form-data" @submit="submitWithLogin($event)">
                @csrf
                <input type="hidden" name="saran" :value="saranText">
                <input type="hidden" name="tipe" :value="loginTipe">

                <div>
                    <p class="mb-2 block text-sm font-medium text-slate-700">Nama</p>
                    <div class="flex gap-2">
                        <div class="relative min-w-0 flex-1">
                            <input type="text" name="nama" autocomplete="off" x-model="loginNama"
                                @input.debounce.300ms="fetchLoginSuggestions()"
                                @focus="loginOpenSuggestions = loginSuggestions.length > 0"
                                @blur="closeLoginSuggestionsDelayed()" placeholder="Ketik nama anda"
                                :class="loginShowNamaError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' :
                                    'border-[#CCDEFD] focus:border-[#0F4C92]/40 focus:ring-[#CCDEFD]'"
                                class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2">

                            <ul x-show="loginOpenSuggestions && loginSuggestions.length > 0" x-cloak
                                class="absolute z-20 mt-1 max-h-40 w-full overflow-auto rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                                <template x-for="(item, index) in loginSuggestions" :key="index">
                                    <li>
                                        <button type="button"
                                            class="w-full px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50"
                                            @mousedown.prevent="selectLoginSuggestion(item)" x-text="item"></button>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div class="relative shrink-0" @click.outside="loginTipeOpen = false">
                            <button type="button" @click="loginTipeOpen = !loginTipeOpen"
                                class="inline-flex h-[42px] min-w-28 items-center justify-between gap-1 rounded-lg border border-[#CCDEFD] bg-white px-3 text-sm font-medium text-slate-700 shadow-sm hover:bg-[#CCDEFD]/20 focus:outline-none focus:ring-2 focus:ring-[#CCDEFD]">
                                <span x-text="loginTipeLabel"></span>
                                <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500 transition-transform"
                                    :class="loginTipeOpen ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="loginTipeOpen" x-cloak x-transition
                                class="absolute right-0 z-20 mt-1 w-full min-w-28 overflow-hidden rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                                <button type="button" @click="setLoginTipe('mahasiswa')"
                                    class="block w-full px-3 py-2 text-left text-sm hover:bg-slate-50"
                                    :class="loginTipe === 'mahasiswa' ? 'bg-slate-100 font-medium text-slate-900' :
                                        'text-slate-700'">
                                    Mahasiswa
                                </button>
                                <button type="button" @click="setLoginTipe('pegawai')"
                                    class="block w-full px-3 py-2 text-left text-sm hover:bg-slate-50"
                                    :class="loginTipe === 'pegawai' ? 'bg-slate-100 font-medium text-slate-900' :
                                        'text-slate-700'">
                                    Pegawai
                                </button>
                            </div>
                        </div>
                    </div>
                    <p x-show="loginShowNamaError" x-cloak class="mt-1 text-xs text-red-500">Nama wajib diisi.</p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" autocomplete="off" x-model="loginEmail"
                        @blur="loginTouched.email = true" @input="loginTouched.email = true"
                        placeholder="nama@dinus.ac.id"
                        :class="loginShowEmailError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' :
                            'border-[#CCDEFD] focus:border-[#0F4C92]/40 focus:ring-[#CCDEFD]'"
                        class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2">
                    <p x-show="loginShowEmailError" x-cloak class="mt-1 text-xs text-red-500"
                        x-text="loginEmailErrorMessage"></p>
                </div>

                <input type="file" name="photo" class="hidden" x-ref="loginPhotoInput" accept="image/*">

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" @click="closeModal()"
                        class="rounded-lg border border-[#CCDEFD] px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-[#CCDEFD]/30">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSubmitting"
                        class="rounded-lg bg-[#0F4C92] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0F4C92]/90 disabled:opacity-70">
                        <span x-show="!isSubmitting">Masuk &amp; kirim saran</span>
                        <span x-show="isSubmitting" x-cloak>Mengirim...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
