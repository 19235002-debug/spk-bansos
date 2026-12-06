<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Setting;
use App\Models\Warga;

class SawService
{
    /**
     * Calculate SAW Method Step-by-Step for SPK Bansos
     */
    public function calculate(): array
    {
        $kriteriaList = Kriteria::orderBy('kode_kriteria')->get();
        $alternatifList = Warga::with('penilaian')->orderBy('nik')->get();
        $kuotaUtama = max(1, (int) Setting::get('kuota_utama', 10));
        $kuotaCadangan = max(0, (int) Setting::get('kuota_cadangan', 5));
        $batasCadangan = $kuotaUtama + $kuotaCadangan;

        if ($kriteriaList->isEmpty() || $alternatifList->isEmpty()) {
            return [
                'kriteria' => $kriteriaList,
                'alternatif' => $alternatifList,
                'matrixX' => [],
                'minMax' => [],
                'matrixR' => [],
                'ranking' => [],
                'totalBobot' => 0,
                'kuotaUtama' => $kuotaUtama,
                'kuotaCadangan' => $kuotaCadangan,
                'batasCadangan' => $batasCadangan,
                'isComplete' => false,
                'missingCellsCount' => 0,
                'incompleteWarga' => [],
            ];
        }

        // Attach Kode Alternatif (A01 - A25) to Warga models
        foreach ($alternatifList as $index => $alt) {
            $alt->kode = 'A'.str_pad($index + 1, 2, '0', STR_PAD_LEFT);
        }

        // 1. Build Decision Matrix X [alternatif_id][kriteria_id] = nilai & validate completeness
        $matrixX = [];
        $missingCellsCount = 0;
        $incompleteWarga = [];
        foreach ($alternatifList as $alt) {
            $nilaiByKriteria = $alt->penilaian->keyBy('kriteria_id');
            $missingForWarga = [];
            foreach ($kriteriaList as $k) {
                $penilaian = $nilaiByKriteria->get($k->id);
                $isMissing = ! $penilaian || $penilaian->nilai === null || ($k->kode_kriteria !== 'C2' && (float) $penilaian->nilai <= 0);
                if ($isMissing) {
                    $missingCellsCount++;
                    $missingForWarga[] = $k->kode_kriteria;
                }
                $val = $penilaian ? (float) $penilaian->nilai : 0.0;
                $matrixX[$alt->id][$k->id] = $val;
            }
            if (! empty($missingForWarga)) {
                $incompleteWarga[] = [
                    'id' => $alt->id,
                    'nik' => $alt->nik,
                    'nama_warga' => $alt->nama_warga,
                    'missing_kriteria' => $missingForWarga,
                ];
            }
        }
        $isComplete = $missingCellsCount === 0;

        // 2. Find Min / Max for each criterion
        $minMax = [];
        foreach ($kriteriaList as $k) {
            $columnValues = [];
            foreach ($alternatifList as $alt) {
                $columnValues[] = $matrixX[$alt->id][$k->id] ?? 0;
            }

            if ($k->tipe === 'benefit') {
                $maxVal = count($columnValues) > 0 ? max($columnValues) : 1;
                $minMax[$k->id] = $maxVal > 0 ? $maxVal : 1;
            } else {
                $nonZeroValues = array_filter($columnValues, fn ($v) => $v > 0);
                $minVal = count($nonZeroValues) > 0 ? min($nonZeroValues) : (count($columnValues) > 0 ? min($columnValues) : 1);
                $minMax[$k->id] = $minVal > 0 ? $minVal : 1;
            }
        }

        // 3. Compute Normalized Matrix R [alternatif_id][kriteria_id] = r_ij
        $matrixR = [];
        foreach ($alternatifList as $alt) {
            foreach ($kriteriaList as $k) {
                $x_ij = $matrixX[$alt->id][$k->id] ?? 0;
                $divisor = $minMax[$k->id] ?? 1;

                if ($k->tipe === 'benefit') {
                    $matrixR[$alt->id][$k->id] = $divisor > 0 ? round($x_ij / $divisor, 6) : 0;
                } else {
                    $matrixR[$alt->id][$k->id] = $x_ij > 0 ? round($divisor / $x_ij, 6) : 0;
                }
            }
        }

        // 4. Compute Final Preference Score V_i and Build Ranking
        $rankingResults = [];
        $totalBobot = $kriteriaList->sum('bobot');

        foreach ($alternatifList as $alt) {
            $totalScore = 0;
            $breakdown = [];

            foreach ($kriteriaList as $k) {
                $r_ij = $matrixR[$alt->id][$k->id] ?? 0;
                $w_j = (float) $k->bobot;
                $partScore = $w_j * $r_ij;
                $totalScore += $partScore;

                $breakdown[$k->id] = [
                    'w_j' => $w_j,
                    'r_ij' => $r_ij,
                    'score' => $partScore,
                ];
            }

            $finalScore = round($totalScore, 6);

            $rankingResults[] = [
                'alternatif_id' => $alt->id,
                'warga_id' => $alt->id,
                'kode' => $alt->kode,
                'rank' => null,
                'no_kk' => $alt->no_kk,
                'nik' => $alt->nik,
                'nama' => $alt->nama_warga,
                'nama_warga' => $alt->nama_warga,
                'rt_rw' => $alt->rt_rw,
                'alamat' => $alt->alamat,
                'pekerjaan' => $alt->pekerjaan,
                'user_id' => $alt->user_id,
                'score' => $finalScore,
                'status_kelayakan' => null,
                'breakdown' => $breakdown,
            ];
        }

        usort($rankingResults, fn ($a, $b) => $b['score'] <=> $a['score']);

        // Re-assign rank numbers and status labels dynamically using configurable quota
        foreach ($rankingResults as $index => &$item) {
            $rNum = $index + 1;
            $item['rank'] = $rNum;

            if ($rNum <= $kuotaUtama) {
                $item['status_kelayakan'] = "LOLOS KUOTA UTAMA (Penerima {$rNum})";
            } elseif ($rNum <= $batasCadangan) {
                $cadanganPrioritas = $rNum - $kuotaUtama;
                $item['status_kelayakan'] = "CADANGAN (Prioritas {$cadanganPrioritas})";
            } else {
                $item['status_kelayakan'] = 'Belum Masuk Kuota Bansos';
            }
        }

        return [
            'kriteria' => $kriteriaList,
            'alternatif' => $alternatifList,
            'matrixX' => $matrixX,
            'minMax' => $minMax,
            'matrixR' => $matrixR,
            'ranking' => $rankingResults,
            'totalBobot' => $totalBobot,
            'kuotaUtama' => $kuotaUtama,
            'kuotaCadangan' => $kuotaCadangan,
            'batasCadangan' => $batasCadangan,
            'isComplete' => $isComplete,
            'missingCellsCount' => $missingCellsCount,
            'incompleteWarga' => $incompleteWarga,
        ];
    }
}
