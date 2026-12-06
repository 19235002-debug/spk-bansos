    <!-- 1. HERO SECTION -->
    <section id="beranda" class="relative pt-8 pb-16 md:pt-14 md:pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Hero Left: Text & Primary Actions -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <!-- Status Badge -->
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-800 text-xs sm:text-sm font-semibold shadow-xs">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Portal Resmi Penerimaan Bantuan Sosial Warga RT</span>
                    </div>

                    <!-- Main Catchy Title -->
                    <h1 class="text-3xl sm:text-5xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                        Penyaluran Bantuan Sosial <br class="hidden sm:inline">
                        <span class="text-indigo-600">Lebih Adil, Transparan, & Tepat Sasaran</span>
                    </h1>

                    <!-- Clear, Human-Friendly Description -->
                    <p
                        class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Sistem resmi pengurus RT untuk membantu warga mengajukan bantuan, memvalidasi data keluarga, dan
                        menghitung kelayakan secara adil menggunakan pembobotan otomatis tanpa pilih kasih.
                    </p>

                    <!-- Key Stat Highlights (Easy to digest) -->
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 max-w-lg mx-auto lg:mx-0 py-2">
                        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                            <span
                                class="block text-xl sm:text-2xl font-black text-indigo-600">{{ $totalWarga ?? 0 }}</span>
                            <span class="text-xs text-slate-600 font-semibold mt-0.5 block">Warga Terdata</span>
                        </div>
                        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                            <span
                                class="block text-xl sm:text-2xl font-black text-indigo-600">{{ $totalKriteria ?? 4 }}</span>
                            <span class="text-xs text-slate-600 font-semibold mt-0.5 block">Kriteria Terukur</span>
                        </div>
                        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                            <span class="block text-xl sm:text-2xl font-black text-emerald-600">100%</span>
                            <span class="text-xs text-slate-600 font-semibold mt-0.5 block">Transparan</span>
                        </div>
                    </div>


                </div>

                <!-- Hero Right: Interactive Citizen-Friendly Preview Card -->
                <!-- Hero Right: Interactive Cek NIK Bansos Widget (Tanpa Login) -->
                <div class="lg:col-span-5 relative" id="cek-status">
                    <div class="relative mx-auto max-w-md lg:max-w-none">

                        <div x-data="{
                            query: '',
                            loading: false,
                            result: null,
                            error: null,
                            checkNik() {
                                if (!this.query.trim()) return;
                                this.loading = true;
                                this.error = null;
                                this.result = null;
                                fetch('{{ route('cek.nik') }}?nik=' + encodeURIComponent(this.query.trim()))
                                    .then(res => res.json())
                                    .then(data => {
                                        this.loading = false;
                                        if (data.status === 'success' || data.status === 'pending') {
                                            this.result = data.data;
                                        } else {
                                            this.error = data.message || 'Data NIK tidak ditemukan dalam sistem seleksi RT.';
                                        }
                                    })
                                    .catch(err => {
                                        this.loading = false;
                                        this.error = 'Gagal menghubungi server. Silakan periksa koneksi Anda.';
                                    });
                            },
                            resetCheck() {
                                this.query = '';
                                this.result = null;
                                this.error = null;
                            },
                            quickCheck(val) {
                                this.query = val;
                                this.checkNik();
                            }
                        }"
                            class="relative bg-white border border-slate-200 rounded-3xl p-6 sm:p-7 shadow-xl space-y-5">

                            <!-- Widget Header -->
                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-md shadow-indigo-600/30">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-extrabold text-slate-900 text-base leading-tight">Cek Status Bansos RT</h3>
                                        <p class="text-xs text-slate-500 leading-tight mt-0.5">Cek kelayakan instan tanpa perlu login</p>
                                    </div>
                                </div>
                                <span
                                    class="shrink-0 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-full border border-emerald-200 whitespace-nowrap">
                                    Hasil Realtime
                                </span>
                            </div>

                            <!-- STATE 1: SEARCH FORM (Ketika Belum Ada Hasil / Reset) -->
                            <div x-show="!result && !error" class="space-y-4">
                                <form @submit.prevent="checkNik()" class="space-y-3">
                                    <div>
                                        <label for="input-nik" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Nomor Induk Kependudukan (NIK) atau Nama:
                                        </label>
                                        <div class="relative">
                                            <input id="input-nik" type="text" x-model="query"
                                                placeholder="Ketik 16 digit NIK..." required
                                                class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 transition placeholder:text-slate-400" />
                                            <div
                                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" :disabled="loading || !query.trim()"
                                        class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 text-white font-bold text-sm rounded-xl transition duration-150 shadow-md shadow-indigo-600/25 flex items-center justify-center gap-2">
                                        <template x-if="!loading">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                                Periksa Status Kelayakan
                                            </span>
                                        </template>
                                        <template x-if="loading">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                Memeriksa Data Kelayakan...
                                            </span>
                                        </template>
                                    </button>
                                </form>

                                <div
                                    class="pt-2 text-[11px] text-slate-500 flex items-center gap-1.5 border-t border-slate-100">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Privasi aman: Digit tengah NIK disamarkan otomatis.</span>
                                </div>
                            </div>

                            <!-- STATE 2: HASIL DITEMUKAN (SUCCESS RESULT CARD) -->
                            <div x-show="result" x-cloak class="space-y-4">
                                <!-- Status Banner -->
                                <div class="p-4 rounded-2xl border" :class="{
                                        'bg-emerald-50 border-emerald-300 text-emerald-950': result && result.status_type === 'lulus',
                                        'bg-amber-50 border-amber-300 text-amber-950': result && result.status_type === 'cadangan',
                                        'bg-slate-100 border-slate-300 text-slate-900': result && result.status_type === 'tidak_lulus',
                                        'bg-sky-50 border-sky-300 text-sky-950': result && result.status_type === 'pending'
                                    }">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider"
                                            :class="{
                                                'bg-emerald-200 text-emerald-900': result && result.status_type === 'lulus',
                                                'bg-amber-200 text-amber-900': result && result.status_type === 'cadangan',
                                                'bg-slate-200 text-slate-800': result && result.status_type === 'tidak_lulus',
                                                'bg-sky-200 text-sky-900': result && result.status_type === 'pending'
                                            }" x-text="result ? result.status_title : ''"></span>
                                        <span class="text-xs font-bold opacity-80"
                                            x-text="result ? result.rt_rw : ''"></span>
                                    </div>

                                    <h4 class="text-lg font-black" x-text="result ? result.nama : ''"></h4>
                                    <p class="text-xs font-mono opacity-90 mt-0.5">NIK: <span
                                            x-text="result ? result.nik_masked : ''"></span></p>
                                    <p class="text-xs mt-2 leading-relaxed opacity-95"
                                        x-text="result ? result.status_desc : ''"></p>
                                </div>

                                <!-- Metric Highlights (Bahasa Ramah Warga) -->
                                <div class="grid grid-cols-3 gap-2" x-show="result && result.rank">
                                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 text-center">
                                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Peringkat</span>
                                        <span class="text-base font-black text-indigo-700 block mt-0.5">
                                            #<span x-text="result ? result.rank : '-'"></span>
                                            <span class="text-[10px] font-semibold text-slate-500">/<span
                                                    x-text="result ? result.total_peserta : '-'"></span></span>
                                        </span>
                                    </div>
                                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 text-center">
                                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Kode</span>
                                        <span class="text-sm font-mono font-black text-indigo-800 block mt-1" x-text="result ? result.kode : '-'"></span>
                                    </div>
                                    <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 text-center">
                                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Skor Vi</span>
                                        <span class="text-xs font-mono font-black text-slate-900 block mt-1" x-text="result ? result.score : '-'"></span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2 pt-1">
                                    <button @click="resetCheck()" type="button"
                                        class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl transition">
                                        &larr; Cek NIK Lain
                                    </button>
                                    <a href="{{ route('login') }}"
                                        class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition text-center shadow-sm">
                                        Masuk & Unduh PDF
                                    </a>
                                </div>
                            </div>

                            <!-- STATE 3: ERROR / TIDAK DITEMUKAN -->
                            <div x-show="error" x-cloak class="space-y-4">
                                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <h4 class="font-extrabold text-sm">Data Tidak Ditemukan</h4>
                                    </div>
                                    <p class="text-xs leading-relaxed" x-text="error"></p>
                                </div>

                                <div
                                    class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-600 space-y-1">
                                    <p class="font-bold text-slate-800">Belum terdaftar sebagai penerima bansos?</p>
                                    <p>Anda dapat membuat akun warga baru untuk mengajukan diri ke pengurus RT.</p>
                                </div>

                                <div class="flex items-center gap-2 pt-1">
                                    <button @click="resetCheck()" type="button"
                                        class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl transition">
                                        Coba Cari Lagi
                                    </button>
                                    <a href="{{ route('register') }}"
                                        class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition text-center shadow-sm">
                                        Daftar Warga Baru
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
