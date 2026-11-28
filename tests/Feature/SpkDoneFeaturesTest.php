<?php

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Setting;
use App\Models\User;
use App\Models\Warga;
use App\Services\SawService;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\WargaSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    Cache::flush();
    $this->seed(SettingSeeder::class);
    $this->seed(KriteriaSeeder::class);
    $this->seed(WargaSeeder::class);

    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);
});

it('updates configurable quota settings and applies them dynamically across SAW and cek-nik', function () {
    $this->actingAs($this->admin)
        ->post(route('settings.update'), [
            'app_name' => 'SPK BANSOS RT 011/04',
            'kuota_utama' => 3,
            'kuota_cadangan' => 2,
        ])
        ->assertRedirect(route('settings.index'))
        ->assertSessionHas('success');

    expect((int) Setting::get('kuota_utama'))->toBe(3)
        ->and((int) Setting::get('kuota_cadangan'))->toBe(2);

    $sawData = app(SawService::class)->calculate();
    expect($sawData['kuotaUtama'])->toBe(3)
        ->and($sawData['kuotaCadangan'])->toBe(5 - 3)
        ->and($sawData['batasCadangan'])->toBe(5)
        ->and($sawData['ranking'][2]['status_kelayakan'])->toStartWith('LOLOS KUOTA UTAMA')
        ->and($sawData['ranking'][3]['status_kelayakan'])->toStartWith('CADANGAN (Prioritas 1)')
        ->and($sawData['ranking'][5]['status_kelayakan'])->toBe('Belum Masuk Kuota Bansos');

    $rank4Nik = $sawData['ranking'][3]['nik'];
    $this->getJson(route('cek.nik', ['nik' => $rank4Nik]))
        ->assertOk()
        ->assertJsonPath('data.status_type', 'cadangan');
});

it('enforces 100% total criteria weight validation on single and batch updates', function () {
    // Reject single create that pushes total weight > 1.00
    $this->actingAs($this->admin)
        ->post(route('kriteria.store'), [
            'kode_kriteria' => 'C5',
            'nama_kriteria' => 'Kriteria Tambahan',
            'bobot' => 0.10,
            'tipe' => 'benefit',
        ])
        ->assertSessionHasErrors('bobot');

    $kriteria = Kriteria::orderBy('kode_kriteria')->get();

    // Reject batch update when sum != 1.00
    $badWeights = [];
    foreach ($kriteria as $k) {
        $badWeights[$k->id] = 0.20; // sum = 0.80
    }
    $this->actingAs($this->admin)
        ->post(route('kriteria.updateBobot'), ['bobot' => $badWeights])
        ->assertRedirect(route('kriteria.index'))
        ->assertSessionHas('error');

    // Accept batch update when sum == 1.00
    $goodWeights = [];
    foreach ($kriteria as $k) {
        $goodWeights[$k->id] = 0.25; // sum = 1.00
    }
    $this->actingAs($this->admin)
        ->post(route('kriteria.updateBobot'), ['bobot' => $goodWeights])
        ->assertRedirect(route('kriteria.index'))
        ->assertSessionHas('success');

    expect(round((float) Kriteria::sum('bobot'), 2))->toBe(1.00);
});

it('highlights incomplete scores in penilaian and blocks SAW calculation, print, and excel export', function () {
    $warga = Warga::orderBy('nik')->first();
    $c1 = Kriteria::where('kode_kriteria', 'C1')->first();

    Penilaian::where('warga_id', $warga->id)
        ->where('kriteria_id', $c1->id)
        ->update(['nilai' => 0]);

    $this->actingAs($this->admin)
        ->get(route('penilaian.index'))
        ->assertOk()
        ->assertSee('border-rose-500')
        ->assertSee('Peringatan Kelengkapan Data');

    $this->actingAs($this->admin)
        ->get(route('perhitungan.index'))
        ->assertOk()
        ->assertSee('Perhitungan SAW Diblokir');

    $this->actingAs($this->admin)
        ->get(route('perhitungan.cetak'))
        ->assertRedirect(route('perhitungan.index'))
        ->assertSessionHas('error');

    $this->actingAs($this->admin)
        ->get(route('perhitungan.exportExcel'))
        ->assertRedirect(route('perhitungan.index'))
        ->assertSessionHas('error');
});

it('exports dated PDF print view and valid multi-sheet xlsx workbook when data is complete', function () {
    $expectedDate = date('Y-m-d');

    $this->actingAs($this->admin)
        ->get(route('perhitungan.cetak'))
        ->assertOk()
        ->assertSee("Rekapitulasi_Bansos_RT011_{$expectedDate}");

    $response = $this->actingAs($this->admin)
        ->get(route('perhitungan.exportExcel'));

    $response->assertOk();
    expect($response->headers->get('content-disposition'))
        ->toContain("Rekapitulasi_Bansos_RT011_{$expectedDate}.xlsx");

    $file = $response->getFile();
    $zip = new ZipArchive();
    expect($zip->open($file->getPathname()))->toBeTrue();
    $workbookXml = $zip->getFromName('xl/workbook.xml');
    $sheet1Xml = $zip->getFromName('xl/worksheets/sheet1.xml');
    $sheet2Xml = $zip->getFromName('xl/worksheets/sheet2.xml');
    $zip->close();

    expect($workbookXml)->toContain('Peringkat SAW')
        ->toContain('Dataset Warga')
        ->and($sheet1Xml)->toContain('Skor Akhir (Vi)')
        ->and($sheet2Xml)->toContain('Nama_Kepala_Keluarga');
});
