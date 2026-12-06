    <!-- 3. KRITERIA PENILAIAN BANSOS (TRANSPARAN & MUDAH DIPAHAMI) -->
    <section id="kriteria" class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span
                    class="px-3.5 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-bold uppercase tracking-wider">
                    Dasar Penilaian
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">
                    Kriteria Resmi Penilaian Bantuan Sosial
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600">
                    Tidak ada penilaian rahasia. Seluruh calon penerima dinilai secara terbuka berdasarkan 4 indikator
                    berikut:
                </p>
            </div>

            <!-- Dynamic or Bansos-Tailored Cards -->
            @if(isset($kriteriaList) && count($kriteriaList) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($kriteriaList as $item)
                        @php
                            $tipe = strtolower($item->tipe ?? $item->jenis ?? 'benefit');
                            $kode = $item->kode_kriteria ?? $item->kode ?? '';
                            $bobotPersen = round(($item->bobot ?? 0) * 100);
                        @endphp
                        <div
                            class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-indigo-400 hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="px-3 py-1 rounded-xl text-xs font-extrabold uppercase {{ $tipe == 'cost' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                        {{ $tipe == 'cost' ? 'Nilai Rendah Didahulukan' : 'Nilai Tinggi Didahulukan' }}
                                    </span>
                                    <span
                                        class="font-bold text-xs text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">
                                        {{ $kode }}
                                    </span>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base mb-2">
                                    {{ $item->nama_kriteria }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    @if($tipe == 'cost')
                                        Semakin kecil nilainya (misal: pendapatan lebih rendah atau daya listrik lebih kecil),
                                        semakin diprioritaskan.
                                    @else
                                        Semakin tinggi nilainya (misal: jumlah tanggungan lebih banyak atau tingkat urgensi rumah),
                                        semakin diprioritaskan.
                                    @endif
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs text-slate-500 font-semibold">Bobot Penilaian:</span>
                                <span class="text-lg font-black text-indigo-700">{{ $bobotPersen }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Fallback 4 Standar Bansos RT -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Kriteria 1: Pendapatan -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    Nilai Rendah Didahulukan
                                </span>
                                <span
                                    class="font-bold text-xs text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">C1</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base mb-2">Pendapatan Bulanan Keluarga</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Total pemasukan seluruh anggota keluarga per bulan. Keluarga berpenghasilan lebih rendah
                                berhak atas prioritas lebih tinggi.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Bobot Penilaian:</span>
                            <span class="text-lg font-black text-indigo-700">35%</span>
                        </div>
                    </div>

                    <!-- Kriteria 2: Tanggungan -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Nilai Tinggi Didahulukan
                                </span>
                                <span
                                    class="font-bold text-xs text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">C2</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base mb-2">Jumlah Tanggungan Keluarga</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Jumlah anak, lansia, atau anggota keluarga yang belum bekerja dalam satu kartu keluarga
                                (KK).
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Bobot Penilaian:</span>
                            <span class="text-lg font-black text-indigo-700">25%</span>
                        </div>
                    </div>

                    <!-- Kriteria 3: Kondisi Rumah -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Nilai Tinggi Didahulukan
                                </span>
                                <span
                                    class="font-bold text-xs text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">C3</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base mb-2">Kondisi Bangunan Rumah</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Tingkat kelayakan fisik rumah tinggal (keadaan lantai, dinding, atap, dan sanitasi
                                keluarga).
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Bobot Penilaian:</span>
                            <span class="text-lg font-black text-indigo-700">20%</span>
                        </div>
                    </div>

                    <!-- Kriteria 4: Daya Listrik -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span
                                    class="px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    Nilai Rendah Didahulukan
                                </span>
                                <span
                                    class="font-bold text-xs text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">C4</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base mb-2">Kapasitas Daya Listrik (VA)</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Daya listrik PLN yang terpasang di rumah tinggal (daya 450 VA diprioritaskan di atas 900 VA
                                atau 1300 VA).
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Bobot Penilaian:</span>
                            <span class="text-lg font-black text-indigo-700">20%</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
