<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $totalBobot = $kriteria->sum('bobot');
        return view('kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0.01|max:1.0',
            'tipe' => 'required|in:benefit,cost',
        ], [
            'kode_kriteria.required' => 'Kode kriteria wajib diisi.',
            'kode_kriteria.unique' => 'Kode kriteria sudah ada.',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi.',
            'bobot.required' => 'Bobot wajib diisi (contoh: 0.25).',
            'tipe.required' => 'Tipe kriteria wajib dipilih.',
        ]);

        $otherSum = (float) Kriteria::sum('bobot');
        $newTotal = round($otherSum + (float) $request->bobot, 4);
        if ($newTotal > 1.0001) {
            $sisa = max(0, round(1.0 - $otherSum, 2));
            return back()->withInput()->withErrors([
                'bobot' => "Total bobot seluruh kriteria tidak boleh melebihi 1.00 (100%). Sisa kuota bobot tersedia: {$sisa}.",
            ]);
        }

        Kriteria::create([
            'kode_kriteria' => strtoupper($request->kode_kriteria),
            'nama_kriteria' => $request->nama_kriteria,
            'bobot' => $request->bobot,
            'tipe' => $request->tipe,
        ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria,' . $kriteria->id,
            'nama_kriteria' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0.01|max:1.0',
            'tipe' => 'required|in:benefit,cost',
        ]);

        $otherSum = (float) Kriteria::where('id', '!=', $kriteria->id)->sum('bobot');
        $newTotal = round($otherSum + (float) $request->bobot, 4);
        if ($newTotal > 1.0001) {
            $maks = max(0, round(1.0 - $otherSum, 2));
            return back()->withInput()->withErrors([
                'bobot' => "Total bobot seluruh kriteria tidak boleh melebihi 1.00 (100%). Maksimal bobot untuk kriteria ini: {$maks}.",
            ]);
        }

        $kriteria->update([
            'kode_kriteria' => strtoupper($request->kode_kriteria),
            'nama_kriteria' => $request->nama_kriteria,
            'bobot' => $request->bobot,
            'tipe' => $request->tipe,
        ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function updateBobot(Request $request)
    {
        $request->validate([
            'bobot' => 'required|array|min:1',
            'bobot.*' => 'required|numeric|min:0.01|max:1.0',
        ], [
            'bobot.required' => 'Data bobot kriteria wajib diisi.',
            'bobot.*.required' => 'Setiap bobot kriteria wajib diisi.',
            'bobot.*.numeric' => 'Bobot kriteria harus berupa angka.',
            'bobot.*.min' => 'Bobot kriteria minimal 0.01 (1%).',
            'bobot.*.max' => 'Bobot kriteria maksimal 1.00 (100%).',
        ]);

        $kriteriaList = Kriteria::all()->keyBy('id');
        $submitted = $request->input('bobot', []);

        $total = 0.0;
        foreach ($kriteriaList as $id => $item) {
            $val = array_key_exists($id, $submitted) ? (float) $submitted[$id] : (float) $item->bobot;
            $total += $val;
        }
        $total = round($total, 4);

        if (abs($total - 1.0) > 0.001) {
            $persen = number_format($total * 100, 1);
            $desimal = number_format($total, 2);
            return redirect()->route('kriteria.index')
                ->withInput()
                ->with('error', "Gagal menyimpan pembobotan: total bobot seluruh kriteria wajib tepat 100% (1.00). Total saat ini: {$persen}% ({$desimal}).");
        }

        DB::transaction(function () use ($kriteriaList, $submitted) {
            foreach ($submitted as $id => $val) {
                if ($kriteriaList->has($id)) {
                    $kriteriaList->get($id)->update(['bobot' => round((float) $val, 4)]);
                }
            }
        });

        return redirect()->route('kriteria.index')->with('success', 'Pembobotan seluruh kriteria berhasil disimpan (Total 100%).');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}
