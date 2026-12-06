<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-black text-xl sm:text-2xl text-slate-900 leading-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Halaman Warga
                </h2>
                <p class="text-sm text-slate-600 mt-1">
                    Selamat Datang, <strong class="text-indigo-900 font-extrabold">{{ Auth::user()->name }}</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($alternatif)
                    <a href="{{ route('warga.cetakWarga') }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-800 font-extrabold text-xs sm:text-sm rounded-xl border border-slate-300 transition shadow-xs">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Surat Bukti PDF
                    </a>
                @endif
                <a href="{{ route('hasil.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm rounded-xl transition shadow-md shadow-indigo-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Lihat Hasil Seleksi RT
                </a>
            </div>
        </div>
    </x-slot>

    @php
        // Persiapan nomor WhatsApp pengurus RT
        $rawPhone = preg_replace('/[^0-9]/', '', setting('contact_phone', '081234567890'));
        $waPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : $rawPhone;

        // Ambil nilai kriteria C1 s/d C4 saat ini (jika ada)
        $valC1 = 0;
        $valC2 = 1;
        $valC3 = 3;
        $valC4 = 450;
        if ($alternatif) {
            foreach ($kriteriaList as $k) {
                $p = $alternatif->penilaian->where('kriteria_id', $k->id)->first();
                if ($p) {
                    if ($k->kode_kriteria == 'C1')
                        $valC1 = (int) $p->nilai;
                    if ($k->kode_kriteria == 'C2')
                        $valC2 = (int) $p->nilai;
                    if ($k->kode_kriteria == 'C3')
                        $valC3 = (int) $p->nilai;
                    if ($k->kode_kriteria == 'C4')
                        $valC4 = (int) $p->nilai;
                }
            }
        }
    @endphp

    <div class="space-y-6" x-data="{ 
        modalKriteria: {{ ($alternatif && !$isCriteriaFilled) ? 'true' : 'false' }},
        c1Nominal: {{ $valC1 > 0 ? $valC1 : 0 }},
        c1Display: '',
        c2Jumlah: {{ $valC2 > 0 ? $valC2 : 2 }},
        c3Skor: {{ $valC3 > 0 ? $valC3 : 3 }},
        c4Daya: {{ $valC4 > 0 ? $valC4 : 450 }},
        init() {
            this.c1Display = this.c1Nominal > 0 ? this.formatRupiah(this.c1Nominal) : '';
        },
        formatRupiah(num) {
            let n = parseInt(num) || 0;
            return n > 0 ? n.toLocaleString('id-ID') : '';
        },
        onInputC1(e) {
            let raw = e.target.value.replace(/[^0-9]/g, '');
            let num = parseInt(raw) || 0;
            this.c1Nominal = num;
            this.c1Display = raw ? num.toLocaleString('id-ID') : '';
        },
        terbilang(num) {
            num = parseInt(num) || 0;
            if (num <= 0) return '-';
            const satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
            function sebut(n) {
                if (n < 12) return satuan[n];
                if (n < 20) return sebut(n - 10) + ' Belas';
                if (n < 100) return sebut(Math.floor(n / 10)) + ' Puluh ' + sebut(n % 10);
                if (n < 200) return 'Seratus ' + sebut(n - 100);
                if (n < 1000) return sebut(Math.floor(n / 100)) + ' Ratus ' + sebut(n % 100);
                if (n < 2000) return 'Seribu ' + sebut(n - 1000);
                if (n < 1000000) return sebut(Math.floor(n / 1000)) + ' Ribu ' + sebut(n % 1000);
                if (n < 1000000000) return sebut(Math.floor(n / 1000000)) + ' Juta ' + sebut(n % 1000000);
                if (n < 1000000000000) return sebut(Math.floor(n / 1000000000)) + ' Miliar ' + sebut(n % 1000000000);
                return '';
            }
            return (sebut(num).replace(/\s+/g, ' ').trim() + ' Rupiah');
        }
    }">

        @include('dashboard.warga.panduan')
        @include('dashboard.warga.belum-terhubung')
        @include('dashboard.warga.terhubung')

    </div>
</x-app-layout>