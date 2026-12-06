        <!-- ========================================================================= -->
        <!-- 1. PANDUAN LANGKAH (RAMAH WARGA & MUDAH DIIKUTI)                           -->
        <!-- ========================================================================= -->
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                Panduan Mudah 3 Langkah Pengajuan Bansos Warga
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Langkah 1: Akun Warga -->
                <div class="p-4 rounded-2xl border border-emerald-300 bg-emerald-50/60 flex items-center gap-3.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-black text-sm shrink-0 shadow-xs">
                        ✓
                    </div>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase text-emerald-800 block">Langkah 1</span>
                        <h4 class="font-extrabold text-slate-900 text-sm">Akun Terdaftar</h4>
                        <p class="text-xs text-slate-600 mt-0.5">Akun Anda sudah aktif.</p>
                    </div>
                </div>

                <!-- Langkah 2: Sambungkan NIK KTP -->
                <div
                    class="p-4 rounded-2xl border {{ $alternatif ? 'border-emerald-300 bg-emerald-50/60' : 'border-amber-300 bg-amber-50/80 ring-2 ring-amber-300' }} flex items-center gap-3.5">
                    <div
                        class="w-10 h-10 rounded-xl {{ $alternatif ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white animate-pulse' }} flex items-center justify-center font-black text-sm shrink-0 shadow-xs">
                        {{ $alternatif ? '✓' : '2' }}
                    </div>
                    <div>
                        <span
                            class="text-[11px] font-extrabold uppercase {{ $alternatif ? 'text-emerald-800' : 'text-amber-900' }} block">Langkah
                            2</span>
                        <h4 class="font-extrabold text-slate-900 text-sm">Sambungkan Nomor KTP</h4>
                        <p class="text-xs text-slate-600 mt-0.5">
                            {{ $alternatif ? 'Sudah terhubung: ' . $alternatif->nik : 'Wajib diisi agar terdata RT.' }}
                        </p>
                    </div>
                </div>

                <!-- Langkah 3: Formulir Kriteria Keluarga -->
                <div
                    class="p-4 rounded-2xl border {{ ($alternatif && $isCriteriaFilled) ? 'border-emerald-300 bg-emerald-50/60' : ($alternatif ? 'border-amber-300 bg-amber-50/80 ring-2 ring-amber-300' : 'border-slate-200 bg-slate-50 opacity-70') }} flex items-center gap-3.5">
                    <div
                        class="w-10 h-10 rounded-xl {{ ($alternatif && $isCriteriaFilled) ? 'bg-emerald-600 text-white' : ($alternatif ? 'bg-amber-500 text-white animate-pulse' : 'bg-slate-300 text-slate-600') }} flex items-center justify-center font-black text-sm shrink-0 shadow-xs">
                        {{ ($alternatif && $isCriteriaFilled) ? '✓' : '3' }}
                    </div>
                    <div>
                        <span
                            class="text-[11px] font-extrabold uppercase {{ ($alternatif && $isCriteriaFilled) ? 'text-emerald-800' : ($alternatif ? 'text-amber-900' : 'text-slate-500') }} block">Langkah
                            3</span>
                        <h4 class="font-extrabold text-slate-900 text-sm">Isi Pertanyaan Keluarga</h4>
                        <p class="text-xs text-slate-600 mt-0.5">
                            {{ ($alternatif && $isCriteriaFilled) ? 'Data lengkap & siap dinilai.' : 'Pendapatan, tanggungan, dll.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
