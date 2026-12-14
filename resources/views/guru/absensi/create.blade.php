@extends('layouts.app')

@section('content')
<style>
    .ia { max-width:1200px; margin:0 auto; padding:24px 20px; }
    .ia-head { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:24px 28px; margin-bottom:20px; border-radius:14px; color:#fff; background:linear-gradient(100deg,#172657,#1d3da8); }
    .ia-head small { font-weight:700; letter-spacing:.04em; color:#bfdbfe; }
    .ia-head h1 { font-size:28px; font-weight:700; margin:4px 0; }
    .ia-head p { font-size:14px; color:#cbd5f5; }
    .ia-logo { flex-shrink:0; width:64px; height:64px; display:flex; align-items:center; justify-content:center; border-radius:12px; background:rgba(255,255,255,.14); }
    .ia-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:22px; margin-bottom:20px; }
    .ia-h { font-size:17px; font-weight:700; color:#0f172a; }
    .ia-info { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:12px; margin-top:14px; }
    .ia-info div { background:#f8fafc; border-radius:8px; padding:10px 12px; font-size:12px; text-transform:uppercase; color:#64748b; }
    .ia-info strong { display:block; margin-top:3px; font-size:15px; text-transform:none; color:#0f172a; }
    .ia-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:14px; margin-bottom:18px; }
    .ia-pill { display:inline-block; margin-left:8px; padding:3px 10px; border-radius:99px; font-size:12px; background:#dbeafe; color:#1d4ed8; }
    .ia-tools { display:flex; flex-wrap:wrap; align-items:flex-end; gap:10px; }
    .ia input, .ia select { border:1px solid #cbd5e1; border-radius:8px; font-size:13px; }
    .ia-btn { display:inline-block; padding:9px 18px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer; }

    .ia-primary { background:#1f3f99; border-color:#1f3f99; color:#fff; }
    .ia-primary:hover { background:#172f75; border-color:#172f75; }

    /* Tombol Hadir Semua berwarna hijau */
    #hadirSemua { background:#16a34a; border-color:#16a34a; color:#fff; }
    #hadirSemua:hover { background:#15803d; border-color:#15803d; }

    .ia-cancel { background:#9ca3af; border-color:#9ca3af; color:#fff; }
    .ia-cancel:hover { background:#6b7280; border-color:#6b7280; }
    .ia-table { overflow-x:auto; border:1px solid #e2e8f0; border-radius:10px; }
    .ia-table table { width:100%; min-width:760px; border-collapse:collapse; font-size:14px; text-align:left; }
    .ia-table th { background:#f1f5f9; padding:14px 16px; color:#334155; }
    .ia-table td { padding:12px 16px; border-top:1px solid #e2e8f0; color:#475569; }
    .ia-table select { width:140px; }
    .ia-table input { width:100%; min-width:190px; }
    .ia select.s-Hadir { background-color:#f0fdf4; color:#15803d; }
    .ia select.s-Sakit { background-color:#fffbeb; color:#b45309; }
    .ia select.s-Izin { background-color:#eff6ff; color:#1d4ed8; }
    .ia select.s-Alpa { background-color:#fef2f2; color:#b91c1c; }
    .ia-bottom { position:sticky; bottom:0; display:flex; justify-content:flex-end; gap:10px; margin-top:16px; padding:14px 0; background:#fff; border-top:1px solid #e2e8f0; }
    .ia-error { margin-bottom:20px; padding:14px 18px; border-radius:9px; background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; font-size:13px; }
    @media (max-width:640px) { .ia-logo { display:none; } }
</style>

<div class="ia">

    <div class="ia-head">
        <div>
            <small>KEHADIRAN SISWA &bull; INPUT ABSENSI</small>
            <h1>Input Absensi Siswa</h1>
            <p>Kelola dan catat kehadiran siswa berdasarkan jadwal mengajar.</p>
        </div>
        <div class="ia-logo">
            <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
        </div>
    </div>

    <div class="ia-card">
        <h2 class="ia-h">Informasi Jadwal</h2>
        <div class="ia-info">
            <div>Kelas<strong>{{ $schedule->schoolClass->class_name }}</strong></div>
            <div>Mata Pelajaran<strong>{{ $schedule->subject->name }}</strong></div>
            <div>Hari<strong>{{ $schedule->day }}</strong></div>
            <div>Waktu<strong>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</strong></div>
            <div>Ruangan<strong>{{ $schedule->room ?: '-' }}</strong></div>
        </div>
    </div>

    @if ($errors->any())
        <div class="ia-error">
            <strong>Periksa kembali data absensi.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.absensi.store', $schedule->id) }}" method="POST"
          onsubmit="return confirm('Apakah data absensi sudah benar dan ingin disimpan?')">
        @csrf

        {{-- Tanggal otomatis mengikuti tanggal hari ini --}}
        <input type="hidden" name="date" value="{{ now('Asia/Jakarta')->format('Y-m-d') }}">

        <div class="ia-card">
            <div class="ia-top">
                <div>
                    <h2 class="ia-h">Daftar Kehadiran Siswa <span class="ia-pill">Jumlah siswa: {{ $students->count() }}</span></h2>
                </div>

                <div class="ia-tools">
                    @if ($students->isNotEmpty())
                        <button type="button" class="ia-btn" id="hadirSemua">&#10003; Hadir Semua</button>
                    @endif
                </div>
            </div>

            @if ($students->isEmpty())
                <div class="text-center py-10 text-slate-500">
                    <p class="font-semibold">Belum ada siswa di kelas ini.</p>
                    <p class="text-sm mt-1">Tambahkan data siswa terlebih dahulu melalui menu Kelas.</p>
                </div>
            @else
                <div class="ia-table">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $index => $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->nis }}</td>
                                    <td class="font-semibold">{{ $student->name }}</td>
                                    <td>
                                        <input type="hidden" name="attendance[{{ $index }}][student_id]" value="{{ $student->id }}">
                                        <select name="attendance[{{ $index }}][status]" class="status" required>
                                            {{-- Ditampilkan "Alpha", disimpan sebagai "Alpa" --}}
                                            @foreach (['Hadir' => 'Hadir', 'Sakit' => 'Sakit', 'Izin' => 'Izin', 'Alpa' => 'Alpha'] as $nilai => $label)
                                                <option value="{{ $nilai }}" @selected(old("attendance.$index.status", 'Hadir') === $nilai)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="attendance[{{ $index }}][note]" value="{{ old("attendance.$index.note") }}" placeholder="Keterangan (opsional)" maxlength="1000">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ia-bottom">
                    <button type="submit" class="ia-btn ia-primary">Simpan Absensi</button>
                    <a href="{{ route('guru.absensi.index') }}" class="ia-btn ia-cancel">Batal</a>
                </div>
            @endif
        </div>
    </form>
</div>

<script>
(function () {
    const daftar = document.querySelectorAll('.ia select.status');
    const warnai = s => s.className = 'status s-' + s.value;

    daftar.forEach(s => {
        warnai(s);
        s.addEventListener('change', () => warnai(s));
    });

    document.getElementById('hadirSemua')?.addEventListener('click', () => {
        daftar.forEach(s => { s.value = 'Hadir'; warnai(s); });
    });
})();
</script>
@endsection
