<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaAkademikController extends Controller
{
    public function simpan(Request $request, $id = null)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate(
            ['tanggal' => ['required', 'date'], 'judul' => ['required', 'string', 'max:150']],
            ['tanggal.required' => 'Tanggal wajib diisi.', 'judul.required' => 'Nama kegiatan wajib diisi.']
        );

        if ($id) {
            DB::table('agenda_akademik')->where('id', $id)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('agenda_akademik')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return back()->with('success', 'Agenda disimpan.')->with('agenda_bulan', $data['tanggal']);
    }

    public function hapus(Request $request, $id)
    {
        abort_unless($request->user()->role === 'admin', 403);
        DB::table('agenda_akademik')->where('id', $id)->delete();

        return back()->with('success', 'Agenda dihapus.');
    }
}