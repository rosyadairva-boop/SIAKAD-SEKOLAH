
@extends('layouts.app')

@section('content')
<style>
    .kh-wrap {
        max-width:1200px;
        margin:0 auto;
        padding:24px 20px;
    }

    .kh-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:16px;
        padding:25px 28px;
        margin-bottom:22px;
        border-radius:14px;
        color:white;
        background:linear-gradient(100deg,#172657,#1d3da8);
    }

    .kh-header small {
        font-size:12px;
        font-weight:700;
        letter-spacing:.05em;
        color:#bfdbfe;
    }

    .kh-header h1 {
        font-size:28px;
        font-weight:700;
        margin:5px 0;
    }

    .kh-header p {
        font-size:14px;
        color:#cbd5f5;
    }

    .kh-logo {
        width:60px;
        height:60px;
        flex-shrink:0;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:12px;
        background:rgba(255,255,255,.14);
    }

    .kh-card {
        background:white;
        border:1px solid #e2e8f0;
        border-radius:14px;
        padding:22px;
        margin-bottom:20px;
    }

    .kh-title {
        font-size:17px;
        font-weight:700;
        color:#263b60;
    }

    .kh-info {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:12px;
        margin-top:17px;
    }

    .kh-info-item {
        background:#f8fafc;
        border:1px solid #f1f5f9;
        padding:14px;
        border-radius:9px;
    }

    .kh-info-item span {
        display:block;
        color:#94a3b8;
        font-size:11px;
        font-weight:700;
        margin-bottom:6px;
    }

    .kh-info-item strong {
        color:#263b60;
        font-size:14px;
        font-weight:700;
    }

    .kh-top {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:18px;
    }

    /* Tombol Tambah Absensi */
    .kh-add {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        width:148px;
        height:48px;
        box-sizing:border-box;
        background:#1f3f99;
        color:white;
        border-radius:8px;
        text-decoration:none;
        font-size:13px;
        font-weight:600;
        transition:.2s;
        white-space:nowrap;
    }

    .kh-add:hover {
        background:#172f75;
        color:white;
    }

    .kh-table {
        overflow-x:auto;
        border:1px solid #e2e8f0;
        border-radius:10px;
    }

    .kh-table table {
        width:100%;
        min-width:750px;
        border-collapse:collapse;
        font-size:13px;
    }

    .kh-table th {
        background:#f1f5f9;
        color:#334155;
        padding:15px 14px;
        text-align:center;
        white-space:nowrap;
    }

    .kh-table td {
        padding:15px 14px;
        text-align:center;
        color:#475569;
        border-top:1px solid #e2e8f0;
    }

    .kh-table tbody tr:hover {
        background:#f8fafc;
    }

    .kh-table td:nth-child(2) {
        text-align:left;
        font-weight:600;
        color:#263b60;
    }

    .kh-hadir {
        color:#16a34a !important;
        font-weight:700;
    }

    .kh-alpa {
        color:#dc2626 !important;
        font-weight:700;
    }

    /* Tombol Lihat Detail */
    .kh-detail {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 20px;
        border-radius:9px;
        background:#294f7b;
        color:white;
        text-decoration:none;
        font-size:13px;
        font-weight:700;
        transition:.2s;
        white-space:nowrap;
    }

    .kh-detail:hover {
        background:#1e3d63;
        color:white;
    }

    .kh-detail svg {
        width:17px;
        height:17px;
        flex-shrink:0;
    }

    /* Tombol Kembali */
    .kh-back {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        width:148px;
        height:48px;
        box-sizing:border-box;
        border-radius:8px;
        background:#9ca3af;
        border:1px solid #9ca3af;
        color:white;
        text-decoration:none;
        font-size:13px;
        font-weight:600;
        transition:.2s;
        white-space:nowrap;
    }

    .kh-back:hover {
        background:#6b7280;
        border-color:#6b7280;
        color:white;
    }

    .kh-bottom {
        display:flex;
        justify-content:flex-end;
        margin-top:20px;
    }

    .kh-empty {
        text-align:center;
        padding:45px 20px;
        color:#64748b;
    }

    .kh-empty strong {
        font-size:16px;
        color:#475569;
    }

    .kh-success {
        background:#dcfce7;
        color:#166534;
        padding:13px 16px;
        border-radius:8px;
        margin-bottom:18px;
        font-size:13px;
    }

    @media(max-width:900px) {
        .kh-info {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:640px) {
        .kh-wrap {
            padding:18px 12px;
        }

        .kh-header {
            padding:20px;
        }

        .kh-header h1 {
            font-size:23px;
        }

        .kh-logo {
            display:none;
        }

        .kh-card {
            padding:16px;
        }

        .kh-info {
            grid-template-columns:1fr 1fr;
        }
    }
</style>

<div class="kh-wrap">

    {{-- HEADER --}}
    <div class="kh-header">
        <div>
            <small>KEHADIRAN SISWA &bull; RIWAYAT ABSENSI</small>
            <h1>Riwayat Absensi</h1>
            <p>Daftar catatan kehadiran berdasarkan jadwal mengajar.</p>
        </div>

        {{-- LOGO ABSENSI --}}
        <div class="kh-logo">
            <svg width="32" height="32"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="5" y="5" width="14" height="17" rx="2"/>
                <path d="M9 5V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1"/>
                <path d="m8 14 2.5 2.5L16 11"/>

            </svg>
        </div>
    </div>

    @if (session('success'))
        <div class="kh-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- INFORMASI JADWAL --}}
    <div class="kh-card">

        <h2 class="kh-title">Informasi Jadwal</h2>

        <div class="kh-info">

            <div class="kh-info-item">
                <span>KELAS</span>
                <strong>{{ $schedule->schoolClass->class_name }}</strong>
            </div>

            <div class="kh-info-item">
                <span>MATA PELAJARAN</span>
                <strong>{{ $schedule->subject->name }}</strong>
            </div>

            <div class="kh-info-item">
                <span>HARI</span>
                <strong>{{ $schedule->day }}</strong>
            </div>

            <div class="kh-info-item">
                <span>WAKTU</span>
                <strong>
                    {{ substr($schedule->start_time, 0, 5) }} -
                    {{ substr($schedule->end_time, 0, 5) }}
                </strong>
            </div>

        </div>
    </div>

    {{-- DAFTAR RIWAYAT --}}
    <div class="kh-card">

        <div class="kh-top">
            <div>
                <h2 class="kh-title">Daftar Riwayat</h2>

                <p class="text-sm text-slate-500 mt-1">
                    {{ $attendances->count() }} tanggal tercatat
                </p>
            </div>

            <a href="{{ route('guru.absensi.create', $schedule->id) }}"
               class="kh-add">
                <span style="font-size:17px;">+</span>
                Tambah Absensi
            </a>
        </div>

        @if ($attendances->isEmpty())

            <div class="kh-empty">
                <strong>Belum ada riwayat absensi</strong>

                <p class="text-sm mt-2">
                    Silakan tambahkan absensi untuk jadwal ini.
                </p>
            </div>

        @else

            <div class="kh-table">
                <table>

                    <thead>
                        <tr>
                            <th style="width:60px;">No.</th>
                            <th style="text-align:left;">Tanggal Absensi</th>
                            <th>Total Siswa</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($attendances as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->date)->translatedFormat('l, d F Y') }}
                                </td>

                                <td>{{ $item->total_siswa }}</td>

                                <td class="kh-hadir">
                                    {{ $item->total_hadir }}
                                </td>

                                <td>{{ $item->total_izin }}</td>

                                <td>{{ $item->total_sakit }}</td>

                                <td class="kh-alpa">
                                    {{ $item->total_alpa }}
                                </td>

                                <td>
                                    <a href="{{ route('guru.absensi.detail', [$schedule->id, $item->date]) }}"
                                       class="kh-detail">

                                        <svg fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>

                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

        {{-- TOMBOL KEMBALI DI DALAM KOTAK --}}
        <div class="kh-bottom">
            <a href="{{ route('guru.absensi.index') }}"
               class="kh-back">
                ← Kembali
            </a>
        </div>

    </div>

</div>

@endsection
