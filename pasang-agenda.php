<?php
// Jalankan dari folder proyek: php pasang-agenda.php

if (!is_file(__DIR__ . '/artisan')) {
    exit("Taruh skrip ini sejajar dengan file artisan.\n");
}

function tulis(string $path, string $isi): void
{
    $penuh = __DIR__ . '/' . $path;
    if (!is_dir(dirname($penuh))) mkdir(dirname($penuh), 0777, true);
    if (is_file($penuh)) copy($penuh, __DIR__ . '/storage/' . basename($path) . '.bak');
    file_put_contents($penuh, $isi);
}

tulis('database/migrations/2026_12_13_200000_create_agenda_akademik_table.php', <<<'MIGRASI'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agenda_akademik')) return;

        Schema::create('agenda_akademik', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('judul', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_akademik');
    }
};
MIGRASI);

tulis('app/Http/Controllers/AgendaAkademikController.php', <<<'KONTROL'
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
KONTROL);

tulis('resources/views/partials/kalender-akademik.blade.php', <<<'TAMPIL'
@php
    $agenda = \Illuminate\Support\Facades\DB::table('agenda_akademik')->orderBy('tanggal')->get(['id', 'tanggal', 'judul']);
    $admin = auth()->user()->role === 'admin';
@endphp
<style>
    .ka { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden; }
    .ka-atas { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; background: #13264b; color: #fff; text-align: center; }
    .ka-atas button { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,.12); }
    .ka-isi { padding: 16px 20px; font-size: 13px; }
    .ka-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
    .ka-grid b { font-size: 11px; color: #6b7280; }
    .ka-grid span { padding: 7px 0; border-radius: 8px; cursor: pointer; }
    .ka-grid .ada { background: #ffede8; color: #c2410c; font-weight: 700; }
    .ka-grid .kini { background: #13264b; color: #fff; }
    .ka-isi li { display: flex; gap: 10px; padding: 9px 0; border-bottom: 1px solid #f1f5f9; }
    .ka-isi li em { font-style: normal; font-weight: 700; color: #ff6b4a; }
    .ka-isi li span { flex: 1; }
    .ka-isi li button { font-size: 12px; font-weight: 600; color: #1e3a8a; }
    .ka-isi li button.hapus { color: #dc2626; }
    .ka-form { display: grid; gap: 8px; margin-top: 14px; }
    .ka-form input { border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
    .ka-form .utama { padding: 9px; border-radius: 8px; background: #13264b; color: #fff; font-weight: 600; }
</style>

<div class="ka" id="kalenderAkademik">
    <div class="ka-atas">
        <button type="button" data-geser="-1" aria-label="Bulan sebelumnya">&lsaquo;</button>
        <div><h3 style="font-weight:700">Kalender Akademik</h3><p data-judul></p></div>
        <button type="button" data-geser="1" aria-label="Bulan berikutnya">&rsaquo;</button>
    </div>
    <div class="ka-isi">
        <div class="ka-grid" data-grid></div>
        <ul data-daftar></ul>

        @if ($admin)
            @if ($errors->has('tanggal') || $errors->has('judul'))
                <p style="color:#dc2626">{{ $errors->first('tanggal') ?: $errors->first('judul') }}</p>
            @endif
            <form class="ka-form" data-form method="POST" action="{{ route('agenda.simpan') }}">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="date" name="tanggal" required>
                <input type="text" name="judul" maxlength="150" placeholder="Nama kegiatan" required>
                <button class="utama" data-kirim>Tambah Agenda</button>
                <button type="button" data-batal hidden>Batal ubah</button>
            </form>
            <form data-hapus method="POST" hidden>@csrf @method('DELETE')</form>
        @endif
    </div>
</div>

<script>
(function () {
    const agenda = @json($agenda);
    const admin = @json($admin);
    const dasar = @json(url('/admin/agenda'));
    const root = document.getElementById('kalenderAkademik');
    const form = root.querySelector('[data-form]');
    const kini = new Date();
    const awal = @json(session('agenda_bulan'));
    let bulan = awal ? new Date(awal + 'T00:00') : new Date();
    bulan.setDate(1);

    function el(tag, teks, kelas) {
        const e = document.createElement(tag);
        e.textContent = teks;
        if (kelas) e.className = kelas;
        return e;
    }

    function mode(a) {
        form.action = a ? dasar + '/' + a.id : dasar;
        form.elements._method.value = a ? 'PUT' : 'POST';
        form.elements.tanggal.value = a ? a.tanggal : '';
        form.elements.judul.value = a ? a.judul : '';
        form.querySelector('[data-kirim]').textContent = a ? 'Simpan Perubahan' : 'Tambah Agenda';
        form.querySelector('[data-batal]').hidden = !a;
    }

    function gambar() {
        const th = bulan.getFullYear(), bl = bulan.getMonth();
        const grid = root.querySelector('[data-grid]');
        const daftar = root.querySelector('[data-daftar]');
        root.querySelector('[data-judul]').textContent = bulan.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        grid.replaceChildren(...['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].map(h => el('b', h)));
        daftar.replaceChildren();
        for (let i = 0; i < bulan.getDay(); i++) grid.append(el('i', ''));

        for (let t = 1; t <= new Date(th, bl + 1, 0).getDate(); t++) {
            const kunci = th + '-' + String(bl + 1).padStart(2, '0') + '-' + String(t).padStart(2, '0');
            const isi = agenda.filter(a => a.tanggal === kunci);
            const hariIni = new Date(th, bl, t).toDateString() === kini.toDateString();
            const sel = el('span', t, hariIni ? 'kini' : isi.length ? 'ada' : '');
            if (form) sel.onclick = () => { mode(null); form.elements.tanggal.value = kunci; form.elements.judul.focus(); };
            grid.append(sel);

            isi.forEach(a => {
                const li = document.createElement('li');
                li.append(el('em', t), el('span', a.judul));
                if (admin) {
                    const ubah = el('button', 'Ubah');
                    ubah.onclick = () => { mode(a); form.elements.judul.focus(); };
                    const hapus = el('button', 'Hapus', 'hapus');
                    hapus.onclick = () => {
                        if (!confirm('Hapus agenda "' + a.judul + '"?')) return;
                        const f = root.querySelector('[data-hapus]');
                        f.action = dasar + '/' + a.id;
                        f.submit();
                    };
                    li.append(ubah, hapus);
                }
                daftar.append(li);
            });
        }
        if (!daftar.children.length) daftar.append(el('li', 'Belum ada agenda bulan ini.'));
    }

    root.querySelectorAll('[data-geser]').forEach(b => b.onclick = () => {
        bulan.setMonth(bulan.getMonth() + Number(b.dataset.geser));
        gambar();
    });
    if (form) form.querySelector('[data-batal]').onclick = () => mode(null);
    gambar();
})();
</script>
TAMPIL);

$web = __DIR__ . '/routes/web.php';
if (!str_contains(file_get_contents($web), 'agenda.simpan')) {
    file_put_contents($web, <<<'RUTE'


// Agenda Kalender Akademik (hak admin dicek di controller)
Route::middleware('auth')->prefix('admin/agenda')->name('agenda.')->group(function () {
    Route::post('/', [\App\Http\Controllers\AgendaAkademikController::class, 'simpan'])->name('simpan');
    Route::put('/{id}', [\App\Http\Controllers\AgendaAkademikController::class, 'simpan'])->name('ubah');
    Route::delete('/{id}', [\App\Http\Controllers\AgendaAkademikController::class, 'hapus'])->name('hapus');
});
RUTE, FILE_APPEND);
}

echo "Berhasil. Lanjutkan dengan perintah migrate.\n";
