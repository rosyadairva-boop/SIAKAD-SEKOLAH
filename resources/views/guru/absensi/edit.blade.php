@extends('layouts.app')

@section('content')
<style>
    .ea-wrap { max-width:960px; margin:32px auto; padding:0 20px 40px; }
    .ea-card { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(15,23,42,.12); }

    /* HEADER */
    .ea-head { display:flex; justify-content:space-between; align-items:center; gap:16px; color:#fff; padding:22px 24px 24px;
        background:linear-gradient(135deg,#14295f 0%,#1e3a9f 100%); }
    .ea-eyebrow { font-size:11px; font-weight:600; letter-spacing:.05em; text-transform:uppercase; color:#bfdbfe; }
    .ea-head h1 { font-size:24px; font-weight:700; margin:6px 0 4px; }
    .ea-head p { font-size:14px; color:#dbeafe; margin:0; }
    .ea-date { display:inline-flex; align-items:center; gap:6px; margin-top:12px; padding:5px 12px; font-size:11px; font-weight:500;
        background:rgba(255,255,255,.15); border-radius:999px; }
    .ea-icon { flex-shrink:0; width:52px; height:52px; display:flex; align-items:center; justify-content:center;
        background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.15); }

    /* BODY */
    .ea-body { padding:32px 40px 36px; }
    .ea-h { font-size:18px; font-weight:700; color:#1e293b; margin:0 0 16px; }
    .ea-info { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:14px; }
    .ea-info div { background:#f8fafc; border-radius:12px; padding:12px 16px; font-size:12px; text-transform:uppercase; color:#64748b; }
    .ea-info strong { display:block; margin-top:2px; font-size:17px; font-weight:600; text-transform:none; color:#1e293b; }
    .ea-divider { border:0; border-top:1px solid #e2e8f0; margin:28px 0; }

    .ea-field { margin-bottom:22px; }
    .ea-label { display:block; font-size:14px; font-weight:600; color:#1e293b; margin-bottom:8px; }
    .ea-input, .ea-textarea { width:100%; box-sizing:border-box; padding:13px 16px; border:1px solid #cbd5e1; border-radius:10px;
        font-size:15px; color:#334155; background:#fff; transition:border-color .2s, box-shadow .2s; }
    .ea-input { appearance:none; -webkit-appearance:none; padding-right:42px;
        background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%23334155' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='m6 9 6 6 6-6'/></svg>");
        background-repeat:no-repeat; background-position:right 16px center; }
    .ea-textarea { resize:vertical; min-height:120px; font-family:inherit; }
    .ea-input:focus, .ea-textarea:focus { outline:none; border-color:#1e3a8a; box-shadow:0 0 0 3px rgba(30,58,138,.15); }
    .ea-hint { font-size:13px; color:#64748b; margin:8px 0 0; }

    .ea-actions { display:flex; justify-content:flex-end; gap:12px; flex-wrap:wrap; margin-top:8px; }
    .ea-btn { display:inline-block; padding:12px 22px; border-radius:10px; border:0; font-size:14px; font-weight:600; cursor:pointer;
        text-decoration:none; transition:transform .2s, background-color .2s, box-shadow .2s; }
    .ea-btn:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(15,23,42,.18); }
    .ea-cancel { background:#e2e8f0; color:#334155; }
    .ea-cancel:hover { background:#cbd5e1; }
    .ea-save { background:#1e3a8a; color:#fff; }
    .ea-save:hover { background:#14295f; }

    .ea-error { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:13px 16px; border-radius:10px; margin-bottom:20px; font-size:14px; }
    .ea-error ul { margin:0 0 0 18px; padding:0; }

    @media (max-width:640px) { .ea-body { padding:24px 20px 28px; } .ea-icon { display:none; } }
</style>

<div class="ea-wrap">
    <div class="ea-card">

        {{-- HEADER --}}
        <div class="ea-head">
            <div>
                <div class="ea-eyebrow">Kehadiran Siswa &bull; Edit Absensi</div>
                <h1>Edit Absensi Siswa</h1>
                <p>Perbarui status kehadiran dan keterangan siswa.</p>

                <span class="ea-date">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                </span>
            </div>

            <div class="ea-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                     stroke="#14295f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                    <rect x="8" y="2" width="8" height="4" rx="1"/>
                    <path d="m9 14 2 2 4-4"/>
                </svg>
            </div>
        </div>

        <div class="ea-body">

            {{-- INFORMASI SISWA --}}
            <h2 class="ea-h">Informasi Siswa</h2>

            <div class="ea-info">
                <div>NIS<strong>{{ $attendance->student->nis }}</strong></div>
                <div>Nama Siswa<strong>{{ $attendance->student->name }}</strong></div>
                <div>Kelas<strong>{{ $schedule->schoolClass->class_name }}</strong></div>
                <div>Tanggal Absensi<strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</strong></div>
            </div>

            <hr class="ea-divider">

            {{-- FORM EDIT --}}
            <h2 class="ea-h">Form Perubahan Absensi</h2>

            @if ($errors->any())
                <div class="ea-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('guru.absensi.update', [$schedule->id, $date, $attendance->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="ea-field">
                    <label for="status" class="ea-label">Status Kehadiran</label>

                    <select id="status" name="status" required class="ea-input">
                        @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $attendance->status) === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ea-field">
                    <label for="note" class="ea-label">Keterangan</label>

                    <textarea id="note" name="note" rows="4" maxlength="1000" class="ea-textarea"
                              placeholder="Masukkan keterangan jika diperlukan...">{{ old('note', $attendance->note) }}</textarea>

                    <p class="ea-hint">Keterangan bersifat opsional.</p>
                </div>

                <div class="ea-actions">
                    <a href="{{ route('guru.absensi.detail', [$schedule->id, $date]) }}" class="ea-btn ea-cancel">Batal</a>
                    <button type="submit" class="ea-btn ea-save">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection