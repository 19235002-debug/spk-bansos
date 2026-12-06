        <!-- ========================================================================= -->
        <!-- KONDISI A: WARGA BARU BELUM SAMBUNGKAN NIK (TAMPILAN SANGAT SEDERHANA)    -->
        <!-- ========================================================================= -->
        @if(!$alternatif)
            <div class="max-w-xl mx-auto bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6"
                x-data="{ tab: 'mandiri' }">
                <div class="text-center space-y-2">
                    <div
                        class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center mx-auto shadow-2xs">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900">Sambungkan Nomor KTP Anda</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-md mx-auto">
                        Cukup ketik 16 angka NIK yang tertera di KTP Anda agar sistem dapat menyambungkan akun dengan data
                        warga RT.
                    </p>
                </div>

                <!-- Tab Pemilihan Jika RT Sudah Daftarkan Nama -->
                @if($unlinkedAlternatifList->count() > 0)
                    <div class="flex items-center gap-2 p-1.5 bg-slate-100 rounded-2xl">
                        <button type="button" @click="tab = 'mandiri'"
                            :class="tab === 'mandiri' ? 'bg-white text-indigo-800 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="flex-1 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition text-center">
                            Ketik Nomor KTP Sendiri
                        </button>
                        <button type="button" @click="tab = 'pilih'"
                            :class="tab === 'pilih' ? 'bg-white text-indigo-800 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="flex-1 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition text-center">
                            Pilih Nama Dari Daftar RT
                        </button>
                    </div>
                @endif

                <!-- Form Ketik NIK Sendiri -->
                <div x-show="tab === 'mandiri'">
                    <form action="{{ route('warga.claimNik') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">
                                Nomor Induk Kependudukan (NIK KTP) <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" name="nik" required maxlength="20" placeholder="Contoh: 3173022304750001"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:border-indigo-600 focus:ring-0 transition" />
                            <p class="text-xs text-slate-500 mt-1">Ketik 16 angka di bagian paling atas KTP Anda.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">No. Kartu Keluarga (KK)</label>
                                <input type="text" name="no_kk" inputmode="numeric" maxlength="20"
                                    placeholder="16 digit No. KK (Opsional)"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:border-indigo-600 focus:ring-0" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Pekerjaan Utama <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="pekerjaan" required placeholder="Misal: Penjaga SPBU, Buruh, Ojol"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:border-indigo-600 focus:ring-0" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Wilayah RT / RW <span
                                        class="text-rose-500">*</span></label>
                                <input type="text" name="rt_rw" required value="RT 011/04"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 bg-slate-50 focus:border-indigo-600 focus:ring-0" />
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                                Sambungkan KTP Saya Sekarang &rarr;
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form Pilih Dari RT -->
                @if($unlinkedAlternatifList->count() > 0)
                    <div x-show="tab === 'pilih'" x-cloak>
                        <form action="{{ route('warga.claimNik') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">
                                    Pilih Nama & NIK Anda:
                                </label>
                                <select name="nik" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:border-indigo-600 focus:ring-0">
                                    <option value="">-- Klik di sini untuk memilih nama Anda --</option>
                                    @foreach($unlinkedAlternatifList as $unlinked)
                                        <option value="{{ $unlinked->nik }}">
                                            {{ $unlinked->nama_warga }} (NIK: {{ $unlinked->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit"
                                class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                                Sambungkan Nama Saya &rarr;
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Bantuan WhatsApp Jika Gaptek -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Kesulitan mengisi nomor KTP?</span>
                    <a href="https://wa.me/{{ $waPhone }}?text=Halo%20Pengurus%20RT,%20saya%20butuh%20bantuan%20mendaftarkan%20nomor%20KTP"
                        target="_blank" rel="noopener noreferrer"
                        class="font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                        Tanya Pengurus RT &rarr;
                    </a>
                </div>
            </div>
        @endif
