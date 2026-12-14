<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Exports\GuruExport;
use App\Exports\GuruTemplateExport;
use App\Imports\GuruImport;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    // 1. MENAMPILKAN DATA GURU
    public function index(Request $request)
    {
        $search = $request->search;

        $gurus = User::with('teacher')
            ->where('role', 'guru')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                            $teacherQuery->where('nip', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('gurus'));
    }

    // 2. FORM TAMBAH GURU
    public function create()
    {
        return view('admin.guru.create');
    }

    // 3. DETAIL GURU
    public function show($id)
    {
        if (!view()->exists('admin.guru.show')) {
            return redirect()->route('admin.guru.edit', $id);
        }

        $teacher = User::with('teacher')
            ->where('role', 'guru')
            ->findOrFail($id);

        $profil = $teacher->teacher;

        $teacher->nip = $profil->nip ?? '-';
        $teacher->phone = $profil->phone ?? '-';
        $teacher->gender = $profil->gender ?? '-';
        $teacher->address = $profil->address ?? '-';

        $teacher->schedules = ($profil && method_exists($profil, 'schedules'))
            ? $profil->schedules
            : collect();

        return view('admin.guru.show', compact('teacher'));
    }

    // 4. FORM EDIT GURU
    public function edit($id)
    {
        $guru = User::with('teacher')
            ->where('role', 'guru')
            ->findOrFail($id);

        return view('admin.guru.edit', compact('guru'));
    }

    // 5. MENAMBAH GURU BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nip' => 'nullable|string|max:50|unique:teachers,nip',
        ]);

        DB::transaction(function () use ($request) {

            // Membuat akun login
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'guru',
            ]);

            // Membuat profil guru
            Teacher::create([
                'user_id' => $user->id,
                'nip' => $request->nip ?: null,
                'name' => $request->name,
            ]);
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru dan akun berhasil ditambahkan!');
    }

    // 6. MENGEDIT DATA GURU
    public function update(Request $request, $id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);

        $teacher = Teacher::where('user_id', $user->id)->first();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('teachers', 'nip')->ignore($teacher?->id),
            ],
        ]);

        DB::transaction(function () use ($request, $user) {

            // Update akun pengguna
            $user->name = $request->name;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            // Update atau membuat profil guru
            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $request->nip ?: null,
                    'name' => $request->name,
                ]
            );
        });

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // 7. MENGHAPUS DATA GURU
    public function destroy(Request $request, $id)
    {
        $user = User::where('role', 'guru')->findOrFail($id);

        // Ambil profil guru
        $teacher = Teacher::where('user_id', $user->id)->first();

        // Periksa apakah guru masih memiliki jadwal mengajar
        if ($teacher) {

            $memilikiJadwal = DB::table('schedules')
                ->where('teacher_id', $teacher->id)
                ->exists();

            // Batalkan penghapusan jika masih memiliki jadwal
            if ($memilikiJadwal) {

                $pesan = 'Guru tidak dapat dihapus karena masih memiliki jadwal mengajar. Silakan atur ulang jadwal guru terlebih dahulu.';

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $pesan,
                    ], 422);
                }

                return redirect()->route('admin.guru.index')
                    ->with('error', $pesan);
            }
        }

        // Hapus profil dan akun jika tidak memiliki jadwal
        DB::transaction(function () use ($user) {

            Teacher::where('user_id', $user->id)->delete();

            $user->delete();
        });

        // Respons untuk permintaan AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun guru berhasil dihapus!',
            ]);
        }

        // Respons biasa jika bukan AJAX
        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }

    // 8. EXPORT DATA GURU KE EXCEL
    public function export()
    {
        return Excel::download(
            new GuruExport(),
            'data-guru.xlsx'
        );
    }

    // 9. DOWNLOAD TEMPLATE IMPORT GURU
    public function downloadTemplate()
    {
        return Excel::download(
            new GuruTemplateExport(),
            'template-data-guru.xlsx'
        );
    }

    // 10. IMPORT DATA GURU DARI EXCEL
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
        ], [
            'file.required' => 'Silakan pilih file terlebih dahulu.',
            'file.mimes' => 'Format file harus XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new GuruImport();

        Excel::import(
            $import,
            $request->file('file')
        );

        return redirect()->route('admin.guru.index')
            ->with(
                'success',
                $import->importedCount . ' data guru berhasil diimport!'
            );
    }

}