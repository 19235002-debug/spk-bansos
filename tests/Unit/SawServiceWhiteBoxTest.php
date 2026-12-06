<?php

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Setting;
use App\Models\Warga;
use App\Services\SawService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

it('WB-01: mengembalikan struktur kosong aman saat kriteria atau warga kosong', function () {
    $resEmpty = app(SawService::class)->calculate();

    expect($resEmpty['isComplete'])->toBeFalse()
        ->and($resEmpty['ranking'])->toBe([])
        ->and($resEmpty['matrixX'])->toBe([])
        ->and($resEmpty['matrixR'])->toBe([])
        ->and($resEmpty['missingCellsCount'])->toBe(0)
        ->and($resEmpty['totalBobot'])->toBe(0);

    Kriteria::create([
        'kode_kriteria' => 'C1',
        'nama_kriteria' => 'Pendapatan',
        'bobot' => 1.00,
        'tipe' => 'cost',
    ]);

    $resNoWarga = app(SawService::class)->calculate();

    expect($resNoWarga['isComplete'])->toBeFalse()
        ->and($resNoWarga['ranking'])->toBe([])
        ->and($resNoWarga['kriteria'])->toHaveCount(1);
});

it('WB-02 & WB-03: menghitung normalisasi benefit (x_ij / max) serta batas kuota utama, cadangan, dan belum lolos', function () {
    Setting::set('kuota_utama', '1');
    Setting::set('kuota_cadangan', '1');

    $c2 = Kriteria::create(['kode_kriteria' => 'C2', 'nama_kriteria' => 'Tanggungan', 'bobot' => 0.60, 'tipe' => 'benefit']);
    $c3 = Kriteria::create(['kode_kriteria' => 'C3', 'nama_kriteria' => 'Kondisi Rumah', 'bobot' => 0.40, 'tipe' => 'benefit']);

    $w1 = Warga::create(['nik' => '3173010000000001', 'no_kk' => '3173010000000101', 'nama_warga' => 'Warga Satu']);
    $w2 = Warga::create(['nik' => '3173010000000002', 'no_kk' => '3173010000000102', 'nama_warga' => 'Warga Dua']);
    $w3 = Warga::create(['nik' => '3173010000000003', 'no_kk' => '3173010000000103', 'nama_warga' => 'Warga Tiga']);

    Penilaian::insert([
        ['warga_id' => $w1->id, 'kriteria_id' => $c2->id, 'nilai' => 4],
        ['warga_id' => $w1->id, 'kriteria_id' => $c3->id, 'nilai' => 80],
        ['warga_id' => $w2->id, 'kriteria_id' => $c2->id, 'nilai' => 2],
        ['warga_id' => $w2->id, 'kriteria_id' => $c3->id, 'nilai' => 60],
        ['warga_id' => $w3->id, 'kriteria_id' => $c2->id, 'nilai' => 1],
        ['warga_id' => $w3->id, 'kriteria_id' => $c3->id, 'nilai' => 40],
    ]);

    $result = app(SawService::class)->calculate();
    $ranking = $result['ranking'];

    expect($result['isComplete'])->toBeTrue()
        ->and($result['minMax'][$c2->id])->toBe(4.0)
        ->and($result['minMax'][$c3->id])->toBe(80.0)
        ->and($result['matrixR'][$w2->id][$c2->id])->toBe(0.5)
        ->and($result['matrixR'][$w2->id][$c3->id])->toBe(0.75)
        ->and($ranking[0]['nama_warga'])->toBe('Warga Satu')
        ->and($ranking[0]['score'])->toBe(1.0)
        ->and($ranking[0]['status_kelayakan'])->toBe('LOLOS KUOTA UTAMA (Penerima 1)')
        ->and($ranking[1]['nama_warga'])->toBe('Warga Dua')
        ->and($ranking[1]['score'])->toBe(0.6)
        ->and($ranking[1]['status_kelayakan'])->toBe('CADANGAN (Prioritas 1)')
        ->and($ranking[2]['nama_warga'])->toBe('Warga Tiga')
        ->and($ranking[2]['status_kelayakan'])->toBe('Belum Masuk Kuota Bansos');
});

it('WB-04: menandai sel kosong atau nol non-C2, mencegah division by zero, dan mengizinkan C2 bernilai 0', function () {
    $c1 = Kriteria::create(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Pendapatan', 'bobot' => 0.50, 'tipe' => 'cost']);
    $c2 = Kriteria::create(['kode_kriteria' => 'C2', 'nama_kriteria' => 'Tanggungan', 'bobot' => 0.50, 'tipe' => 'benefit']);

    $w1 = Warga::create(['nik' => '3173010000000011', 'no_kk' => '3173010000000111', 'nama_warga' => 'Warga Nol Cost']);
    $w2 = Warga::create(['nik' => '3173010000000012', 'no_kk' => '3173010000000112', 'nama_warga' => 'Warga Lengkap']);

    Penilaian::insert([
        ['warga_id' => $w1->id, 'kriteria_id' => $c1->id, 'nilai' => 0],
        ['warga_id' => $w1->id, 'kriteria_id' => $c2->id, 'nilai' => 0],
        ['warga_id' => $w2->id, 'kriteria_id' => $c1->id, 'nilai' => 0],
        ['warga_id' => $w2->id, 'kriteria_id' => $c2->id, 'nilai' => 0],
    ]);

    $allZero = app(SawService::class)->calculate();

    expect($allZero['isComplete'])->toBeFalse()
        ->and($allZero['missingCellsCount'])->toBe(2)
        ->and($allZero['minMax'][$c1->id])->toBe(1)
        ->and($allZero['minMax'][$c2->id])->toBe(1)
        ->and($allZero['matrixR'][$w1->id][$c1->id])->toBe(0)
        ->and($allZero['incompleteWarga'][0]['missing_kriteria'])->toBe(['C1']);

    Penilaian::where('kriteria_id', $c1->id)->update(['nilai' => 1000000]);

    $c2ZeroOnly = app(SawService::class)->calculate();

    expect($c2ZeroOnly['isComplete'])->toBeTrue()
        ->and($c2ZeroOnly['missingCellsCount'])->toBe(0)
        ->and($c2ZeroOnly['incompleteWarga'])->toBe([]);
});

it('WB-05: menghitung normalisasi cost (min / x_ij), urutan kode A01-A0n, dan batas kuota minimum', function () {
    Setting::set('kuota_utama', '0');
    Setting::set('kuota_cadangan', '-3');

    $c1 = Kriteria::create(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Pendapatan', 'bobot' => 0.70, 'tipe' => 'cost']);
    $c4 = Kriteria::create(['kode_kriteria' => 'C4', 'nama_kriteria' => 'Daya Listrik', 'bobot' => 0.30, 'tipe' => 'cost']);

    $wB = Warga::create(['nik' => '3173010000000022', 'no_kk' => '3173010000000122', 'nama_warga' => 'Warga B']);
    $wA = Warga::create(['nik' => '3173010000000021', 'no_kk' => '3173010000000121', 'nama_warga' => 'Warga A']);

    Penilaian::insert([
        ['warga_id' => $wA->id, 'kriteria_id' => $c1->id, 'nilai' => 1000000],
        ['warga_id' => $wA->id, 'kriteria_id' => $c4->id, 'nilai' => 900],
        ['warga_id' => $wB->id, 'kriteria_id' => $c1->id, 'nilai' => 500000],
        ['warga_id' => $wB->id, 'kriteria_id' => $c4->id, 'nilai' => 450],
    ]);

    $result = app(SawService::class)->calculate();

    expect($result['kuotaUtama'])->toBe(1)
        ->and($result['kuotaCadangan'])->toBe(0)
        ->and($result['minMax'][$c1->id])->toBe(500000.0)
        ->and($result['minMax'][$c4->id])->toBe(450.0)
        ->and($result['matrixR'][$wA->id][$c1->id])->toBe(0.5)
        ->and($result['matrixR'][$wA->id][$c4->id])->toBe(0.5)
        ->and($result['ranking'][0]['nama_warga'])->toBe('Warga B')
        ->and($result['ranking'][0]['kode'])->toBe('A02')
        ->and($result['ranking'][0]['score'])->toBe(1.0)
        ->and($result['ranking'][0]['status_kelayakan'])->toBe('LOLOS KUOTA UTAMA (Penerima 1)')
        ->and($result['ranking'][1]['kode'])->toBe('A01')
        ->and($result['ranking'][1]['score'])->toBe(0.5)
        ->and($result['ranking'][1]['status_kelayakan'])->toBe('Belum Masuk Kuota Bansos');
});
