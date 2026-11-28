<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Kelola Kriteria & Bobot Penilaian
            </h2>
            <a href="{{ route('kriteria.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kriteria Baru
            </a>
        </div>
    </x-slot>

    <div class="py-2 bg-slate-50 min-h-screen">
        @php
            $bobotValid = abs($totalBobot - 1.0) <= 0.001;
            $bobotMap = $kriteria->mapWithKeys(fn($k) => [$k->id => (float) old('bobot.' . $k->id, $k->bobot)]);
        @endphp
        <div class="max-w-7xl mx-auto space-y-6"
            x-data="{
                weights: @js($bobotMap),
                get total() {
                    return Object.values(this.weights).reduce((acc, v) => acc + (parseFloat(v) || 0), 0);
                },
                get isValid() {
                    return Math.abs(this.total - 1.0) <= 0.001;
                }
            }">

            <!-- Status Total Bobot Kriteria Banner -->
            <div class="p-4 sm:p-5 rounded-2xl border {{ $bobotValid ? 'bg-emerald-50/90 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900' }} shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl {{ $bobotValid ? 'bg-emerald-600' : 'bg-rose-600' }} text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($bobotValid)
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            @endif
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold">
                            Total Bobot Kriteria Tersimpan: {{ number_format($totalBobot, 2) }} ({{ number_format($totalBobot * 100, 1) }}%)
                        </h3>
                        <p class="text-xs mt-0.5 opacity-90">
                            @if($bobotValid)
                                Total bobot sudah tepat 100% (1.00) dan siap digunakan dalam perhitungan metode SAW.
                            @else
                                Total bobot belum 100% (1.00). Sesuaikan nilai bobot pada tabel di bawah lalu klik Simpan Pembobotan.
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="px-3 py-1.5 rounded-xl text-xs font-mono font-black border"
                        :class="isValid ? 'bg-emerald-100 border-emerald-300 text-emerald-900' : 'bg-rose-100 border-rose-300 text-rose-900'">
                        Draft: <span x-text="total.toFixed(2)"></span> (<span x-text="(total * 100).toFixed(1)"></span>%)
                    </span>
                </div>
            </div>

            <form id="form-bobot-kriteria" action="{{ route('kriteria.updateBobot') }}" method="POST" class="hidden">
                @csrf
            </form>

            <!-- Kriteria Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Daftar Kriteria Penilaian</h3>
                        <p class="text-xs text-slate-500 mt-1">Parameter yang digunakan untuk menentukan prioritas calon penerima bansos. Total bobot seluruh kriteria wajib 1.00 (100%).</p>
                    </div>
                    @if($kriteria->isNotEmpty())
                        <button type="submit" form="form-bobot-kriteria"
                            class="inline-flex items-center justify-center px-4 py-2 text-white font-bold text-xs rounded-xl shadow-sm transition whitespace-nowrap cursor-pointer"
                            :class="isValid ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-amber-600 hover:bg-amber-700'">
                            Simpan Pembobotan (100%)
                        </button>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead
                            class="text-xs text-slate-700 uppercase bg-slate-50/80 border-b border-slate-200 font-bold tracking-wider">
                            <tr>
                                <th class="ps-6 pe-2 py-3.5 text-center whitespace-nowrap w-10">No</th>
                                <th class="px-3 py-3.5 text-center whitespace-nowrap">Kode Kriteria</th>
                                <th class="px-3 py-3.5 whitespace-nowrap">Nama Kriteria</th>
                                <th class="px-3 py-3.5 text-center whitespace-nowrap">Nilai Bobot</th>
                                <th class="px-3 py-3.5 text-center whitespace-nowrap">Persentase</th>
                                <th class="px-3 py-3.5 text-center whitespace-nowrap">Tipe Kriteria</th>
                                <th class="ps-2 pe-6 py-3.5 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($kriteria as $index => $item)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td
                                        class="ps-6 pe-2 py-3.5 text-center font-bold text-slate-400 text-xs whitespace-nowrap">
                                        {{ $index + 1 }}</td>
                                    <td
                                        class="px-3 py-3.5 text-center font-mono font-bold text-indigo-700 text-xs whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 bg-indigo-50 border border-indigo-100 rounded-md">{{ $item->kode_kriteria }}</span>
                                    </td>
                                    <td class="px-3 py-3.5 font-bold text-slate-900 text-sm">{{ $item->nama_kriteria }}</td>
                                    <td class="px-3 py-3.5 text-center font-mono font-bold text-slate-800 text-xs whitespace-nowrap">
                                        <input type="number" step="0.01" min="0.01" max="1"
                                            form="form-bobot-kriteria"
                                            name="bobot[{{ $item->id }}]"
                                            x-model.number="weights[{{ $item->id }}]"
                                            value="{{ old('bobot.' . $item->id, $item->bobot) }}"
                                            class="w-20 text-center py-1 px-2 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono font-bold text-xs">
                                    </td>
                                    <td class="px-3 py-3.5 text-center font-semibold text-slate-600 text-xs whitespace-nowrap">
                                        <span x-text="((parseFloat(weights[{{ $item->id }}]) || 0) * 100).toFixed(0) + '%'">{{ $item->bobot * 100 }}%</span>
                                    </td>
                                    <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                        @if($item->tipe === 'benefit')
                                            <span
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-md border border-emerald-200/80 inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Benefit (Keuntungan)
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 bg-amber-50 text-amber-800 text-xs font-bold rounded-md border border-amber-200/80 inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Cost (Biaya)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="ps-2 pe-6 py-3.5 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('kriteria.edit', $item->id) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 rounded-lg text-xs font-semibold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST"
                                                onsubmit="confirmDelete(event, this, 'Hapus Kriteria?', 'Kriteria ini akan dihapus dari parameter perhitungan SAW.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                        Belum ada data kriteria. Klik tombol "Tambah Kriteria Baru" di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>