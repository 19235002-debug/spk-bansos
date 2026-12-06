<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Warga;
use App\Services\SawService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function landing(SawService $saw)
    {
        $totalKriteria = Kriteria::count();
        $totalWarga = Warga::count();
        $kriteriaList = Kriteria::all();
        $ranking = $saw->calculate()['ranking'] ?? [];
        $topRanking = array_slice($ranking, 0, 3);
        $totalPeserta = count($ranking);

        return view('welcome', compact('totalKriteria', 'totalWarga', 'kriteriaList', 'topRanking', 'totalPeserta'));
    }

    // NIK persis 16 digit saja: cegah enumerasi lewat nama / NIK parsial.
    public function cekNik(Request $request, SawService $saw)
    {
        $nik = preg_replace('/\D/', '', (string) $request->input('nik', ''));
        if (strlen($nik) !== 16) {
            return response()->json(['status' => 'error', 'message' => 'Masukkan 16 digit NIK.'], 422);
        }

        $masked = substr($nik, 0, 6).'******'.substr($nik, -4);
        $data = $saw->calculate();
        $found = collect($data['ranking'])->firstWhere('nik', $nik);

        if (! $found) {
            $warga = Warga::where('nik', $nik)->first();
            if (! $warga) {
                return response()->json(['status' => 'not_found', 'message' => 'NIK tidak ditemukan dalam daftar calon penerima bansos.']);
            }

            return response()->json([
                'status' => 'pending',
                'message' => 'Data warga terdaftar tetapi proses penilaian belum selesai.',
                'data' => [
                    'nama' => $warga->nama_warga,
                    'nik_masked' => $masked,
                    'rt_rw' => $warga->rt_rw ?? 'RT 011/04',
                    'status_title' => 'Menunggu Penilaian',
                    'status_type' => 'pending',
                    'status_desc' => 'Data Anda sedang dalam proses verifikasi berkas oleh pengurus RT.',
                ],
            ]);
        }

        $rank = $found['rank'];
        if ($rank <= $data['kuotaUtama']) {
            [$type, $desc] = ['lulus', 'Selamat! Data Anda memenuhi kriteria dan masuk dalam kuota utama penerima bansos.'];
        } elseif ($rank <= $data['batasCadangan']) {
            [$type, $desc] = ['cadangan', 'Data Anda memenuhi syarat dan terdaftar sebagai kandidat cadangan penerima bansos.'];
        } else {
            [$type, $desc] = ['tidak_lulus', 'Peringkat seleksi Anda saat ini belum masuk batas kuota penerima periode ini.'];
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'kode' => $found['kode'],
                'nama' => $found['nama_warga'],
                'nik_masked' => $masked,
                'rt_rw' => $found['rt_rw'] ?? 'RT 011/04',
                'pekerjaan' => $found['pekerjaan'] ?? '-',
                'rank' => $rank,
                'total_peserta' => count($data['ranking']),
                'score' => number_format($found['score'], 6),
                'status_type' => $type,
                'status_title' => $found['status_kelayakan'],
                'status_desc' => $desc,
            ],
        ]);
    }
}
