@php
    $agenda = \Illuminate\Support\Facades\DB::table('agenda_akademik')->orderBy('tanggal')->get(['id', 'tanggal', 'judul']);
    $admin = auth()->user()->role === 'admin';
@endphp
<style>
    .ka-grid span:hover { background: #e5e7eb; color: #111827; }
    .ka-grid span.pilih { background: #cbd5e1; color: #111827; font-weight: 700; }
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
    .ka-isi li button.hapus { color: #dc2646; }
    .ka-form { display: grid; gap: 8px; margin-top: 14px; }
    .ka-form input { border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
    .ka-form .utama { padding: 9px; border-radius: 8px; background: #13264b; color: #fff; font-weight: 600; }

    /* Style Pop-up Konfirmasi */
    .ka-modal { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); display: flex; align-items: center; justify-content: center; z-index: 9999; padding: 16px; }
    .ka-modal[hidden] { display: none; }
    .ka-modal-box { background: #fff; border-radius: 16px; padding: 20px; max-width: 340px; width: 100%; box-shadow: 0 10px 25px rgba(0,0,0,0.15); text-align: center; }
    .ka-modal-box h4 { font-weight: 700; font-size: 15px; color: #111827; margin-bottom: 6px; }
    .ka-modal-box p { font-size: 13px; color: #4b5563; margin-bottom: 18px; line-height: 1.4; }
    .ka-modal-aksi { display: flex; gap: 8px; justify-content: center; }
    .ka-modal-aksi button { flex: 1; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .ka-modal-batal { background: #f1f5f9; color: #334155; }
    .ka-modal-ya { background: #dc2646; color: #fff; }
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

    <!-- Pop-up Konfirmasi Hapus -->
    <div class="ka-modal" data-modal hidden>
        <div class="ka-modal-box">
            <h4>Hapus Agenda?</h4>
            <p data-modal-teks></p>
            <div class="ka-modal-aksi">
                <button type="button" class="ka-modal-batal" data-modal-batal>Batal</button>
                <button type="button" class="ka-modal-ya" data-modal-ya>Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const agenda = @json($agenda);
    const admin = @json($admin);
    const dasar = @json(url('/admin/agenda'));
    const root = document.getElementById('kalenderAkademik');
    const form = root.querySelector('[data-form]');
    const modal = root.querySelector('[data-modal]');
    const modalTeks = root.querySelector('[data-modal-teks]');
    let targetHapusId = null;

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
            if (form) sel.onclick = () => {
                grid.querySelectorAll('.pilih').forEach(s => s.classList.remove('pilih'));
                sel.classList.add('pilih');
                mode(null);
                form.elements.tanggal.value = kunci;
                form.elements.judul.focus();
            };
            grid.append(sel);

            isi.forEach(a => {
                const li = document.createElement('li');
                li.append(el('em', t), el('span', a.judul));
                if (admin) {
                    const ubah = el('button', 'Ubah');
                    ubah.onclick = () => { mode(a); form.elements.judul.focus(); };
                    const hapus = el('button', 'Hapus', 'hapus');
                    hapus.onclick = () => {
                        targetHapusId = a.id;
                        modalTeks.textContent = 'Agenda "' + a.judul + '" akan dihapus permanen.';
                        modal.hidden = false;
                    };
                    li.append(ubah, hapus);
                }
                daftar.append(li);
            });
        }
        if (!daftar.children.length) daftar.append(el('li', 'Belum ada agenda bulan ini.'));
    }

    // Aksi Modal Pop-up
    root.querySelector('[data-modal-batal]').onclick = () => {
        modal.hidden = true;
        targetHapusId = null;
    };
    root.querySelector('[data-modal-ya]').onclick = () => {
        if (!targetHapusId) return;
        const f = root.querySelector('[data-hapus]');
        f.action = dasar + '/' + targetHapusId;
        f.submit();
    };
    modal.onclick = (e) => {
        if (e.target === modal) {
            modal.hidden = true;
            targetHapusId = null;
        }
    };

    root.querySelectorAll('[data-geser]').forEach(b => b.onclick = () => {
        bulan.setMonth(bulan.getMonth() + Number(b.dataset.geser));
        gambar();
    });
    if (form) form.querySelector('[data-batal]').onclick = () => mode(null);
    gambar();
})();
</script>
