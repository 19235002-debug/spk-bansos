    <!-- 8. BANNER AJAKAN (CALL TO ACTION) -->
    <section class="py-14 bg-indigo-600 text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-2xl sm:text-4xl font-black tracking-tight mb-3">
                Siap Mengajukan Bantuan Sosial Warga?
            </h2>
            <p class="text-sm sm:text-base text-indigo-100 max-w-2xl mx-auto mb-8">
                Daftarkan akun warga Anda sekarang juga dan lengkapi data kriteria untuk berpartisipasi dalam program
                bansos RT secara adil dan terbuka.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="w-full sm:w-auto px-8 py-3.5 bg-white hover:bg-slate-100 text-indigo-900 font-extrabold text-base rounded-xl transition shadow-lg">
                        Buka Dashboard Warga
                    </a>
                @else
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto px-8 py-3.5 bg-white hover:bg-slate-100 text-indigo-900 font-extrabold text-base rounded-xl transition shadow-lg">
                        Daftar Akun Baru
                    </a>
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-8 py-3.5 bg-indigo-800/80 hover:bg-indigo-800 text-white border border-indigo-400 font-bold text-base rounded-xl transition">
                        Masuk Portal Akun
                    </a>
                @endauth
            </div>
        </div>
    </section>
