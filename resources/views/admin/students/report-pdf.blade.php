<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Siswa</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.5;
        }

        .school-header {
            text-align: center;
            border-bottom: 3px double #222;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .school-name {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        .school-address {
            font-size: 10px;
            margin: 3px 0;
        }

        .report-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin: 20px 0;
            text-decoration: underline;
        }

        .student-info {
            width: 100%;
            margin-bottom: 18px;
        }

        .student-info td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .label {
            width: 125px;
        }

        .grade-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .grade-table th,
        .grade-table td {
            border: 1px solid #333;
            padding: 8px;
        }

        .grade-table th {
            background: #e8edf5;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .score {
            text-align: center;
            font-weight: bold;
        }

        .total-section {
            margin-top: 15px;
            text-align: right;
            font-weight: bold;
        }

        .signature-table {
            width: 100%;
            margin-top: 55px;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-space {
            height: 65px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .signature-nip {
            margin-top: 2px;
        }

        .footer {
            margin-top: 25px;
            font-size: 9px;
            color: #555;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- KOP SEKOLAH --}}
    <div class="school-header">
        <p class="school-name">SMAN 1 SUKAMARA</p>
        <p class="school-address">
            Kabupaten Sukamara, Kalimantan Tengah
        </p>
    </div>

    {{-- JUDUL RAPOR --}}
    <div class="report-title">
        LAPORAN HASIL BELAJAR SISWA
    </div>

    {{-- IDENTITAS SISWA --}}
    <table class="student-info">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $student->name }}</td>
            <td class="label">Semester</td>
            <td>: {{ $semester }}</td>
        </tr>

        <tr>
            <td class="label">NIS</td>
            <td>: {{ $student->nis }}</td>
            <td class="label">Tahun Ajaran</td>
            <td>: {{ $academicYear }}</td>
        </tr>

        <tr>
            <td class="label">Kelas</td>
            <td>
                :
                {{ $schoolClass?->grade ?? '-' }}
                {{ $schoolClass?->class_name ?? '' }}
            </td>
            <td class="label">Status Siswa</td>
            <td>: {{ ucfirst($student->status) }}</td>
        </tr>
    </table>

    {{-- TABEL NILAI --}}
    <table class="grade-table">
        <thead>
            <tr>
                <th style="width: 35px;">No.</th>
                <th>Mata Pelajaran</th>
                <th>Guru Pengampu</th>
                <th style="width: 100px;">Nilai Akhir</th>
            </tr>
        </thead>

        <tbody>
            @foreach($grades as $grade)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $grade->finalization?->subject?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $grade->finalization?->teacher?->name ?? '-' }}
                    </td>

                    <td class="score">
                        {{ number_format((float) $grade->final_score, 2, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- RATA-RATA NILAI --}}
    @php
        $average = $grades->avg(
            fn ($grade) => (float) $grade->final_score
        );
    @endphp

    <div class="total-section">
        Rata-rata Nilai:
        {{ number_format($average, 2, ',', '.') }}
    </div>

    {{-- TANDA TANGAN --}}
    <table class="signature-table">
        <tr>
            {{-- KEPALA SEKOLAH --}}
            <td>
                Mengetahui,<br>
                Kepala Sekolah

                <div class="signature-space"></div>

                <span class="signature-name">
                    {{ $signature?->principal_name ?? 'Belum diarsipkan' }}
                </span>
                <br>

                <div class="signature-nip">
                    NIP. {{ $signature?->principal_nip ?? '-' }}
                </div>
            </td>

            {{-- WALI KELAS --}}
            <td>
                Sukamara, {{ now()->format('d-m-Y') }}<br>
                Wali Kelas

                <div class="signature-space"></div>

                <span class="signature-name">
                    {{ $signature?->homeroom_teacher_name ?? 'Belum diarsipkan' }}
                </span>
                <br>

                <div class="signature-nip">
                    NIP. {{ $signature?->homeroom_teacher_nip ?? '-' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan melalui Sistem Informasi Akademik (SIAKAD).
        <br>
        Nilai yang tercantum merupakan arsip nilai yang telah difinalisasi.
    </div>

</body>
</html>