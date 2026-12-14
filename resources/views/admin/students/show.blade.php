
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil dan Riwayat Akademik Siswa
        </h2>
    </x-slot>

    <style>
         .detail-container {
            max-width: 1150px;
            margin: 30px auto;
            padding: 0 20px;
            color: #334155;
        }

        .section-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .045);
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            color: #1f3057;
            margin-bottom: 8px;
        }

        .section-description {
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 22px;
        }

        /* IDENTITAS SISWA */
        .section-card:first-child {
            border-top: 5px solid #1f3057;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .detail-item {
            padding: 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: background .2s ease;
        }

        .detail-item:hover {
            background: #f1f5f9;
        }

        .detail-label {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.6;
            color: #1f3057;
            overflow-wrap: anywhere;
        }

        /* BADGE STATUS */
        .status-badge,
        .history-status {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-aktif,
        .history-berlangsung,
        .status-final {
            background: #dcfce7;
            color: #166534;
        }

        .status-berhenti,
        .history-berhenti {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-alumni,
        .history-selesai {
            background: #dbeafe;
            color: #1e40af;
        }

        /* FORM REAKTIVASI */
        .history-date-field label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .history-date-field input,
        .history-date-field select {
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #334155;
            font-size: 14px;
        }

        .history-date-field input:focus,
        .history-date-field select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
        }

        .history-save-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            margin-top: 14px;
            padding: 10px 20px;
            background: #1f3057;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease;
        }

        .history-save-btn:hover {
            background: #294779;
        }

        /* RIWAYAT KELAS */
        .history-list {
            display: grid;
            gap: 16px;
        }

        .history-item {
            padding: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
        }

        .history-heading {
            font-size: 15px;
            font-weight: 800;
            color: #1f3057;
            margin-bottom: 8px;
        }

        .history-subtext {
            font-size: 13px;
            line-height: 1.7;
            color: #64748b;
        }

        .history-date-form {
            margin-top: 18px;
            padding: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .history-date-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .history-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        /* ARSIP NILAI */
        .semester-card {
            border: 1px solid #dbe3ef;
            border-radius: 14px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .semester-header {
            padding: 20px 22px;
            background: #f1f5f9;
            border-bottom: 1px solid #dbe3ef;
        }

        .semester-title {
            font-size: 16px;
            font-weight: 800;
            color: #1f3057;
            margin-bottom: 6px;
        }

        .semester-content {
            padding: 20px;
        }

        .grade-table-wrapper {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .grade-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: white;
        }

        .grade-table th,
        .grade-table td {
            padding: 15px 16px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .grade-table th {
            background: #1f3057;
            color: white;
            font-weight: 700;
            white-space: nowrap;
        }

        .grade-table tbody tr:hover {
            background: #f8fafc;
        }

        .grade-table tbody tr:last-child td {
            border-bottom: none;
        }

        .grade-table td.score {
            font-size: 15px;
            font-weight: 800;
            color: #1f3057;
            text-align: center;
        }

        /* KONDISI KOSONG */
        .empty-state {
            padding: 35px 20px;
            text-align: center;
            color: #64748b;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
        }

        /* TOMBOL AKSI */
        .detail-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-edit {
            background: #d99a00;
            color: white;
        }

        .btn-edit:hover {
            background: #b77900;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        .detail-actions form {
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .detail-container {
                margin: 18px auto;
                padding: 0 14px;
            }

            .section-card {
                padding: 19px;
                border-radius: 14px;
            }

            .detail-grid,
            .history-date-grid {
                grid-template-columns: 1fr;
            }

            .detail-full {
                grid-column: span 1;
            }

            .detail-actions {
                flex-direction: column;
            }

            .detail-btn,
            .detail-actions form,
            .detail-actions form button {
                width: 100%;
            }

            .history-item {
                padding: 17px;
            }

            .history-date-form {
                padding: 15px;
            }

            .semester-header,
            .semester-content {
                padding: 16px;
            }
        }
    </style>

    <div class="py-6">
        <div class="detail-container">

            {{-- IDENTITAS SISWA --}}
            <div class="section-card">
                <h2 class="section-title">Informasi Siswa</h2>
                <p class="section-description">
                    Informasi identitas dan status akademik siswa.
                </p>

                <div class="detail-grid">

                    <div class="detail-item">
                        <p class="detail-label">Nomor Induk Siswa (NIS)</p>
                        <p class="detail-value">{{ $student->nis }}</p>
                    </div>

                    <div class="detail-item">
                        <p class="detail-label">Nama Lengkap</p>
                        <p class="detail-value">{{ $student->name }}</p>
                    </div>

                    <div class="detail-item">
                        <p class="detail-label">Jenis Kelamin</p>
                        <p class="detail-value">
                            {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <p class="detail-label">Tanggal Lahir</p>
                        <p class="detail-value">
                            {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y') : '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <p class="detail-label">Kelas Saat Ini</p>
                        <p class="detail-value">
                            @if($student->schoolClass)
                                {{ $student->schoolClass->grade }}
                                - {{ $student->schoolClass->class_name }}
                                ({{ $student->schoolClass->academic_year }})
                            @else
                                Tidak memiliki kelas aktif
                            @endif
                        </p>
                    </div>

                    <div class="detail-item">
                        <p class="detail-label">Status Siswa</p>
                        <p class="detail-value">
                            @if($student->status === 'aktif')
                                <span class="status-badge status-aktif">Aktif</span>
                            @elseif($student->status === 'berhenti')
                                <span class="status-badge status-berhenti">Berhenti</span>
                            @elseif($student->status === 'alumni')
                                <span class="status-badge status-alumni">Alumni</span>
                            @else
                                Belum ditentukan
                            @endif
                        </p>
                    </div>

                    <div class="detail-item detail-full">
                        <p class="detail-label">Alamat</p>
                        <p class="detail-value">
                            {{ $student->address ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>


            {{-- AKTIFKAN KEMBALI SISWA --}}
            @if($student->status === 'berhenti')
                <div class="section-card">
                    <h2 class="section-title">Aktifkan Kembali Siswa</h2>

                    <p class="section-description">
                        Siswa ini berstatus berhenti. Admin dapat mendaftarkan
                        kembali siswa dengan memilih kelas dan tahun ajaran tujuan.
                        Riwayat kelas sebelumnya tetap tersimpan.
                    </p>

                    <form
                        action="{{ route('admin.students.reactivate', $student->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin mengaktifkan kembali siswa ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="history-date-field">
                            <label for="class_id">Kelas Tujuan</label>

                            <select
                                name="class_id"
                                id="class_id"
                                required
                                style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 7px;"
                            >
                                <option value="">-- Pilih Kelas Tujuan --</option>

                                @foreach($classes as $class)
                                    <option
                                        value="{{ $class->id }}"
                                        {{ old('class_id') == $class->id ? 'selected' : '' }}
                                    >
                                        {{ $class->grade }} - {{ $class->class_name }}
                                        ({{ $class->academic_year }})
                                    </option>
                                @endforeach
                            </select>

                            @error('class_id')
                                <p class="history-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="history-save-btn"
                            style="background: #15803d;"
                        >
                            Aktifkan Kembali
                        </button>
                    </form>
                </div>
            @endif


            {{-- RIWAYAT KELAS --}}
            <div class="section-card">
                <h2 class="section-title">Riwayat Kelas</h2>

                <p class="section-description">
                    Daftar perjalanan akademik siswa berdasarkan tahun ajaran.
                    Admin dapat memperbarui tanggal mulai dan tanggal selesai
                    tanpa mengubah status riwayat.
                </p>

                @if(session('success'))
                    <div style="padding: 12px 15px; margin-bottom: 15px; background: #dcfce7; color: #166534; border-radius: 7px; font-size: 14px;">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="history-list">
                    @forelse($student->classHistories as $history)
                        <div class="history-item">

                            <p class="history-heading">
                                {{ $history->grade_level }}
                                - {{ $history->schoolClass?->class_name ?? '-' }}
                            </p>

                            <p class="history-subtext">
                                Tahun Ajaran: {{ $history->academic_year }}
                            </p>

                            <p class="history-subtext">
                                Mulai:
                                {{ $history->started_at?->format('d-m-Y') ?? 'Belum tercatat' }}
                            </p>

                            <p class="history-subtext">
                                Selesai:
                                {{ $history->ended_at?->format('d-m-Y') ?? ($history->status === 'berlangsung' ? 'Masih berlangsung' : 'Belum tercatat') }}
                            </p>

                            {{-- STATUS RIWAYAT --}}
                            @if($history->status === 'berlangsung')
                                <span class="history-status history-berlangsung">
                                    Sedang Berlangsung
                                </span>
                            @elseif($history->status === 'selesai')
                                <span class="history-status history-selesai">
                                    Selesai
                                </span>
                            @elseif($history->status === 'berhenti')
                                <span class="history-status history-berhenti">
                                    Berhenti
                                </span>
                            @else
                                <span class="history-status">
                                    {{ ucfirst($history->status) }}
                                </span>
                            @endif

                            {{-- FORM PENGATURAN TANGGAL --}}
                            <form
                                method="POST"
                                action="{{ route('admin.students.histories.dates.update', [
                                    'student' => $student->id,
                                    'history' => $history->id
                                ]) }}"
                                class="history-date-form"
                            >
                                @csrf
                                @method('PUT')

                                <p class="history-heading" style="font-size: 14px;">
                                    Pengaturan Tanggal Riwayat
                                </p>

                                <div class="history-date-grid">

                                    {{-- TANGGAL MULAI --}}
                                    <div class="history-date-field">
                                        <label for="started_at_{{ $history->id }}">
                                            Tanggal Mulai
                                        </label>

                                        <input
                                            type="date"
                                            id="started_at_{{ $history->id }}"
                                            name="started_at"
                                            value="{{ $history->started_at?->format('Y-m-d') }}"
                                        >

                                        @error('started_at')
                                            <p class="history-error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- TANGGAL SELESAI --}}
                                    @if($history->status !== 'berlangsung')
                                        <div class="history-date-field">
                                            <label for="ended_at_{{ $history->id }}">
                                                Tanggal Selesai
                                            </label>

                                            <input
                                                type="date"
                                                id="ended_at_{{ $history->id }}"
                                                name="ended_at"
                                                value="{{ $history->ended_at?->format('Y-m-d') }}"
                                            >

                                            @error('ended_at')
                                                <p class="history-error">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @else
                                        <div class="history-date-field">
                                            <label>Tanggal Selesai</label>
                                            <p class="history-subtext">
                                                Tidak perlu diisi selama riwayat berlangsung.
                                            </p>
                                        </div>
                                    @endif

                                </div>

                                <button type="submit" class="history-save-btn">
                                    Simpan Tanggal
                                </button>
                            </form>

                        </div>
                    @empty
                        <div class="empty-state">
                            Belum ada riwayat kelas yang tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- RIWAYAT NILAI --}}
            <div class="section-card">
                <h2 class="section-title">Riwayat Nilai Akademik</h2>
                <p class="section-description">
                    Nilai akhir siswa berdasarkan arsip semester yang telah difinalisasi.
                </p>

                @php
                    $semesterGroups = $student->semesterGrades->groupBy(
                        fn ($grade) =>
                            ($grade->finalization?->academic_year ?? '-') . '|' .
                            ($grade->finalization?->semester ?? '-')
                    );
                @endphp

                @forelse($semesterGroups as $grades)
                    @php
                        $finalization = $grades->first()->finalization;
                    @endphp

                    <div class="semester-card">

                        <div class="semester-header">
                            <p class="semester-title">
                                Semester {{ $finalization?->semester ?? '-' }}
                                — Tahun Ajaran
                                {{ $finalization?->academic_year ?? '-' }}
                            </p>

                            <p class="history-subtext">
                                Kelas:
                                {{ $finalization?->schoolClass?->grade ?? '' }}
                                {{ $finalization?->schoolClass?->class_name ?? '-' }}
                            </p>

                            <form method="GET"
                                action="{{ route('admin.students.report.download', $student->id) }}"
                                style="margin-top: 12px;">

                                <input type="hidden"
                                    name="semester"
                                    value="{{ $finalization?->semester }}">

                                <input type="hidden"
                                    name="academic_year"
                                    value="{{ $finalization?->academic_year }}">

                                <button type="submit"
                                        style="
                                            background: #263b60;
                                            color: white;
                                            padding: 9px 16px;
                                            border: none;
                                            border-radius: 6px;
                                            font-size: 13px;
                                            font-weight: 600;
                                            cursor: pointer;
                                        ">
                                    Unduh Rapor PDF
                                </button>
                            </form>
                        </div>

                        <div class="semester-content">
                            <div class="grade-table-wrapper">
                                <table class="grade-table">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Guru</th>
                                            <th>Nilai Akhir</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($grades as $index => $grade)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                <td>
                                                    {{ $grade->finalization?->subject?->name ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $grade->finalization?->teacher?->name ?? '-' }}
                                                </td>

                                                <td class="score">
                                                    {{ number_format((float) $grade->final_score, 2, ',', '.') }}
                                                </td>

                                                <td>
                                                    <span class="status-badge status-final">
                                                        Sudah Difinalisasi
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if($finalization?->finalized_at)
                                <p class="history-subtext" style="margin-top: 12px;">
                                    Difinalisasi pada:
                                    {{ $finalization->finalized_at->format('d-m-Y H:i') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        Belum ada arsip nilai semester yang difinalisasi untuk siswa ini.
                    </div>
                @endforelse
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="section-card">
                <div class="detail-actions">

                    <a href="{{ route('admin.students.index') }}"
                       class="detail-btn btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('admin.students.edit', $student->id) }}"
                       class="detail-btn btn-edit">
                        Edit Data
                    </a>

                    <form method="POST"
                          action="{{ route('admin.students.destroy', $student->id) }}"
                          class="form-hapus-siswa">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="detail-btn btn-delete">
                            Hapus
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>

    {{-- SWEETALERT2 HAPUS SISWA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formHapus = document.querySelector('.form-hapus-siswa');

            if (!formHapus) return;

            formHapus.addEventListener('submit', function (e) {
                e.preventDefault();

                if (typeof Swal === 'undefined') {
                    alert('SweetAlert2 belum dimuat. Periksa library SweetAlert2 pada layout.');
                    return;
                }

                Swal.fire({
                    title: 'Hapus Data Siswa?',
                    text: 'Data siswa yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus Siswa',
                    cancelButtonText: 'Batal',

                    showLoaderOnConfirm: true,
                    allowOutsideClick: () => !Swal.isLoading(),
                    allowEscapeKey: () => !Swal.isLoading(),

                    preConfirm: async () => {
                        try {
                            const response = await fetch(formHapus.action, {
                                method: 'POST',
                                body: new FormData(formHapus),
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            });

                            const data = await response.json();

                            if (!response.ok || !data.success) {
                                throw new Error(
                                    data.message || 'Gagal menghapus data siswa.'
                                );
                            }

                            return data;

                        } catch (error) {
                            Swal.showValidationMessage(error.message);
                            return false;
                        }
                    }
                }).then(async (hasil) => {
                    if (hasil.isConfirmed && hasil.value) {

                        await Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data siswa berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1500,
                            timerProgressBar: false,
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });

                        window.location.href = "{{ route('admin.students.index') }}";
                    }
                });
            });
        });
    </script>
</x-app-layout>
