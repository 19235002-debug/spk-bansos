            <!-- TAB CONTENT 5: FAQ -->
            <div x-show="activeTab === 'faq'" x-transition class="space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Pertanyaan Yang Sering Diajukan (FAQ)
                    </h3>

                    <div class="space-y-3" x-data="{ openFaq: null }">
                        <!-- FAQ 1 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="openFaq = openFaq === 1 ? null : 1"
                                class="w-full p-4 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition flex justify-between items-center text-sm">
                                <span>Mengapa jumlah total bobot kriteria harus bernilai 1.0 (100%)?</span>
                                <svg class="w-5 h-5 text-slate-500 transition-transform"
                                    :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFaq === 1" x-collapse
                                class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-200">
                                Dalam metode SAW, bobot kriteria (W) merepresentasikan tingkat kepentingan relatif dari
                                masing-masing kriteria. Penjumlahan total bobot bernilai 1.0 menjamin skala perhitungan
                                rasional dan tidak membiaskan skor preferensi akhir kelayakan bansos.
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="openFaq = openFaq === 2 ? null : 2"
                                class="w-full p-4 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition flex justify-between items-center text-sm">
                                <span>Bagaimana jika ada warga yang belum diisi nilainya pada kriteria tertentu?</span>
                                <svg class="w-5 h-5 text-slate-500 transition-transform"
                                    :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFaq === 2" x-collapse
                                class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-200">
                                Sistem secara otomatis menginisialisasi nilai default (0). Admin disarankan untuk
                                melengkapi seluruh matriks nilai pada menu <strong>Input Nilai Matriks</strong> sebelum
                                mempublikasikan pengumuman penerima bansos.
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="openFaq = openFaq === 3 ? null : 3"
                                class="w-full p-4 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition flex justify-between items-center text-sm">
                                <span>Berapa batas skala nilai untuk kriteria Pendapatan, Tanggungan, Kondisi Rumah, dan
                                    Daya Listrik?</span>
                                <svg class="w-5 h-5 text-slate-500 transition-transform"
                                    :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFaq === 3" x-collapse
                                class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-200">
                                <ul class="space-y-1">
                                    <li>• <strong>C1 (Pendapatan Keluarga per Bulan)</strong>: Nominal Rupiah per Bulan
                                        (misal: <code>1500000</code>). Semakin kecil nilai, semakin tinggi prioritas
                                        (Cost).</li>
                                    <li>• <strong>C2 (Jumlah Tanggungan Keluarga)</strong>: Jumlah Jiwa (misal:
                                        <code>4</code>, diperbolehkan <code>0</code> jika tidak ada tanggungan). Semakin
                                        banyak tanggungan, semakin tinggi prioritas (Benefit).
                                    </li>
                                    <li>• <strong>C3 (Kondisi Rumah)</strong>: Skala range <strong>1 - 5</strong> (Skor
                                        1 = Sangat Baik, Skor 2 = Baik, Skor 3 = Cukup, Skor 4 = Memprihatinkan, Skor 5
                                        = Sangat Memprihatinkan). Semakin tinggi skor kondisi rumah (semakin
                                        memprihatinkan), semakin tinggi prioritas penerima bansos (Benefit).</li>
                                    <li>• <strong>C4 (Daya Listrik Rumah)</strong>: Nilai Watt VA (misal:
                                        <code>450</code>, <code>900</code>, <code>1300</code>). Semakin kecil daya
                                        listrik, semakin tinggi prioritas (Cost).
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="openFaq = openFaq === 4 ? null : 4"
                                class="w-full p-4 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition flex justify-between items-center text-sm">
                                <span>Bagaimana jika data warga sangat banyak di dalam tabel?</span>
                                <svg class="w-5 h-5 text-slate-500 transition-transform"
                                    :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFaq === 4" x-collapse
                                class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-200">
                                Setiap tabel telah dilengkapi <strong>Fitur Pencarian Real-Time</strong> (cari
                                berdasarkan NIK, Nama, Pekerjaan, atau RT) dan <strong>Pagination Modern</strong> yang
                                membatasi tampilan data per halaman agar layar tetap ringan dan mudah dibaca.
                            </div>
                        </div>

                        <!-- FAQ 5 -->
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button @click="openFaq = openFaq === 5 ? null : 5"
                                class="w-full p-4 text-left font-bold text-slate-800 bg-slate-50 hover:bg-slate-100 transition flex justify-between items-center text-sm">
                                <span>Apakah laporan hasil penerima bansos dapat dicetak?</span>
                                <svg class="w-5 h-5 text-slate-500 transition-transform"
                                    :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openFaq === 5" x-collapse
                                class="p-4 bg-white text-xs text-slate-600 leading-relaxed border-t border-slate-200">
                                Ya! Admin dapat mengklik tombol <strong>Cetak Laporan</strong> di menu Perhitungan SAW.
                                Sistem akan membuka halaman cetak laporan resmi yang siap dicetak langsung atau disimpan
                                sebagai PDF.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
