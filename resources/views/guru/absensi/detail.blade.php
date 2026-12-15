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

    .ia-btn { display:inline-block; padding:9px 18px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer; text-decoration:none; }
    .ia-primary { background:#1f3f99; border-color:#1f3f99; color:#fff; }
    .ia-primary:hover { background:#172f75; border-color:#172f75; }
    .ia-sm { padding:7px 16px; font-size:12px; }

    .ia-table { overflow-x:auto; border:1px solid #e2e8f0; border-radius:10px; }
    .ia-table table { width:100%; min-width:760px; border-collapse:collapse; font-size:14px; text-align:left; }
    .ia-table th { background:#f1f5f9; padding:14px 16px; color:#334155; }
    .ia-table td { padding:12px 16px; border-top:1px solid #e2e8f0; color:#475569; }

    /* Status memakai warna yang sama dengan dropdown di input absensi */
    .ia-status { display:inline-block; min-width:80px; text-align:center; padding:6px 14px; border-radius:8px; font-size:13px; font-weight:600; border:1px solid transparent; }
    .ia-status.s-Hadir { background-color:#f0fdf4; color:#15803d; border-color:#bbf7d0; }
    .ia-status.s-Sakit { background-color:#fffbeb; color:#b45309; border-color:#fde68a; }
    .ia-status.s-Izin  { background-color:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
    .ia-status.s-Alpa  { background-color:#fef2f2; color:#b91c1c; border-color:#fecaca; }
    .ia-status.s-lain  { background-color:#f1f5f9; color:#475569; border-color:#e2e8f0; }

    .ia-bottom { position:sticky; bottom:0; display:flex; justify-content:flex-end; gap:10px; margin-top:16px; padding:14px 0; background:#fff; border-top:1px solid #e2e8f0; }
    .ia-success { margin-bottom:20px; padding:14px 18px; border-radius:9px; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:13px; }
    @media (max-width:640px) { .ia-logo { display:none; } }
</style>

<div class="ia">

    <div class="ia-head">
        <div>
            <small>KEHADIRAN SISWA &bull; DETAIL ABSENSI</small>
            <h1>Detail Absensi Siswa</h1>
            <p>Lihat dan kelola detail kehadiran siswa berdasarkan jadwal mengajar.</p>
        </div>
        <div class="ia-logo">
            <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
        </div>
    </div>

    @if (session('success'))
        <div class="ia-success">{{ session('success') }}</div>
    @endif

    <div class="ia-card">
        <h2 class="ia-h">Informasi Jadwal</h2>
        <div class="ia-info">
            <div>Kelas<strong>{{ $schedule->schoolClass->class_name }}</strong></div>
            <div>Mata Pelajaran<strong>{{ $schedule->subject->name }}</strong></div>
            <div>Tanggal<strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</strong></div>
            <div>Jumlah Siswa Tercatat<strong>{{ $students->count() }} siswa</strong></div>
        </div>
    </div>

    <div class="ia-card">
        <div class="ia-top">
            <div>
                <h2 class="ia-h">Daftar Kehadiran Siswa <span class="ia-pill">Jumlah siswa: {{ $students->count() }}</span></h2>
            </div>
        </div>

        <div class="ia-table">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $student->nis }}</td>

                            <td style="font-weight:600;">{{ $student->name }}</td>

                            <td>
                                @php
                                    $kelasStatus = in_array($student->status, ['Hadir', 'Sakit', 'Izin', 'Alpa'], true)
                                        ? 's-' . $student->status
                                        : 's-lain';
                                @endphp
                                <span class="ia-status {{ $kelasStatus }}">{{ $student->status }}</span>
                            </td>

                            <td>
                                <a href="{{ route('guru.absensi.edit', [
                                        $schedule->id,
                                        $date,
                                        $student->attendance_id
                                   ]) }}"
                                   class="ia-btn ia-primary ia-sm">
                                    Edit
                                </a>
                            </td>

                            <td>{{ $student->note ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Bar tombol bawah (menempel saat scroll, sama seperti input absensi) --}}
        <div class="ia-bottom">
            <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}" class="ia-btn ia-primary">&larr; Kembali</a>
        </div>
    </div>
</div>
@endsection