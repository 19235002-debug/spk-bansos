<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $alternatif = Warga::with('penilaian')->orderBy('nik')->paginate(5);
        $totalWarga = Warga::count();

        // Map existing scores [alternatif_id][kriteria_id] => nilai|null and missing cell flags
        $penilaianMatrix = [];
        $missingCells = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $k) {
                $p = $alt->penilaian->where('kriteria_id', $k->id)->first();
                $penilaianMatrix[$alt->id][$k->id] = $p ? $p->nilai : null;
                $missingCells[$alt->id][$k->id] = !$p || $p->nilai === null || ($k->kode_kriteria !== 'C2' && (float) $p->nilai <= 0);
            }
        }

        // Scan entire dataset for completeness summary
        $allWarga = Warga::with('penilaian')->orderBy('nik')->get();
        $missingCellsCount = 0;
        $incompleteWarga = [];
        foreach ($allWarga as $w) {
            $missingCodes = [];
            foreach ($kriteria as $k) {
                $p = $w->penilaian->where('kriteria_id', $k->id)->first();
                $isMissing = !$p || $p->nilai === null || ($k->kode_kriteria !== 'C2' && (float) $p->nilai <= 0);
                if ($isMissing) {
                    $missingCellsCount++;
                    $missingCodes[] = $k->kode_kriteria;
                }
            }
            if (!empty($missingCodes)) {
                $incompleteWarga[] = [
                    'nik' => $w->nik,
                    'nama_warga' => $w->nama_warga,
                    'missing_kriteria' => $missingCodes,
                ];
            }
        }

        $incompleteSummary = [
            'missingCellsCount' => $missingCellsCount,
            'incompleteWargaCount' => count($incompleteWarga),
            'incompleteWarga' => $incompleteWarga,
        ];

        return view('penilaian.index', compact('kriteria', 'alternatif', 'penilaianMatrix', 'missingCells', 'incompleteSummary', 'totalWarga'));
    }

    public function updateBatch(Request $request)
    {
        $kriteriaMap = Kriteria::all()->keyBy('id');
        $inputNilai = $request->input('nilai', []);

        foreach ($inputNilai as $altId => $scores) {
            if (is_array($scores)) {
                foreach ($scores as $kId => $val) {
                    $k = $kriteriaMap->get($kId);
                    if (is_string($val)) {
                        if ($k && in_array($k->kode_kriteria, ['C1'])) {
                            // Strip dot for Rupiah (e.g. 1.200.000 -> 1200000)
                            $inputNilai[$altId][$kId] = str_replace('.', '', $val);
                        } else {
                            // Replace comma with dot
                            $inputNilai[$altId][$kId] = str_replace(',', '.', $val);
                        }
                    }
                }
            }
        }
        $request->merge(['nilai' => $inputNilai]);

        $rules = ['nilai' => 'required|array'];

        foreach ($request->input('nilai', []) as $altId => $scores) {
            if (is_array($scores)) {
                foreach ($scores as $kId => $val) {
                    $k = $kriteriaMap->get($kId);
                    $minRule = ($k && $k->kode_kriteria === 'C2') ? 'min:0' : 'gt:0';
                    $rules["nilai.{$altId}.{$kId}"] = ['required', 'numeric', $minRule];
                }
            }
        }

        $request->validate($rules, [
            'nilai.*.*.required' => 'Nilai kriteria wajib diisi.',
            'nilai.*.*.numeric' => 'Nilai kriteria harus berupa angka.',
            'nilai.*.*.gt' => 'Nilai kriteria (selain C2) harus lebih dari 0.',
            'nilai.*.*.min' => 'Nilai kriteria tidak boleh kurang dari 0.',
        ]);

        foreach ($request->nilai as $alternatifId => $kriteriaScores) {
            foreach ($kriteriaScores as $kriteriaId => $val) {
                Penilaian::updateOrCreate(
                    [
                        'warga_id' => $alternatifId,
                        'kriteria_id' => $kriteriaId,
                    ],
                    [
                        'nilai' => (float)$val,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Nilai kriteria warga calon penerima bansos berhasil diperbarui!');
    }
}
