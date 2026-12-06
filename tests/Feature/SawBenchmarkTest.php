<?php

use App\Models\User;
use App\Models\Warga;
use App\Services\SawService;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\WargaSeeder;
use Illuminate\Support\Facades\Cache;

// Catatan: tests/fixtures/laporan_benchmark.json = angka laporan akhir. Skor Vi & urutan di laporan
// tidak konsisten dengan rumus SAW (mis. Suparno 0.888889 vs hitung 0.858889), jadi tidak dipakai sebagai oracle.
it('SAW murni: Vi = sum(w*r), urut menurun, rank 1..n', function () {
    Cache::flush();
    $this->seed([SettingSeeder::class, KriteriaSeeder::class, WargaSeeder::class]);
    $bench = json_decode(file_get_contents(base_path('tests/fixtures/laporan_benchmark.json')), true);
    $w = ['C1' => .35, 'C2' => .25, 'C3' => .20, 'C4' => .20];

    $rows = app(SawService::class)->calculate()['ranking'];
    $scores = array_column($rows, 'score');
    $sorted = $scores;
    rsort($sorted);
    expect($scores)->toBe($sorted)->and(array_column($rows, 'rank'))->toBe(range(1, count($rows)));

    foreach ($rows as $row) {
        $r = $bench[$row['nik']]['r'];
        $vi = array_sum(array_map(fn ($c) => $w[$c] * $r[$c], array_keys($w)));
        expect($row['score'])->toEqualWithDelta($vi, 1e-5);
    }
});

it('halaman publik & dashboard render tanpa error', function () {
    Cache::flush();
    $this->seed([SettingSeeder::class, KriteriaSeeder::class, WargaSeeder::class]);
    $this->get('/')->assertOk()->assertSee('Cek');
    $this->getJson('/cek-nik?nik=abc')->assertStatus(422);
    $this->getJson('/cek-nik?nik=3173010101700001')->assertJsonPath('status', 'success');
    $this->getJson('/cek-nik?nik=Suparno')->assertStatus(422);
    $admin = User::factory()->create(['role' => 'admin']);
    foreach (['dashboard', 'dokumentasi.index', 'team.index', 'penilaian.index', 'perhitungan.index', 'settings.index', 'kriteria.index', 'warga.index'] as $r) {
        $this->actingAs($admin)->get(route($r))->assertOk();
    }
    $warga = User::factory()->create(['role' => 'warga']);
    $this->actingAs($warga)->get(route('dashboard'))->assertOk();
    Warga::where('nik', '3173010101700001')->update(['user_id' => $warga->id]);
    $this->actingAs($warga)->get(route('dashboard'))->assertOk();
});
