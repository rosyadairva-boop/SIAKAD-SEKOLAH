@php
    $gradeComponent = $component;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Penilaian Siswa
        </h2>
    </x-slot>

    <style>
        .gd { max-width:1200px; margin:0 auto; padding:24px 20px; }

        /* HEADER */
        .gd-head { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:24px 28px; margin-bottom:20px; border-radius:14px; color:#fff; background:linear-gradient(100deg,#172657,#1d3da8); }
        .gd-head small { font-weight:700; letter-spacing:.04em; color:#bfdbfe; }
        .gd-head h1 { font-size:28px; font-weight:700; margin:4px 0; }
        .gd-head p { font-size:14px; color:#cbd5f5; margin:0; }
        .gd-logo { flex-shrink:0; width:64px; height:64px; display:flex; align-items:center; justify-content:center; border-radius:12px; background:rgba(255,255,255,.14); }

        /* KARTU */
        .gd-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:22px; margin-bottom:20px; }
        .gd-h { font-size:17px; font-weight:700; color:#0f172a; margin:0; }
        .gd-info { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; margin-top:14px; }
        .gd-tile { background:#f8fafc; border-radius:8px; padding:10px 12px; font-size:12px; text-transform:uppercase; color:#64748b; }
        .gd-tile strong { display:block; margin-top:3px; font-size:15px; text-transform:none; color:#0f172a; }
        .gd-weight-row { display:flex; align-items:center; gap:8px; margin-top:6px; text-transform:none; }
        .gd-weight-wrap { display:inline-flex; align-items:center; gap:2px; flex:0 0 auto; padding:0 12px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;
            transition:border-color .2s, box-shadow .2s; }
        .gd-weight-wrap:focus-within { border-color:#1f3f99; box-shadow:0 0 0 3px rgba(31,63,153,.15); }
        .gd .gd-weight-wrap input[type=number] { width:7ch; flex:none; padding:9px 0; border:0; border-radius:0; background:transparent; font-weight:600; color:#0f172a; }
        .gd .gd-weight-wrap input[type=number]:focus { outline:none; box-shadow:none; }
        .gd-weight-wrap span { color:#64748b; font-size:13px; font-weight:600; }
        .gd-locked { margin:4px 0 0; font-size:12px; text-transform:none; color:#64748b; }

        /* ALERT */
        .gd-alert { margin-bottom:20px; padding:14px 18px; border-radius:9px; font-size:13px; }
        .gd-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; }
        .gd-error { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }
        .gd-error ul { margin:6px 0 0 18px; padding:0; list-style:disc; }
        .gd-warn { background:#fefce8; border:1px solid #fde68a; color:#854d0e; }
        .gd-note { background:#eff6ff; border:1px solid #bfdbfe; color:#1e3a8a; }

        /* FORM CONTROL */
        .gd input[type=number], .gd select { border:1px solid #cbd5e1; border-radius:8px; font-size:13px; padding:9px 12px; background:#fff; transition:border-color .2s, box-shadow .2s; }
        .gd input:focus, .gd select:focus { outline:none; border-color:#1f3f99; box-shadow:0 0 0 3px rgba(31,63,153,.15); }
        .gd input:disabled, .gd select:disabled { background:#f1f5f9; color:#64748b; cursor:not-allowed; }

        /* TOMBOL */
        .gd-btn { display:inline-block; padding:9px 18px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer; text-decoration:none;
            transition:transform .2s ease, box-shadow .2s ease, background-color .2s ease; }
        .gd-btn:hover { transform:translateY(-2px); box-shadow:0 4px 10px rgba(15,23,42,.15); }
        .gd-primary { background:#1f3f99; border-color:#1f3f99; color:#fff; }
        .gd-primary:hover { background:#172f75; border-color:#172f75; }
        .gd-cancel { background:#9ca3af; border-color:#9ca3af; color:#fff; }
        .gd-cancel:hover { background:#6b7280; border-color:#6b7280; }
        .gd-sm { padding:8px 14px; }

        /* TABEL */
        .gd-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:14px; margin-bottom:18px; }
        .gd-pill { display:inline-block; margin-left:8px; padding:3px 10px; border-radius:99px; font-size:12px; background:#dbeafe; color:#1d4ed8; }
        .gd-table { overflow-x:auto; border:1px solid #e2e8f0; border-radius:10px; }
        .gd-table table { width:100%; min-width:820px; border-collapse:collapse; font-size:14px; text-align:left; }
        .gd-table th { background:#172657; padding:14px 16px; color:#fff; font-weight:700; }
        .gd-table td { padding:12px 16px; border-top:1px solid #e2e8f0; color:#475569; }
        .gd-table tbody tr { transition:background-color .2s ease; }
        .gd-table tbody tr:hover { background:#f8fafc; }
        .gd-name { font-weight:600; color:#14295f !important; }
        .gd-score { width:110px; }
        .gd-select { width:100%; min-width:190px; }
        .gd-empty { padding:32px 16px !important; text-align:center; color:#64748b !important; }

        /* KETERANGAN */
        .grade-description { display:inline-block; padding:4px 12px; border-radius:99px; font-size:12px; font-weight:600; }
        .gd-red { background:#fee2e2; color:#b91c1c; }
        .gd-green { background:#dcfce7; color:#166534; }
        .gd-yellow { background:#fef08a; color:#854d0e; }

        /* BAR TOMBOL BAWAH */
        .gd-bottom { position:sticky; bottom:0; display:flex; justify-content:flex-end; gap:10px; margin-top:16px; padding:14px 0; background:#fff; border-top:1px solid #e2e8f0; }

        @media (max-width:640px) { .gd-logo { display:none; } }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="gd">

                {{-- HEADER --}}
                <div class="gd-head">
                    <div>
                        <small>PENILAIAN SISWA &bull; DETAIL PENILAIAN</small>
                        <h1>Detail Penilaian Siswa</h1>
                        <p>
                            {{ $gradeComponent->name }}
                            &middot; {{ $gradeComponent->subject->name }}
                            &middot; {{ $gradeComponent->schoolClass->class_name }}
                        </p>
                    </div>
                    <div class="gd-logo">
                        <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>

                {{-- INFORMASI PENILAIAN --}}
                <div class="gd-card">
                    <h2 class="gd-h">Informasi Penilaian</h2>

                    <div class="gd-info">
                        <div class="gd-tile">
                            Jenis Penilaian
                            <strong>{{ strtoupper($gradeComponent->type) }}</strong>
                        </div>

                        <div class="gd-tile">
                            Bobot Penilaian

                            @if (!$finalized)
                                <form action="{{ route('guru.grades.weight.update', $gradeComponent->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="gd-weight-row">
                                        <div class="gd-weight-wrap">
                                            <input
                                                type="number"
                                                name="weight"
                                                value="{{ old('weight', $gradeComponent->weight) }}"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                required
                                            >
                                            <span>%</span>
                                        </div>

                                        <button type="submit" class="gd-btn gd-primary gd-sm">Simpan</button>
                                    </div>
                                </form>
                            @else
                                <strong>{{ number_format($gradeComponent->weight, 2, ',', '.') }}%</strong>
                                <p class="gd-locked">Bobot terkunci setelah finalisasi.</p>
                            @endif
                        </div>

                        <div class="gd-tile">
                            Semester
                            <strong>{{ $gradeComponent->semester }}</strong>
                        </div>

                        <div class="gd-tile">
                            Tahun Ajaran
                            <strong>{{ $gradeComponent->academic_year }}</strong>
                        </div>
                    </div>
                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="gd-alert gd-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="gd-alert gd-error">
                        <strong>Terdapat kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Status Finalisasi --}}
                @if ($finalized)
                    <div class="gd-alert gd-warn">
                        Nilai kelompok ini sudah difinalisasi.
                        Pengubahan nilai dan status tidak tersedia.
                    </div>
                @else
                    <div class="gd-alert gd-note">
                        Masukkan nilai dan status pengerjaan setiap siswa.
                        Keterangan penilaian akan diperbarui secara otomatis.
                    </div>
                @endif

                {{-- FORM NILAI --}}
                <form action="{{ route('guru.grades.details.update', $gradeComponent->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="gd-card">
                        <div class="gd-top">
                            <div>
                                <h2 class="gd-h">Daftar Penilaian Siswa <span class="gd-pill">Jumlah siswa: {{ $students->count() }}</span></h2>
                            </div>
                        </div>

                        <div class="gd-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Nilai</th>
                                        <th>Status Pengerjaan</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($students as $student)

                                        @php
                                            $detail = $detailsByStudent->get($student->id);

                                            // Status pending ditampilkan sebagai Selesai,
                                            // karena siswa sudah mengerjakan tetapi belum dinilai.
                                            $status = old(
                                                "grades.{$student->id}.status",
                                                ($detail && $detail->status === 'not_submitted')
                                                    ? 'not_submitted'
                                                    : 'completed'
                                            );

                                            $score = old(
                                                "grades.{$student->id}.score",
                                                $detail?->score ?? ''
                                            );

                                            // Tentukan keterangan berdasarkan status dan nilai.
                                            if ($status === 'not_submitted') {
                                                $description = 'Belum Mengerjakan';
                                                $descriptionClass = 'gd-red';
                                            } elseif ($score !== '' && $score !== null) {
                                                $description = 'Sudah Dinilai';
                                                $descriptionClass = 'gd-green';
                                            } else {
                                                $description = 'Belum Dinilai';
                                                $descriptionClass = 'gd-yellow';
                                            }
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $student->nis }}</td>

                                            <td class="gd-name">{{ $student->name }}</td>

                                            {{-- Nilai --}}
                                            <td>
                                                <input
                                                    type="number"
                                                    name="grades[{{ $student->id }}][score]"
                                                    min="0"
                                                    max="100"
                                                    step="0.01"
                                                    value="{{ $score }}"
                                                    class="grade-score gd-score"
                                                    placeholder="0-100"
                                                    {{ $finalized ? 'disabled' : '' }}
                                                >
                                            </td>

                                            {{-- Status Pengerjaan --}}
                                            <td>
                                                <select
                                                    name="grades[{{ $student->id }}][status]"
                                                    class="grade-status gd-select"
                                                    {{ $finalized ? 'disabled' : '' }}
                                                >
                                                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>
                                                        Selesai
                                                    </option>

                                                    <option value="not_submitted" {{ $status === 'not_submitted' ? 'selected' : '' }}>
                                                        Belum Mengerjakan
                                                    </option>
                                                </select>
                                            </td>

                                            {{-- Keterangan --}}
                                            <td>
                                                <span class="grade-description {{ $descriptionClass }}">
                                                    {{ $description }}
                                                </span>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="6" class="gd-empty">
                                                Belum ada siswa dalam kelas ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Bar tombol bawah (menempel saat scroll) --}}
                        <div class="gd-bottom">
                            @if (!$finalized && $students->isNotEmpty())
                                <button type="submit" class="gd-btn gd-primary">Simpan Perubahan</button>
                            @endif

                            <a href="{{ route('guru.grades.recap', $gradeComponent->id) }}" class="gd-btn gd-cancel">&larr; Kembali ke Rekap Nilai</a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Pembaruan Keterangan Otomatis --}}
    @if (!$finalized)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const rows = document.querySelectorAll('tbody tr');

                rows.forEach(function (row) {
                    const statusSelect = row.querySelector('.grade-status');
                    const scoreInput = row.querySelector('.grade-score');
                    const description = row.querySelector('.grade-description');

                    if (!statusSelect || !scoreInput || !description) {
                        return;
                    }

                    function updateDescription() {
                        const status = statusSelect.value;
                        const score = scoreInput.value.trim();

                        if (status === 'not_submitted') {
                            description.textContent = 'Belum Mengerjakan';
                            description.style.backgroundColor = '#fee2e2';
                            description.style.color = '#b91c1c';

                        } else if (score !== '') {
                            description.textContent = 'Sudah Dinilai';
                            description.style.backgroundColor = '#dcfce7';
                            description.style.color = '#166534';

                        } else {
                            description.textContent = 'Belum Dinilai';
                            description.style.backgroundColor = '#fef08a';
                            description.style.color = '#854d0e';
                        }
                    }

                    statusSelect.addEventListener('change', updateDescription);
                    scoreInput.addEventListener('input', updateDescription);

                    // Perbarui keterangan saat halaman pertama kali dibuka.
                    updateDescription();
                });
            });
        </script>
    @endif

</x-app-layout>