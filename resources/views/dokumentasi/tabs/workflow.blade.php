            <!-- TAB CONTENT 2: WORKFLOW -->
            <div x-show="activeTab === 'workflow'" x-transition class="space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-6">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Langkah-Langkah Pengoperasian Sistem SPK Bansos RT
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Step 1 -->
                        <div
                            class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-xs transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-xs">1</span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-2 leading-snug">Master Kriteria</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Admin mengelola kriteria penilaian (Pendapatan, Tanggungan, Kondisi Rumah, Daya
                                    Listrik), menentukan bobot W (total = 1.0), dan tipe kriteria (Benefit / Cost).
                                </p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div
                            class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-xs transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-xs">2</span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-2 leading-snug">Master Data Warga</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Admin menginputkan data warga (NIK, Nama Warga, RT, Pekerjaan, Alamat)
                                    yang berhak mengikuti seleksi bansos.
                                </p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div
                            class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-xs transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-xs">3</span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-2 leading-snug">Input Nilai Matriks</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Admin mengisikan skor nilai kriteria untuk setiap warga pada formulir matriks
                                    keputusan awal.
                                </p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div
                            class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-xs transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-xs">4</span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-2 leading-snug">Kalkulasi Engine SAW</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Sistem secara otomatis menghitung matriks normalisasi R dan skor preferensi V untuk
                                    melakukan perangkingan penerima bansos.
                                </p>
                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div
                            class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:shadow-xs transition duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shadow-xs">5</span>
                                </div>
                                <h4 class="font-bold text-slate-900 text-sm mb-2 leading-snug">Pengumuman & Cetak</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Hasil peringkat akhir dapat diakses oleh Warga & Admin dapat mencetak laporan resmi
                                    (PDF / cetak fisik).
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
