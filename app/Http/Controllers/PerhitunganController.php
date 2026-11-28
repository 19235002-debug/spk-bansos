<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SawService;
use App\Models\Warga;

class PerhitunganController extends Controller
{
    public function index(SawService $sawService)
    {
        $sawData = $sawService->calculate();

        return view('perhitungan.index', compact('sawData'));
    }

    public function cetak(SawService $sawService)
    {
        $sawData = $sawService->calculate();

        if (!($sawData['isComplete'] ?? false)) {
            return redirect()->route('perhitungan.index')
                ->with('error', 'Perhitungan SAW dan cetak laporan diblokir karena masih ada nilai kriteria warga yang belum lengkap.');
        }

        return view('perhitungan.cetak', compact('sawData'));
    }

    public function exportExcel(SawService $sawService)
    {
        $sawData = $sawService->calculate();

        if (!($sawData['isComplete'] ?? false)) {
            return redirect()->route('perhitungan.index')
                ->with('error', 'Ekspor laporan Excel diblokir karena masih ada nilai kriteria warga yang belum lengkap.');
        }

        $kriteria = $sawData['kriteria'];

        // Sheet 1: Peringkat SAW
        $rankingHeaders = ['Peringkat', 'Kode', 'No. KK', 'NIK', 'Nama Kepala Keluarga', 'RT / RW', 'Pekerjaan'];
        foreach ($kriteria as $k) {
            $rankingHeaders[] = 'Normalisasi ' . $k->kode_kriteria;
        }
        $rankingHeaders[] = 'Skor Akhir (Vi)';
        $rankingHeaders[] = 'Status Kelayakan';

        $rankingRows = [$rankingHeaders];
        foreach ($sawData['ranking'] as $item) {
            $row = [
                (int) $item['rank'],
                (string) ($item['kode'] ?? '-'),
                (string) ($item['no_kk'] ?? '-'),
                (string) ($item['nik'] ?? '-'),
                (string) ($item['nama_warga'] ?? $item['nama'] ?? '-'),
                (string) ($item['rt_rw'] ?? '-'),
                (string) ($item['pekerjaan'] ?? '-'),
            ];
            $altId = $item['warga_id'] ?? $item['alternatif_id'];
            foreach ($kriteria as $k) {
                $row[] = round((float) ($sawData['matrixR'][$altId][$k->id] ?? 0), 6);
            }
            $row[] = round((float) $item['score'], 6);
            $row[] = (string) ($item['status_kelayakan'] ?? '-');
            $rankingRows[] = $row;
        }

        // Sheet 2: Dataset Warga (Nilai Mentah)
        $datasetHeaders = ['Kode', 'No_KK', 'NIK', 'Nama_Kepala_Keluarga', 'RT_RW', 'Pekerjaan', 'Alamat'];
        foreach ($kriteria as $k) {
            $datasetHeaders[] = $k->kode_kriteria . ' - ' . $k->nama_kriteria;
        }
        $datasetRows = [$datasetHeaders];
        foreach ($sawData['alternatif'] as $index => $alt) {
            $row = [
                (string) ($alt->kode ?? ('A' . str_pad($index + 1, 2, '0', STR_PAD_LEFT))),
                (string) ($alt->no_kk ?? '-'),
                (string) $alt->nik,
                (string) $alt->nama_warga,
                (string) ($alt->rt_rw ?? '-'),
                (string) ($alt->pekerjaan ?? '-'),
                (string) ($alt->alamat ?? '-'),
            ];
            foreach ($kriteria as $k) {
                $row[] = (float) ($sawData['matrixX'][$alt->id][$k->id] ?? 0);
            }
            $datasetRows[] = $row;
        }

        $tmpFile = $this->buildXlsx([
            ['name' => 'Peringkat SAW', 'rows' => $rankingRows],
            ['name' => 'Dataset Warga', 'rows' => $datasetRows],
        ]);

        $filename = 'Rekapitulasi_Bansos_RT011_' . date('Y-m-d') . '.xlsx';

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Build a minimal valid OOXML .xlsx file using PHP ZipArchive.
     * ponytail: replaces PhpSpreadsheet until advanced formulas/charts are needed.
     */
    private function buildXlsx(array $sheets): string
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'saw_xlsx_');
        $zip = new \ZipArchive();
        if ($zip->open($tmpPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip Excel (.xlsx).');
        }

        $escape = static fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $colLetter = static function (int $idx): string {
            $letters = '';
            while ($idx >= 0) {
                $letters = chr(($idx % 26) + 65) . $letters;
                $idx = intdiv($idx, 26) - 1;
            }
            return $letters;
        };

        $sheetOverrides = '';
        $workbookSheets = '';
        $workbookRels = '';

        foreach ($sheets as $i => $sheet) {
            $num = $i + 1;
            $sheetName = $escape(mb_substr($sheet['name'], 0, 31));
            $sheetOverrides .= '<Override PartName="/xl/worksheets/sheet' . $num . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheets .= '<sheet name="' . $sheetName . '" sheetId="' . $num . '" r:id="rId' . $num . '"/>';
            $workbookRels .= '<Relationship Id="rId' . $num . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $num . '.xml"/>';

            $rows = $sheet['rows'];
            $colWidths = [];
            foreach ($rows as $row) {
                foreach ($row as $cIdx => $val) {
                    $len = mb_strlen((string) $val);
                    $colWidths[$cIdx] = max($colWidths[$cIdx] ?? 10, min(42, $len + 4));
                }
            }

            $colsXml = '<cols>';
            foreach ($colWidths as $cIdx => $w) {
                $cNum = $cIdx + 1;
                $colsXml .= '<col min="' . $cNum . '" max="' . $cNum . '" width="' . $w . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';

            $sheetDataXml = '<sheetData>';
            foreach ($rows as $rIdx => $row) {
                $rNum = $rIdx + 1;
                $styleAttr = $rIdx === 0 ? ' s="1"' : '';
                $sheetDataXml .= '<row r="' . $rNum . '">';
                foreach ($row as $cIdx => $val) {
                    $ref = $colLetter($cIdx) . $rNum;
                    if (is_int($val) || is_float($val)) {
                        $sheetDataXml .= '<c r="' . $ref . '" t="n"' . $styleAttr . '><v>' . $val . '</v></c>';
                    } else {
                        $sheetDataXml .= '<c r="' . $ref . '" t="inlineStr"' . $styleAttr . '><is><t>' . $escape((string) $val) . '</t></is></c>';
                    }
                }
                $sheetDataXml .= '</row>';
            }
            $sheetDataXml .= '</sheetData>';

            $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . $colsXml
                . $sheetDataXml
                . '</worksheet>';

            $zip->addFromString("xl/worksheets/sheet{$num}.xml", $sheetXml);
        }

        $stylesId = count($sheets) + 1;
        $workbookRels .= '<Relationship Id="rId' . $stylesId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $sheetOverrides
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $workbookSheets . '</sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $workbookRels
            . '</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE2E8F0"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>');

        $zip->close();

        return $tmpPath;
    }

    public function cetakWarga(Request $request, SawService $sawService)
    {
        $user = $request->user();
        $alternatif = Warga::where('user_id', $user->id)->firstOrFail();
        $sawData = $sawService->calculate();

        $userRank = null;
        foreach ($sawData['ranking'] as $item) {
            $itemId = $item['warga_id'] ?? $item['alternatif_id'] ?? null;
            if ($itemId == $alternatif->id) {
                $userRank = $item;
                break;
            }
        }

        return view('perhitungan.cetak-warga', compact('alternatif', 'userRank', 'sawData'));
    }
}
