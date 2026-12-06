            <!-- TAB CONTENT 4: ROLES -->
            <div x-show="activeTab === 'roles'" x-transition class="space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Matriks Hak Akses Pengguna (Role-Based Access Control)
                    </h3>

                    <div class="overflow-x-auto">
                        <table
                            class="w-full text-xs text-left text-slate-600 border border-slate-200 rounded-xl overflow-hidden">
                            <thead
                                class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="p-3">Fitur / Modul</th>
                                    <th class="p-3 text-center">Role Admin (Pengurus RT)</th>
                                    <th class="p-3 text-center">Role Warga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Dashboard Utama</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Full Access (Statistik & Top 5 Warga)
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            View (Status Pengajuan & Kelayakan)
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Kelola Data Kriteria (CRUD)</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Ya (Tambah/Edit/Hapus)
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-rose-500">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-rose-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Tidak Akses
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Kelola Data Warga</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Ya (Tambah/Edit/Hapus/Reset Password)
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-rose-500">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-rose-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Tidak Akses
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Input & Update Matriks Nilai</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Ya (Batch Update)
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-rose-500">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-rose-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Tidak Akses
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Perhitungan SAW Engine & Cetak Laporan
                                    </td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Ya (Hitung & Cetak Laporan Resmi)
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Lihat Hasil Akhir & Peringkat Bansos
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3 font-semibold text-slate-800">Manajemen Tim Proyek SI & Pengaturan
                                        Sistem</td>
                                    <td class="p-3 text-center font-bold text-emerald-600">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-emerald-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Full CRUD & Pengaturan Logo/Favicon
                                        </span>
                                    </td>
                                    <td class="p-3 text-center font-bold text-rose-500">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            <svg class="w-3.5 h-3.5 me-1 text-rose-600" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Tidak Akses
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
