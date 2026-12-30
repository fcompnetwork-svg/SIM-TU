<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use ZipArchive;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Employee::class);

        $query = Employee::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('peran')) {
            $query->where('peran', $request->peran);
        }

        if ($request->filled('status_kepegawaian')) {
            $query->where('status_kepegawaian', $request->status_kepegawaian);
        }

        $employees = $query->orderBy('nama_lengkap')->paginate(15)->withQueryString();
        $peranList = Employee::PERAN;
        $statusList = Employee::STATUS_KEPEGAWAIAN;

        return view('pegawai.index', compact('employees', 'peranList', 'statusList'));
    }

    public function create(): View
    {
        Gate::authorize('create', Employee::class);

        $peranList = Employee::PERAN;
        $statusList = Employee::STATUS_KEPEGAWAIAN;

        return view('pegawai.form', compact('peranList', 'statusList'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Employee::class);

        $validated = $this->validateEmployee($request);
        Employee::create($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data guru / karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee): View
    {
        Gate::authorize('update', $employee);

        $peranList = Employee::PERAN;
        $statusList = Employee::STATUS_KEPEGAWAIAN;

        return view('pegawai.form', compact('employee', 'peranList', 'statusList'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('update', $employee);

        $validated = $this->validateEmployee($request);
        $employee->update($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data guru / karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        Gate::authorize('delete', $employee);

        $employee->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Data guru / karyawan berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        Gate::authorize('viewAny', Employee::class);

        $rows = [
            [
                'Nama Lengkap & Gelar',
                'NIP',
                'Pangkat / Golongan',
                'Jabatan Kedinasan',
                'Peran (guru / staf / pimpinan)',
                'Status Kepegawaian (PNS / PPPK / Honorer / GTT / PTT)',
                'Tempat Lahir',
                'Tanggal Lahir (YYYY-MM-DD)',
                'Nomor HP / WhatsApp',
            ],
            [
                'Drs. DIRWANTO',
                '19670512 199512 1 002',
                'Pembina Utama Muda / IV-c',
                'Kepala SMP Negeri 1 Sampang',
                'pimpinan',
                'PNS',
                'Cilacap',
                '1967-05-12',
                '081234567890',
            ],
            [
                'SRI MULYANI, S.Pd.',
                '19850410 201001 2 015',
                'Penata / III-c',
                'Guru Matematika',
                'guru',
                'PNS',
                'Sampang',
                '1985-04-10',
                '081298765432',
            ],
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_tpl_');
        $this->writeXlsxFile($tmpFile, $rows);

        return response()->download($tmpFile, 'template_data_guru_dan_karyawan.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function import(Request $request): RedirectResponse
    {
        Gate::authorize('create', Employee::class);

        $request->validate([
            'file_import' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ], [
            'file_import.required' => 'Pilih file CSV atau XLSX terlebih dahulu.',
            'file_import.mimes' => 'Format file harus CSV atau XLSX.',
        ]);

        $file = $request->file('file_import');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = $ext === 'xlsx' ? $this->parseXlsx($file->getRealPath()) : $this->parseCsv($file->getRealPath());

        if (count($rows) <= 1) {
            return back()->with('error', 'File tidak berisi data pegawai yang dapat diimpor.');
        }

        $imported = 0;
        DB::transaction(function () use ($rows, &$imported) {
            foreach ($rows as $index => $row) {
                if ($index === 0) {
                    continue; // Lewati header
                }

                $nama = trim((string) ($row[0] ?? ''));
                if ($nama === '') {
                    continue;
                }

                $peranRaw = strtolower(trim((string) ($row[4] ?? 'guru')));
                $peran = in_array($peranRaw, Employee::PERAN, true) ? $peranRaw : 'guru';

                $statusRaw = strtoupper(trim((string) ($row[5] ?? 'PNS')));
                if ($statusRaw === 'HONORER') {
                    $statusRaw = 'Honorer';
                }
                $status = in_array($statusRaw, Employee::STATUS_KEPEGAWAIAN, true) ? $statusRaw : 'PNS';

                $tglLahir = null;
                $rawDate = trim((string) ($row[7] ?? ''));
                if ($rawDate !== '') {
                    try {
                        if (is_numeric($rawDate)) {
                            $tglLahir = Carbon::createFromDate(1899, 12, 30)->addDays((int) $rawDate)->toDateString();
                        } elseif (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $rawDate)) {
                            $tglLahir = Carbon::createFromFormat('d/m/Y', $rawDate)->toDateString();
                        } elseif (preg_match('/^\d{1,2}-\d{1,2}-\d{4}$/', $rawDate)) {
                            $tglLahir = Carbon::createFromFormat('d-m-Y', $rawDate)->toDateString();
                        } else {
                            $tglLahir = Carbon::parse($rawDate)->toDateString();
                        }
                    } catch (\Throwable $e) {
                        $tglLahir = null;
                    }
                }

                Employee::create([
                    'nama_lengkap' => $nama,
                    'nip' => trim((string) ($row[1] ?? '')) ?: null,
                    'pangkat_golongan' => trim((string) ($row[2] ?? '')) ?: null,
                    'jabatan' => trim((string) ($row[3] ?? '')) ?: 'Guru / Staf',
                    'peran' => $peran,
                    'status_kepegawaian' => $status,
                    'tempat_lahir' => trim((string) ($row[6] ?? '')) ?: null,
                    'tanggal_lahir' => $tglLahir,
                    'no_hp' => trim((string) ($row[8] ?? '')) ?: null,
                ]);
                $imported++;
            }
        });

        return redirect()->route('pegawai.index')
            ->with('success', "Berhasil mengimpor {$imported} data guru & karyawan.");
    }

    private function validateEmployee(Request $request): array
    {
        return $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:40'],
            'pangkat_golongan' => ['nullable', 'string', 'max:80'],
            'jabatan' => ['required', 'string', 'max:150'],
            'peran' => ['required', Rule::in(Employee::PERAN)],
            'status_kepegawaian' => ['required', Rule::in(Employee::STATUS_KEPEGAWAIAN)],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap & gelar wajib diisi.',
            'jabatan.required' => 'Jabatan kedinasan wajib diisi.',
        ]);
    }

    private function parseCsv(string $path): array
    {
        $rows = [];
        $content = file_get_contents($path);
        $delimiter = str_contains((string) strtok($content, "\n"), ';') ? ';' : ',';

        if (($handle = fopen($path, 'r')) !== false) {
            while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (isset($data[0])) {
                    $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', $data[0]);
                }
                $rows[] = $data;
            }
            fclose($handle);
        }

        return $rows;
    }

    private function parseXlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssIdx = $zip->locateName('xl/sharedStrings.xml');
        if ($ssIdx !== false) {
            $stat = $zip->statIndex($ssIdx);
            if ($stat && ($stat['size'] ?? 0) <= 5 * 1024 * 1024 && ($ssXml = $zip->getFromIndex($ssIdx)) !== false) {
                $xml = @simplexml_load_string($ssXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
                if ($xml && isset($xml->si)) {
                    foreach ($xml->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } else {
                            $text = '';
                            foreach ($si->r as $r) {
                                $text .= (string) $r->t;
                            }
                            $sharedStrings[] = $text;
                        }
                    }
                }
            }
        }

        $rows = [];
        $sheetIdx = $zip->locateName('xl/worksheets/sheet1.xml');
        if ($sheetIdx !== false) {
            $stat = $zip->statIndex($sheetIdx);
            if ($stat && ($stat['size'] ?? 0) <= 5 * 1024 * 1024 && ($sheetXml = $zip->getFromIndex($sheetIdx)) !== false) {
                $xml = @simplexml_load_string($sheetXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
                if ($xml && isset($xml->sheetData->row)) {
                    foreach ($xml->sheetData->row as $rowNode) {
                        $row = array_fill(0, 9, '');
                        foreach ($rowNode->c as $cell) {
                            $ref = (string) $cell['r'];
                            $colLetters = preg_replace('/[0-9]/', '', $ref);
                            $colIdx = $this->colToIndex($colLetters);
                            if ($colIdx > 8) {
                                continue;
                            }
                            $type = (string) $cell['t'];
                            $val = (string) $cell->v;
                            if ($type === 's' && isset($sharedStrings[(int) $val])) {
                                $val = $sharedStrings[(int) $val];
                            } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                                $val = (string) $cell->is->t;
                            }
                            $row[$colIdx] = $val;
                        }
                        $rows[] = $row;
                    }
                }
            }
        }

        $zip->close();

        return $rows;
    }

    private function colToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    private function writeXlsxFile(string $path, array $rows): void
    {
        $strings = [];
        $stringIndex = [];
        foreach ($rows as $row) {
            foreach ($row as $val) {
                $str = (string) $val;
                if (! isset($stringIndex[$str])) {
                    $stringIndex[$str] = count($strings);
                    $strings[] = $str;
                }
            }
        }

        $esc = fn (string $v) => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $ssItems = '';
        foreach ($strings as $s) {
            $ssItems .= '<si><t>'.$esc($s).'</t></si>';
        }
        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.count($strings).'" uniqueCount="'.count($strings).'">'
            .$ssItems
            .'</sst>';

        $colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
        $widths = [28, 24, 26, 28, 28, 46, 16, 26, 22];
        $colsXml = '<cols>';
        foreach ($widths as $idx => $w) {
            $colNum = $idx + 1;
            $colsXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$w.'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheetRowsXml = '';
        foreach ($rows as $rIdx => $row) {
            $rNum = $rIdx + 1;
            $styleAttr = $rNum === 1 ? ' s="1"' : '';
            $sheetRowsXml .= '<row r="'.$rNum.'">';
            foreach ($row as $cIdx => $val) {
                $ref = $colLetters[$cIdx].$rNum;
                $sIdx = $stringIndex[(string) $val];
                $sheetRowsXml .= '<c r="'.$ref.'" t="s"'.$styleAttr.'><v>'.$sIdx.'</v></c>';
            }
            $sheetRowsXml .= '</row>';
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .$colsXml
            .'<sheetData>'.$sheetRowsXml.'</sheetData>'
            .'</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            .'</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Data Guru &amp; Karyawan" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();
    }
}
