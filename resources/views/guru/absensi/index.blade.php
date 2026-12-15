@extends('layouts.app')

@section('content')
<style>
    .ab-wrap { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 1px 3px rgba(15,23,42,.08); }
    .ab-head { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px; padding:24px 28px; color:#fff; background:linear-gradient(100deg,#172657,#1d3da8); }
    .ab-label { font-size:12px; font-weight:700; letter-spacing:.04em; color:#bfdbfe; }
    .ab-title { font-size:26px; font-weight:700; margin:4px 0; }
    .ab-muted { font-size:14px; color:#cbd5f5; }
    .ab-right { display:flex; align-items:center; gap:14px; text-align:right; font-size:14px; }
    .ab-logo, .ab-icon { display:flex; align-items:center; justify-content:center; flex-shrink:0; width:48px; height:48px; border-radius:10px; }
    .ab-logo { background:rgba(255,255,255,.14); }
    .ab-icon { background:#2f55c4; color:#fff; }
    .ab-logo svg, .ab-icon svg { width:26px; height:26px; }
    .ab-body { display:grid; grid-template-columns:minmax(0,2fr) minmax(240px,1fr); gap:20px; padding:28px; align-items:start; background:linear-gradient(160deg,#f5f8ff 0%,#e7eefc 55%,#dbe6fa 100%); }
    .ab-h { font-size:20px; font-weight:700; color:#0f172a; margin-bottom:16px; }
    .ab-pill { display:inline-block; font-size:12px; font-weight:600; padding:4px 10px; margin-left:8px; border-radius:99px; background:#dbeafe; color:#1d4ed8; }
    .ab-item, .ab-side { background:#fff; border:1px solid #d3e0f5; border-radius:14px; padding:18px; box-shadow:0 2px 8px rgba(30,58,138,.08); }
    .ab-item { margin-bottom:16px; }
    .ab-info { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:16px; padding-top:16px; border-top:1px solid #e2e8f0; font-size:14px; color:#475569; }
    .ab-actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:16px; }

    /* Tombol Mulai Absensi & Riwayat Absensi */
    .ab-btn { flex:1; min-width:160px; padding:10px; border-radius:8px; text-align:center; font-size:14px; font-weight:600; text-decoration:none;
        transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease, color .2s ease; }
    .ab-primary { background:#1f3f99; color:#fff; }
    .ab-primary:hover { background:#172f75; transform:translateY(-3px); box-shadow:0 8px 16px rgba(31,63,153,.35); }
    .ab-secondary { background:#f8fafc; color:#334155; border:1px solid #cbd5e1; }
    .ab-secondary:hover { background:#eff6ff; color:#1d4ed8; border-color:#93b4f0; transform:translateY(-3px); box-shadow:0 8px 16px rgba(15,23,42,.12); }
    .ab-primary:active, .ab-secondary:active { transform:translateY(0); box-shadow:none; }
    .ab-disabled { background:#cbd5e1; color:#475569; cursor:not-allowed; }

    .ab-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin:14px 0; }
    .ab-stats div { border:1px solid #e2e8f0; border-radius:8px; padding:10px; font-size:12px; color:#64748b; }
    .ab-stats strong { display:block; font-size:18px; color:#0f172a; }
    .ab-note { font-size:12px; padding:12px; border-radius:8px; background:#eff6ff; border:1px solid #bfdbfe; color:#1e3a8a; }
    .ab-empty { padding:32px; text-align:center; color:#64748b; border:1px dashed #a9bde3; border-radius:14px; margin-bottom:16px; background:rgba(255,255,255,.65); }
    @media (max-width:900px) { .ab-body { grid-template-columns:1fr; padding:18px; } }
    @media (max-width:640px) { .ab-info { grid-template-columns:1fr; } }
</style>

@php
    $sekarang = now('Asia/Jakarta')->locale('id');
    $hari = $sekarang->translatedFormat('l');
    $semester = $sekarang->month >= 7 ? 'Ganjil' : 'Genap';

    [$hariIni, $hariLain] = $schedules->partition(fn ($s) => strtolower(trim($s->day)) === strtolower($hari));

    // Ganti jika nama route untuk mengisi absensi di proyek Anda berbeda
    $ruteMulai = 'guru.absensi.create';

    $ikon = '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>';

    // Ringkasan diambil dari tanggal absensi terbaru pada jadwal guru ini
    $absen = \Illuminate\Support\Facades\DB::table('attendances')->whereIn('schedule_id', $schedules->pluck('id'));
    $tanggalAbsen = (clone $absen)->max('date');
    $rekap = $tanggalAbsen
        ? (clone $absen)->whereDate('date', $tanggalAbsen)->pluck('status')->countBy()
        : collect();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="ab-wrap">

        <div class="ab-head">
            <div>
                <p class="ab-label">KEHADIRAN SISWA</p>
                <h1 class="ab-title">Absensi Siswa</h1>
                <p class="ab-muted">Pilih jadwal mengajar untuk melakukan absensi siswa.</p>
            </div>
            <div class="ab-right">
                <div>
                    <p>{{ $sekarang->translatedFormat('l, d F Y') }}</p>
                    <p class="ab-muted">Semester {{ $semester }}</p>
                </div>
                <div class="ab-logo">{!! $ikon !!}</div>
            </div>
        </div>

        <div class="ab-body">
            <div>
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
                @endif

                @foreach ([['Jadwal Mengajar Hari Ini', $hariIni], ['Jadwal Hari Lain', $hariLain]] as [$judul, $daftar])
                    @continue($loop->last && $daftar->isEmpty())

                    <h2 class="ab-h">{{ $judul }} <span class="ab-pill">{{ $daftar->count() }} Jadwal</span></h2>

                    @forelse ($daftar as $schedule)
                        <div class="ab-item">
                            <div class="flex items-center justify-between mb-3">
                                <div class="ab-icon">{!! $ikon !!}</div>
                                <span class="ab-pill">{{ $schedule->day }}</span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900">{{ $schedule->subject->name ?? '-' }}</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Kelas: {{ $schedule->schoolClass->class_name ?? '-' }}
                                @if ($schedule->schoolClass?->grade)
                                    | Tingkat {{ $schedule->schoolClass->grade }}
                                @endif
                            </p>

                            <div class="ab-info">
                                <p>Waktu: <strong>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</strong></p>
                                <p>Ruangan: <strong>{{ $schedule->room ?? '-' }}</strong></p>
                                @if ($schedule->schoolClass?->students)
                                    <p>Jumlah: <strong>{{ $schedule->schoolClass->students->count() }} siswa</strong></p>
                                @endif
                            </div>

                            <div class="ab-actions">
                                @if (Route::has($ruteMulai))
                                    <a href="{{ route($ruteMulai, $schedule->id) }}" class="ab-btn ab-primary">Mulai Absensi</a>
                                @else
                                    <span class="ab-btn ab-disabled" title="Route belum tersedia">Mulai Absensi</span>
                                @endif
                                <a href="{{ route('guru.absensi.keterangan', $schedule->id) }}" class="ab-btn ab-secondary">Riwayat Absensi</a>
                            </div>
                        </div>
                    @empty
                        <div class="ab-empty">Tidak ada jadwal mengajar hari ini.</div>
                    @endforelse
                @endforeach
            </div>

            <aside class="ab-side">
                <h3 class="font-bold text-slate-900">Ringkasan Kehadiran</h3>
                <p class="text-sm text-slate-500">
                    @if ($tanggalAbsen)
                        Absensi tanggal {{ \Carbon\Carbon::parse($tanggalAbsen)->locale('id')->translatedFormat('d F Y') }}
                    @else
                        Belum ada absensi yang disimpan
                    @endif
                </p>
                <div class="ab-stats">
                    <div>Hadir<strong>{{ $rekap->get('Hadir', 0) }}</strong></div>
                    <div>Izin / Sakit<strong>{{ $rekap->get('Izin', 0) + $rekap->get('Sakit', 0) }}</strong></div>
                    <div>Alpa<strong>{{ $rekap->get('Alpa', 0) }}</strong></div>
                </div>
                <p class="ab-note">Lakukan absensi dengan memilih tombol “Mulai Absensi” pada jadwal kelas yang bersangkutan.</p>
            </aside>
        </div>

    </div>
</div>
@endsection