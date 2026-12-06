            <!-- TAB CONTENT 1: SAW METHODOLOGY -->
            <div x-show="activeTab === 'saw'" x-transition class="space-y-6">
                <!-- Overview Card -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span
                            class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">1</span>
                        Pengertian Metode Simple Additive Weighting (SAW)
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Metode <strong>Simple Additive Weighting (SAW)</strong> dikenal dengan istilah metode
                        penjumlahan terbobot. Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating
                        kinerja pada setiap warga (calon penerima) pada semua atribut/kriteria. Metode SAW membutuhkan proses
                        normalisasi matriks keputusan ($X$) ke suatu skala yang dapat diperbandingkan dengan semua
                        rating warga yang ada.
                    </p>
                </div>

                <!-- Rumus Normalisasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Benefit Formula Card -->
                    <div class="bg-emerald-50/50 border border-emerald-200 rounded-2xl p-6 space-y-3">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider border border-emerald-300">
                                Kriteria Benefit (Keuntungan)
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">Rumus Normalisasi Kriteria Benefit</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Kriteria yang nilainya semakin <strong>besar</strong> semakin layak diprioritaskan
                            (misalnya: Jumlah Tanggungan Keluarga, Kondisi Rumah).
                        </p>
                        <div
                            class="bg-white p-4 rounded-xl border border-emerald-200 font-mono text-sm text-emerald-900 font-bold text-center shadow-inner">
                            r<sub>ij</sub> = x<sub>ij</sub> / Max(x<sub>ij</sub>)
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Dimana <em>x<sub>ij</sub></em> adalah nilai warga ke-i pada kriteria ke-j, dan
                            <em>Max(x<sub>ij</sub>)</em> adalah nilai maksimum pada kriteria ke-j.
                        </p>
                    </div>

                    <!-- Cost Formula Card -->
                    <div class="bg-amber-50/50 border border-amber-200 rounded-2xl p-6 space-y-3">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase tracking-wider border border-amber-300">
                                Kriteria Cost (Biaya)
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">Rumus Normalisasi Kriteria Cost</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Kriteria yang nilainya semakin <strong>kecil</strong> semakin layak diprioritaskan
                            (misalnya: Pendapatan Keluarga per Bulan, Daya Listrik Rumah).
                        </p>
                        <div
                            class="bg-white p-4 rounded-xl border border-amber-200 font-mono text-sm text-amber-900 font-bold text-center shadow-inner">
                            r<sub>ij</sub> = Min(x<sub>ij</sub>) / x<sub>ij</sub>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Dimana <em>Min(x<sub>ij</sub>)</em> adalah nilai minimum pada kriteria ke-j, dan
                            <em>x<sub>ij</sub></em> adalah nilai warga ke-i pada kriteria ke-j.
                        </p>
                    </div>
                </div>

                <!-- Rumus Perhitungan Preferensi V -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span
                            class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">2</span>
                        Rumus Nilai Preferensi / Skor Akhir (V<sub>i</sub>)
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Nilai preferensi untuk setiap warga (V<sub>i</sub>) diperoleh dengan mengalikan matriks
                        ternormalisasi (R<sub>ij</sub>) dengan bobot kriteria (W<sub>j</sub>) yang dispesifikasikan.
                        Warga dengan nilai V<sub>i</sub> tertinggi merupakan rekomendasi penerima bantuan sosial
                        (bansos) RT terbaik.
                    </p>
                    <div
                        class="bg-indigo-900 text-indigo-100 p-5 rounded-xl font-mono text-center text-base md:text-lg font-bold shadow-md">
                        V<sub>i</sub> = ∑ (w<sub>j</sub> × r<sub>ij</sub>)
                    </div>

                    <!-- Existing Kriteria Active List -->
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Kriteria & Skala
                            Batas Aktif Saat Ini di Sistem:</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($kriteriaList as $k)
                                <div
                                    class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 flex flex-col justify-between space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-slate-800 text-sm">{{ $k->kode_kriteria }} -
                                            {{ $k->nama_kriteria }}</span>
                                        <span
                                            class="px-2 py-0.5 bg-indigo-100 text-indigo-800 font-black text-xs rounded-lg">
                                            {{ $k->bobot * 100 }}%
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="capitalize text-slate-500">Tipe: <strong
                                                class="{{ $k->tipe === 'benefit' ? 'text-emerald-600' : 'text-amber-600' }}">{{ $k->tipe }}</strong></span>
                                        <span class="font-semibold text-indigo-600 text-[11px]">
                                            @if($k->kode_kriteria == 'C1')
                                                Rupiah (Rp) / Bulan
                                            @elseif($k->kode_kriteria == 'C2')
                                                Jumlah Jiwa (0+)
                                            @elseif($k->kode_kriteria == 'C3')
                                                Range: 1 - 5 (1: Sangat Baik, 5: Sangat Memprihatinkan)
                                            @elseif($k->kode_kriteria == 'C4')
                                                VA (Watt)
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
