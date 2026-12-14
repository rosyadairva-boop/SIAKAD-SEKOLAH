<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\StudentClassHistoryService;
use App\Models\StudentClassHistory;

class StudentController extends Controller
{
    // 1. MENAMPILKAN DATA SISWA + PENCARIAN
    public function index(Request $request)
    {
        $students = Student::with('schoolClass')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    // HALAMAN UTAMA SISWA AKTIF
    public function activeIndex()
    {
        $students = Student::where('status', 'aktif')
            ->with(['classHistories' => function ($query) {
                $query->orderBy('id');
            }])
            ->get();

        $years = $students
            ->map(function ($student) {
                return optional($student->classHistories->first())->academic_year;
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.active', compact('years', 'classes'));
    }

    // DAFTAR SISWA BERDASARKAN ANGKATAN
    public function activeByYear(Request $request, string $year)
    {
        // Ubah format URL 2026-2027 menjadi 2026/2027
        $academicYear = str_replace('-', '/', $year);

        $students = Student::with('schoolClass', 'classHistories')
            ->where('status', 'aktif')
            ->whereHas('classHistories', function ($query) use ($academicYear) {
                $query->where('grade_level', 'X')
                    ->where('academic_year', $academicYear);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.active-year', compact(
            'students',
            'year'
        ));
    }

    // HALAMAN UTAMA DATA ALUMNI
    public function alumniIndex()
    {
        $years = Student::where('status', 'alumni')
            ->with('classHistories')
            ->get()
            ->map(function ($student) {
                $history = $student->classHistories
                    ->firstWhere('grade_level', 'XII');

                if (!$history) {
                    return null;
                }

                $parts = explode('/', $history->academic_year);

                return isset($parts[1]) ? $parts[1] : null;
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $undeterminedCount = Student::where('status', 'alumni')
            ->whereDoesntHave('classHistories', function ($query) {
                $query->where('grade_level', 'XII');
            })
            ->count();

        return view('admin.students.alumni', compact(
            'years',
            'undeterminedCount'
        ));
    }

    // DAFTAR ALUMNI BERDASARKAN TAHUN KELULUSAN
    public function alumniByYear(Request $request, string $year)
    {
        $students = Student::with('schoolClass', 'classHistories')
            ->where('status', 'alumni')
            ->when($year === 'belum-ditentukan', function ($query) {
                $query->whereDoesntHave('classHistories', function ($history) {
                    $history->where('grade_level', 'XII');
                });
            }, function ($query) use ($year) {
                $query->whereHas('classHistories', function ($history) use ($year) {
                    $history->where('grade_level', 'XII')
                        ->whereRaw(
                            "SUBSTRING_INDEX(academic_year, '/', -1) = ?",
                            [$year]
                        );
                });
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.alumni-year', compact('students', 'year'));
    }


        // DAFTAR SISWA BERSTATUS BERHENTI
    public function stoppedIndex(Request $request)
    {
        $students = Student::with('schoolClass')
            ->where('status', 'berhenti')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nis', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.stopped', compact('students'));
    }

    // 2. FORM TAMBAH SISWA
    public function create()
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.create', compact('classes'));
    }

    // 3. MENAMBAH DATA SISWA
    public function store(
        Request $request,
        StudentClassHistoryService $historyService
    ) {
        $validated = $request->validate([
            'nis' => 'required|string|max:30|unique:students,nis',
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
        ]);

        DB::transaction(function () use ($validated, $historyService) {
            $student = Student::create($validated);

            $historyService->createInitialHistory($student);
        });

        return redirect()->route('admin.students.active')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // 4. DETAIL SISWA
    public function show(Student $student)
    {
        $student->load([
            'schoolClass',
            'classHistories' => function ($query) {
                $query->with('schoolClass')
                    ->orderByDesc('started_at')
                    ->orderByDesc('id');
            },
            'semesterGrades' => function ($query) {
                $query->whereHas('finalization', function ($finalization) {
                    $finalization->where('status', 'finalized');
                })
                ->with([
                    'finalization.schoolClass',
                    'finalization.subject',
                    'finalization.teacher',
                ])
                ->orderByDesc('id');
            },
        ]);

        $classes = SchoolClass::orderBy('academic_year')
            ->orderBy('grade')
            ->orderBy('class_name')
            ->get();

        return view('admin.students.show', compact('student', 'classes'));
    }

    // MEMPERBARUI TANGGAL RIWAYAT KELAS SISWA
    public function updateHistoryDates(
        Request $request,
        Student $student,
        StudentClassHistory $history
    ) {
        // Pastikan riwayat tersebut benar-benar milik siswa ini.
        abort_unless(
            (int) $history->student_id === (int) $student->id,
            404
        );

        $validated = $request->validate([
            'started_at' => [
                'nullable',
                'date',
            ],
            'ended_at' => [
                'nullable',
                'date',
                'after_or_equal:started_at',
            ],
        ], [
            'started_at.date' => 'Tanggal mulai tidak valid.',
            'ended_at.date' => 'Tanggal selesai tidak valid.',
            'ended_at.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // Riwayat yang masih berlangsung tidak boleh memiliki tanggal selesai.
        if (
            $history->status === 'berlangsung' &&
            !empty($validated['ended_at'])
        ) {
            throw ValidationException::withMessages([
                'ended_at' => 'Riwayat yang masih berlangsung belum boleh memiliki tanggal selesai.',
            ]);
        }

        $history->update([
            'started_at' => $validated['started_at'] ?? null,
            'ended_at' => $validated['ended_at'] ?? null,
        ]);

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Tanggal riwayat kelas berhasil diperbarui.');
    }

    // 5. FORM EDIT SISWA
    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    // 6. UPDATE DATA SISWA
    public function update(
        Request $request,
        Student $student,
        StudentClassHistoryService $historyService
    ) {
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'nis')->ignore($student->id),
            ],
            'name' => 'required|string|max:100',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'status' => 'required|in:aktif,berhenti,alumni',
        ]);

        $destinationId = (int) $validated['class_id'];
        $currentClassId = (int) $student->class_id;

        if (
            $destinationId !== $currentClassId &&
            (
                $student->status !== 'aktif' ||
                $validated['status'] !== 'aktif'
            )
        ) {
            throw ValidationException::withMessages([
                'class_id' => 'Perpindahan kelas hanya diperbolehkan untuk siswa yang berstatus aktif.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $student,
            $historyService,
            $destinationId,
            $currentClassId
        ) {
            if ($destinationId !== $currentClassId) {
                $destination = SchoolClass::findOrFail($destinationId);

                $historyService->moveStudent($student, $destination);
            }

            $historyService->synchronizeStatus(
                $student,
                $validated['status']
            );

            $student->update($validated);
        });

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Mengubah status satu atau beberapa siswa sekaligus.
     */
    public function bulkUpdateStatus(
        Request $request,
        StudentClassHistoryService $historyService
    ) {
        $validated = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id',
            ],
            'status' => ['required', 'in:aktif,berhenti,alumni'],
        ], [
            'student_ids.required' => 'Pilih minimal satu siswa.',
            'student_ids.min' => 'Pilih minimal satu siswa.',
            'status.required' => 'Pilih status tujuan.',
        ]);

        $updated = 0;
        $unchanged = 0;

        DB::transaction(function () use (
            $validated,
            $historyService,
            &$updated,
            &$unchanged
        ) {
            $students = Student::whereIn('id', $validated['student_ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($students->count() !== count($validated['student_ids'])) {
                throw ValidationException::withMessages([
                    'student_ids' => 'Sebagian data siswa tidak ditemukan.',
                ]);
            }

            foreach ($students as $student) {
                if ($student->status === $validated['status']) {
                    $unchanged++;
                    continue;
                }

                $historyService->synchronizeStatus(
                    $student,
                    $validated['status']
                );

                $student->update([
                    'status' => $validated['status'],
                ]);

                $updated++;
            }
        });

        return back()->with(
            'success',
            "Perubahan status selesai. {$updated} siswa diperbarui dan {$unchanged} siswa tidak berubah."
        );
    }

    /**
     * Mengaktifkan kembali siswa yang sebelumnya berhenti.
     */
    public function reactivate(
        Request $request,
        Student $student,
        StudentClassHistoryService $historyService
    ) {
        $validated = $request->validate([
            'class_id' => [
                'required',
                'integer',
                'exists:classes,id',
            ],
        ], [
            'class_id.required' => 'Pilih kelas tujuan terlebih dahulu.',
            'class_id.exists' => 'Kelas tujuan tidak ditemukan.',
        ]);

        $destination = SchoolClass::findOrFail(
            $validated['class_id']
        );

        $historyService->reactivateStudent(
            $student,
            $destination
        );

        return redirect()
            ->route('admin.students.show', $student->id)
            ->with('success', 'Siswa berhasil diaktifkan kembali.');
    }

    // 7. MENONAKTIFKAN DATA SISWA (SOFT DELETE)
    public function destroy(Student $student)
    {
        try {
            // Menonaktifkan siswa tanpa menghapus data secara permanen.
            // Riwayat kelas dan nilai akademik tetap tersimpan.
            $student->delete();

            // Respons JSON untuk proses AJAX
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data siswa berhasil dinonaktifkan!',
                ]);
            }

            // Respons biasa jika bukan AJAX
            return redirect()->route('admin.students.index')
                ->with('success', 'Data siswa berhasil dinonaktifkan.');

        } catch (\Throwable $e) {

            // Catat kesalahan untuk pemeriksaan
            report($e);

            // Respons JSON jika proses melalui AJAX
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data siswa gagal dinonaktifkan.',
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Data siswa gagal dinonaktifkan.');
        }
    }

    // 8. DOWNLOAD TEMPLATE IMPORT    
    public function downloadTemplate()
    {
        $xmlHead = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

        // Header kolom template
        $headers = [
            'NIS',
            'Nama Siswa',
            'Jenis Kelamin (L/P)',
            'Tanggal Lahir (YYYY-MM-DD)',
            'Alamat',
        ];

        // Membuat worksheet
        $sheet = $xmlHead
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews>'
            . '<sheetView workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView>'
            . '</sheetViews>'
            . '<sheetFormatPr defaultRowHeight="22"/>'
            . '<cols>'
            . '<col min="1" max="1" width="20" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="3" width="25" customWidth="1"/>'
            . '<col min="4" max="4" width="32" customWidth="1"/>'
            . '<col min="5" max="5" width="45" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>';

        // Baris header
        $sheet .= '<row r="1" ht="32" customHeight="1">';

        foreach ($headers as $index => $header) {
            $column = chr(65 + $index);

            $sheet .= '<c r="' . $column . '1" s="1" t="inlineStr">'
                . '<is><t xml:space="preserve">'
                . htmlspecialchars($header, ENT_XML1 | ENT_QUOTES, 'UTF-8')
                . '</t></is></c>';
        }

        $sheet .= '</row>';
        $sheet .= '</sheetData>';

        // Filter header
        $sheet .= '<autoFilter ref="A1:E1"/>';

        $sheet .= '</worksheet>';

        // Struktur workbook
        $contentTypes = $xmlHead
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = $xmlHead
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Template Siswa" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        // Desain Excel
        $styles = $xmlHead
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'

            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'

            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'

            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFD9E2F3"/></left>'
            . '<right style="thin"><color rgb="FFD9E2F3"/></right>'
            . '<top style="thin"><color rgb="FFD9E2F3"/></top>'
            . '<bottom style="thin"><color rgb="FFD9E2F3"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'

            . '<cellStyleXfs count="1">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>'
            . '</cellStyleXfs>'

            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="49" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center" wrapText="1"/>'
            . '</xf>'
            . '</cellXfs>'

            . '<cellStyles count="1">'
            . '<cellStyle name="Normal" xfId="0" builtinId="0"/>'
            . '</cellStyles>'

            . '</styleSheet>';

        // Membuat file XLSX
        $tmp = sys_get_temp_dir()
            . DIRECTORY_SEPARATOR
            . 'template_siswa_' . uniqid() . '.xlsx';

        $zip = new \ZipArchive();

        if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat template Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->addFromString('xl/styles.xml', $styles);

        $zip->close();

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download(
            $tmp,
            'template_siswa_SIAKAD.xlsx',
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
    }


    // 9. IMPORT DATA SISWA
    public function import(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'file' => 'required|file|mimes:xlsx,csv,txt|max:5120',
        ], [
            'class_id.required' => 'Silakan pilih kelas tujuan.',
            'class_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'file.required' => 'Silakan pilih file terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $ext = strtolower(
                $request->file('file')->getClientOriginalExtension()
            );

            $rows = $this->readRows(
                $request->file('file')->getRealPath(),
                $ext
            );

            [$imported, $skipped] = $this->saveRows(
                $rows,
                (int) $validated['class_id'],
                app(StudentClassHistoryService::class)
            );

            return redirect()->route('admin.students.index')
                ->with(
                    'success',
                    "Import selesai! {$imported} data berhasil diproses dan {$skipped} data dilewati."
                );

        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors([
                    'file' => 'Terjadi kesalahan saat membaca file. Periksa kembali format dan isi Excel.',
                ])
                ->withInput();
        }
    }

    // 10. EXPORT DATA SISWA KE EXCEL
    public function export()
    {
        $students = Student::where('status', 'aktif')
            ->with('schoolClass')
            ->orderBy('name')
            ->get();

        $rows = [
            [
                'NIS',
                'Nama Siswa',
                'Jenis Kelamin',
                'Tanggal Lahir',
                'Alamat',
                'Kelas',
                'Status Siswa',
            ],
        ];

        foreach ($students as $student) {
            $rows[] = [
                (string) $student->nis,
                (string) $student->name,
                (string) $student->gender,
                $student->birth_date
                    ? (string) $student->birth_date
                    : '-',
                (string) ($student->address ?? '-'),
                (string) ($student->schoolClass->class_name ?? '-'),
                ucfirst((string) ($student->status ?? '-')),
            ];
        }

        // Membuat worksheet Excel
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="18" customWidth="1"/>'
            . '<col min="2" max="2" width="30" customWidth="1"/>'
            . '<col min="3" max="3" width="18" customWidth="1"/>'
            . '<col min="4" max="4" width="20" customWidth="1"/>'
            . '<col min="5" max="5" width="40" customWidth="1"/>'
            . '<col min="6" max="6" width="20" customWidth="1"/>'
            . '<col min="7" max="7" width="20" customWidth="1"/>'
            . '</cols><sheetData>';

        foreach ($rows as $i => $row) {
            $r = $i + 1;

            $sheet .= '<row r="' . $r . '">';

            foreach ($row as $c => $value) {
                $ref = chr(65 + $c) . $r;
                $style = ($r === 1) ? 2 : 1;

                $sheet .= '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                    . htmlspecialchars(
                        (string) $value,
                        ENT_XML1 | ENT_QUOTES,
                        'UTF-8'
                    )
                    . '</t></is></c>';
            }

            $sheet .= '</row>';
        }

        $sheet .= '</sheetData></worksheet>';

        $xmlHead = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

        $contentTypes = $xmlHead
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = $xmlHead
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Data Siswa" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = $xmlHead
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        // Tampilan Excel seperti Export Guru
        $styles = $xmlHead
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F3864"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color auto="1"/></left><right style="thin"><color auto="1"/></right><top style="thin"><color auto="1"/></top><bottom style="thin"><color auto="1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="49" fontId="2" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        // Membuat file Excel
        $tmp = sys_get_temp_dir()
            . DIRECTORY_SEPARATOR
            . 'siswa_' . uniqid() . '.xlsx';

        $zip = new \ZipArchive();

        if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat file Excel.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->addFromString('xl/styles.xml', $styles);

        $zip->close();

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download($tmp, 'data-siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    // 11. MENYIMPAN DATA HASIL IMPORT (SUDAH DIOPTIMASI)
    private function saveRows(
        array $rows,
        int $classId,
        StudentClassHistoryService $historyService
    ): array {
        $imported = 0;
        $skipped = 0;

        // Buang baris header
        array_shift($rows);

        // 1. Bersihkan dan validasi semua baris di memori terlebih dahulu
        $validRows = [];
        $nisList = [];

        foreach ($rows as $row) {
            $row = array_map(fn ($value) => trim((string) $value), $row);

            if (count(array_filter($row, fn ($value) => $value !== '')) === 0) {
                continue;
            }

            $nis = preg_replace('/^\xEF\xBB\xBF/', '', $row[0] ?? '');
            $nama = $row[1] ?? '';
            $gender = strtoupper(substr($row[2] ?? '', 0, 1));
            $birthDate = $row[3] ?? '';
            $address = $row[4] ?? '';

            if ($nis === '' || $nama === '' || !in_array($gender, ['L', 'P'], true)) {
                $skipped++;
                continue;
            }

            if ($birthDate !== '') {
                try {
                    $birthDate = is_numeric($birthDate)
                        ? Carbon::create(1899, 12, 30)->addDays((int) $birthDate)->format('Y-m-d')
                        : Carbon::parse($birthDate)->format('Y-m-d');
                } catch (\Throwable $e) {
                    $skipped++;
                    continue;
                }
            } else {
                $birthDate = null;
            }

            // Hindari duplikat NIS di dalam file Excel yang sama
            if (isset($validRows[$nis])) {
                $skipped++;
                continue;
            }

            $validRows[$nis] = [
                'nis' => $nis,
                'name' => $nama,
                'gender' => $gender,
                'birth_date' => $birthDate,
                'address' => $address !== '' ? $address : null,
            ];
            $nisList[] = $nis;
        }

        if (empty($validRows)) {
            return [$imported, $skipped];
        }

        DB::transaction(function () use (
            $validRows,
            $nisList,
            $classId,
            $historyService,
            &$imported,
            &$skipped
        ) {
            $destination = SchoolClass::findOrFail($classId);

            // 2. Ambil semua siswa yang sudah ada SEKALI SAJA (menghilangkan N+1 query)
            $existingStudents = Student::whereIn('nis', $nisList)
                ->get()
                ->keyBy('nis');

            foreach ($validRows as $nis => $data) {
                $student = $existingStudents->get($nis);
                $isNew = is_null($student);

                if ($isNew) {
                    $student = new Student(['nis' => $nis]);
                    $student->status = 'aktif';
                } elseif ((int) $student->class_id !== (int) $destination->id) {
                    if ($student->status !== 'aktif') {
                        $skipped++;
                        continue;
                    }

                    $historyService->moveStudent($student, $destination);
                    $student->refresh();
                }

                $student->fill([
                    'name' => $data['name'],
                    'gender' => $data['gender'],
                    'birth_date' => $data['birth_date'],
                    'address' => $data['address'],
                    'class_id' => $destination->id,
                ]);

                $student->save();

                // Hanya buat initial history jika siswa baru
                if ($isNew) {
                    $historyService->createInitialHistory($student);
                }

                $imported++;
            }
        });

        return [$imported, $skipped];
    }

    // 12. MEMBACA FILE CSV ATAU XLSX
    private function readRows(string $path, string $ext): array
    {
        if (in_array($ext, ['csv', 'txt'], true)) {
            $handle = fopen($path, 'r');

            if (!$handle) {
                throw ValidationException::withMessages([
                    'file' => 'File tidak dapat dibaca.',
                ]);
            }

            $first = (string) fgets($handle);
            $delimiter = str_contains($first, ';') ? ';' : ',';

            rewind($handle);

            $rows = [];

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $rows[] = $row;
            }

            fclose($handle);

            return $rows;
        }

        if ($ext === 'xlsx') {
            return $this->readXlsx($path);
        }

        throw ValidationException::withMessages([
            'file' => 'Format file belum didukung. Gunakan XLSX atau CSV.',
        ]);
    }

    // 13. MEMBACA FILE XLSX DENGAN CEPAT (TANPA XPATH BERULANG)
    private function readXlsx(string $path): array
    {
        $zip = new \ZipArchive();

        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'file' => 'File Excel tidak dapat dibuka.',
            ]);
        }

        $shared = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');

        if ($sharedXml !== false) {
            $sx = simplexml_load_string($sharedXml);
            if ($sx !== false && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                        $shared[] = $text;
                    } else {
                        $shared[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw ValidationException::withMessages([
                'file' => 'Lembar data di file Excel tidak ditemukan.',
            ]);
        }

        $sheet = simplexml_load_string($sheetXml);
        if ($sheet === false || !isset($sheet->sheetData->row)) {
            throw ValidationException::withMessages([
                'file' => 'Struktur file Excel tidak valid.',
            ]);
        }

        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $data = [];

            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                // Ambil huruf kolom (misal 'A', 'B', 'AA')
                $letters = rtrim($ref, '0123456789');

                $index = 0;
                $len = strlen($letters);
                for ($i = 0; $i < $len; $i++) {
                    $index = $index * 26 + (ord($letters[$i]) - 64);
                }
                $index--;

                $type = (string) $cell['t'];

                if ($type === 's') {
                    $value = $shared[(int) $cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                // Kita hanya butuh 5 kolom pertama (A sampai E / index 0-4)
                if ($index <= 4) {
                    $data[$index] = $value;
                }
            }

            if (!empty($data)) {
                $rows[] = [
                    $data[0] ?? '',
                    $data[1] ?? '',
                    $data[2] ?? '',
                    $data[3] ?? '',
                    $data[4] ?? '',
                ];
            }
        }

        return $rows;
    }

    /**
     * Menghapus beberapa siswa aktif sekaligus.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'required|integer|distinct|exists:students,id',
        ], [
            'student_ids.required' => 'Pilih minimal satu siswa terlebih dahulu.',
            'student_ids.min' => 'Pilih minimal satu siswa terlebih dahulu.',
            'student_ids.*.exists' => 'Terdapat data siswa yang tidak ditemukan.',
        ]);

        // Ambil hanya siswa yang masih berstatus aktif.
        $students = Student::where('status', 'aktif')
            ->whereIn('id', $validated['student_ids'])
            ->get();

        if ($students->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ada siswa aktif yang dapat dihapus.'
            );
        }

        $totalDeleted = $students->count();

        DB::transaction(function () use ($students) {
            foreach ($students as $student) {
                $student->delete();
            }
        });

        return back()->with(
            'success',
            $totalDeleted . ' data siswa berhasil dihapus.'
        );
    }
}