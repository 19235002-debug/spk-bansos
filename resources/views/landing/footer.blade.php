    <!-- 9. FOOTER & KONTAK RESMI PENGURUS RT -->
    <footer id="kontak" class="bg-slate-900 text-slate-400 text-sm py-14 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-10 pb-10 border-b border-slate-800">
                <!-- Col 1: Instansi & Deskripsi -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        @if(setting('app_logo') && file_exists(public_path(setting('app_logo'))))
                            <img src="{{ asset(setting('app_logo')) }}" alt="Logo" class="h-10 w-auto object-contain">
                        @else
                            <div
                                class="w-10 h-10 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-lg">
                                {{ strtoupper(substr(setting('app_name', 'SPK'), 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <span class="font-extrabold text-white text-base block tracking-tight">
                                {{ setting('app_name', 'SPK BANSOS RT') }}
                            </span>
                            <span class="text-xs text-indigo-400 font-bold uppercase tracking-wider block">
                                {{ setting('institution_name', 'Pengurus RT 011 / RW 04') }}
                            </span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-md">
                        {{ setting('app_description', 'Sistem Pendukung Keputusan Seleksi Calon Penerima Bantuan Sosial Warga RT Menggunakan Metode Simple Additive Weighting (SAW) yang Transparan dan Terukur.') }}
                    </p>
                </div>

                <!-- Col 2: Tautan Menu Cepat -->
                <div class="md:col-span-3 space-y-3">
                    <h3 class="font-bold text-white text-sm uppercase tracking-wider">Navigasi Halaman</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#beranda" class="hover:text-indigo-400 transition">Beranda Utama</a></li>
                        <li><a href="#alur" class="hover:text-indigo-400 transition">Alur Pendaftaran</a></li>
                        <li><a href="#kriteria" class="hover:text-indigo-400 transition">Kriteria Penilaian</a></li>
                        <li><a href="#syarat" class="hover:text-indigo-400 transition">Syarat & Dokumen</a></li>
                        <li><a href="#jadwal" class="hover:text-indigo-400 transition">Jadwal Seleksi</a></li>
                        <li><a href="#faq" class="hover:text-indigo-400 transition">Pertanyaan Umum (FAQ)</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Bantuan & Sekretariat RT -->
                <div class="md:col-span-4 space-y-3">
                    <h3 class="font-bold text-white text-sm uppercase tracking-wider">Sekretariat Pengurus RT</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-indigo-400 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ setting('address', 'Kantor Pengurus RT 011 / RW 04, Kelurahan Setempat') }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ setting('contact_email', 'admin@rtrw.id') }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ setting('contact_phone', '0812-3456-7890') }}</span>
                        </li>
                    </ul>

                    @php
                        $rawPhone = preg_replace('/[^0-9]/', '', setting('contact_phone', '081234567890'));
                        if (str_starts_with($rawPhone, '0')) {
                            $waPhone = '62' . substr($rawPhone, 1);
                        } else {
                            $waPhone = $rawPhone;
                        }
                    @endphp
                    <div class="pt-2">
                        <a href="https://wa.me/{{ $waPhone }}?text=Halo%20Pengurus%20RT,%20saya%20ingin%20bertanya%20seputar%20bantuan%20sosial"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                            Hubungi WhatsApp Pengurus RT
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <div>
                    {{ str_replace('{year}', date('Y'), setting('footer_text', '© ' . date('Y') . ' ' . setting('app_name', 'SPK Bansos RT') . ' - ' . setting('institution_name', 'Pengurus RT') . '. All rights reserved.')) }}
                </div>

            </div>
        </div>
    </footer>
