    <!-- 7. TANYA JAWAB (FAQ) -->
    <section id="faq" class="py-16 bg-slate-50" x-data="{ active: 1 }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span
                    class="px-3.5 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold uppercase tracking-wider">
                    Pusat Bantuan
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">
                    Pertanyaan Yang Sering Diajukan (FAQ)
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600">
                    Penjelasan praktis seputar akun, proses seleksi, dan cara mengunduh bukti kelayakan.
                </p>
            </div>

            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <button @click="active = active === 1 ? null : 1"
                        class="w-full p-5 text-left font-bold text-base text-slate-900 flex items-center justify-between gap-4">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Bagaimana cara mendaftar akun dan menghubungkan NIK?
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"
                            :class="{ 'rotate-180': active === 1 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="active === 1" x-collapse
                        class="px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Klik tombol <strong>"Daftar Warga"</strong> di bagian atas halaman. Masukkan nama, email, dan
                        kata sandi Anda. Setelah masuk ke Dashboard Warga, klik tombol <strong>"Koneksi NIK"</strong>
                        dan ketikkan 16 digit NIK yang tertera di KTP Anda.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <button @click="active = active === 2 ? null : 2"
                        class="w-full p-5 text-left font-bold text-base text-slate-900 flex items-center justify-between gap-4">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Bagaimana jika saya salah mengisi data kriteria keluarga?
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"
                            :class="{ 'rotate-180': active === 2 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="active === 2" x-collapse
                        class="px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Selama periode pengajuan masih berlangsung (sebelum tahap verifikasi ditutup), Anda dapat
                        memperbarui data kriteria kapan saja melalui Dashboard Warga pada menu <strong>"Perbarui Data
                            Pengajuan"</strong>.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <button @click="active = active === 3 ? null : 3"
                        class="w-full p-5 text-left font-bold text-base text-slate-900 flex items-center justify-between gap-4">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Apakah hasil penilaian benar-benar transparan dan tidak memihak?
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"
                            :class="{ 'rotate-180': active === 3 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="active === 3" x-collapse
                        class="px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Ya. Seluruh kriteria dan persentase pembobotan diatur secara transparan. Sistem menghitung
                        kelayakan secara otomatis tanpa campur tangan subjektif, sehingga bantuan diprioritaskan bagi
                        keluarga yang paling berhak.
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <button @click="active = active === 4 ? null : 4"
                        class="w-full p-5 text-left font-bold text-base text-slate-900 flex items-center justify-between gap-4">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Bagaimana cara mendapatkan surat bukti jika saya dinyatakan lolos?
                        </span>
                        <svg class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"
                            :class="{ 'rotate-180': active === 4 }" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="active === 4" x-collapse
                        class="px-5 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Di Dashboard Warga, Anda akan menemukan tombol <strong>"Cetak Transkrip Seleksi"</strong> atau
                        <strong>"Cetak Bukti Pengajuan"</strong>. Dokumen PDF resmi berstempel pengurus RT akan langsung
                        terunduh ke perangkat Anda.
                    </div>
                </div>
            </div>
        </div>
    </section>
