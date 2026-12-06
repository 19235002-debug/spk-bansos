            <!-- TAB CONTENT 3: ARCHITECTURE -->
            <div x-show="activeTab === 'architecture'" x-transition class="space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-6">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Spesifikasi Arsitektur Sistem Informasi & Database
                    </h3>

                    <!-- Specs Badges -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] uppercase font-bold text-slate-400">Framework Backend</span>
                            <h4 class="text-base font-extrabold text-slate-800 mt-1">Laravel 11.x / 12.x</h4>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] uppercase font-bold text-slate-400">Styling & UI</span>
                            <h4 class="text-base font-extrabold text-slate-800 mt-1">Tailwind CSS v3</h4>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] uppercase font-bold text-slate-400">Interaktivitas Frontend</span>
                            <h4 class="text-base font-extrabold text-slate-800 mt-1">Alpine.js v3</h4>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                            <span class="text-[10px] uppercase font-bold text-slate-400">Database Engine</span>
                            <h4 class="text-base font-extrabold text-slate-800 mt-1">MySQL / MariaDB</h4>
                        </div>
                    </div>

                    <!-- Database Entity Schema Table -->
                    <div>
                        <h4 class="text-sm font-bold text-slate-800 mb-3">Struktur Entitas Tabel Database (ERD):</h4>
                        <div class="overflow-x-auto">
                            <table
                                class="w-full text-xs text-left text-slate-600 border border-slate-200 rounded-xl overflow-hidden">
                                <thead
                                    class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider border-b border-slate-200">
                                    <tr>
                                        <th class="p-3">Nama Tabel</th>
                                        <th class="p-3">Kunci (Keys)</th>
                                        <th class="p-3">Atribut / Kolom Utama</th>
                                        <th class="p-3">Fungsi / Peranan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">users</td>
                                        <td class="p-3">PK: id</td>
                                        <td class="p-3">name, email, password, role ('admin'|'warga')</td>
                                        <td class="p-3">Autentikasi & Otorisasi Pengguna Sistem (Admin RT / Warga)</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">kriteria</td>
                                        <td class="p-3">PK: id</td>
                                        <td class="p-3">kode_kriteria, nama_kriteria, bobot, tipe ('benefit'|'cost')
                                        </td>
                                        <td class="p-3">Master Kriteria & Bobot SAW Bansos</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">warga</td>
                                        <td class="p-3">PK: id, FK: user_id</td>
                                        <td class="p-3">no_kk, nik, nama_warga, rt_rw, pekerjaan, alamat</td>
                                        <td class="p-3">Master Data Warga Calon Penerima Bansos (RT 011/04)</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">penilaian</td>
                                        <td class="p-3">PK: id, FK: warga_id, kriteria_id</td>
                                        <td class="p-3">nilai (double)</td>
                                        <td class="p-3">Matriks Keputusan (X) untuk perhitungan SAW</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">team_members</td>
                                        <td class="p-3">PK: id</td>
                                        <td class="p-3">nama, nomor_induk, peran, email, tugas, avatar, github_url,
                                            linkedin_url, urutan</td>
                                        <td class="p-3">Manajemen Anggota Tim Proyek Sistem Informasi SPK Bansos</td>
                                    </tr>
                                    <tr>
                                        <td class="p-3 font-mono font-bold text-indigo-600">settings</td>
                                        <td class="p-3">PK: id</td>
                                        <td class="p-3">key, value</td>
                                        <td class="p-3">Pengaturan Konfigurasi Aplikasi (Judul, Logo, Stempel RT,
                                            Kontak)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
