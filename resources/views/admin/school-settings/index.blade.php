<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-800 leading-tight">
                    Pengaturan Sekolah
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola kepala sekolah dan pembagian wali kelas.
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        .school-settings {
            max-width: 1150px;
            margin: 0 auto;
            padding: 30px 22px 45px;
        }

        .settings-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #263b60, #344e78);
            border-radius: 16px;
            padding: 28px 30px;
            margin-bottom: 25px;
            color: white;
        }

        .settings-hero::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: -65px;
            top: -100px;
            border: 30px solid rgba(255,255,255,.07);
            border-radius: 50%;
        }

        .settings-hero h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .settings-hero p {
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
            max-width: 650px;
        }

        .settings-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        }

        .settings-card-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 23px 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .settings-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #263b60;
            border-radius: 11px;
            font-size: 17px;
        }

        .settings-card-title {
            color: #263b60;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .settings-card-description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .settings-card-body {
            padding: 25px;
        }

        .field-label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .field-select {
            width: 100%;
            min-height: 45px;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: white;
            color: #334155;
            font-size: 13px;
            transition: .2s;
        }

        .field-select:focus {
            outline: none;
            border-color: #263b60;
            box-shadow: 0 0 0 3px rgba(38, 59, 96, .10);
        }

        .field-help {
            color: #64748b;
            font-size: 12px;
            margin-top: 9px;
            line-height: 1.6;
        }

        .principal-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
        }

        .principal-info-label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .class-table-wrapper {
            overflow-x: auto;
        }

        .class-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .class-table th {
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
            text-align: left;
            padding: 16px 18px;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .class-table td {
            padding: 15px 18px;
            border-bottom: 1px solid #edf2f7;
            color: #334155;
            vertical-align: middle;
        }

        .class-table tbody tr:last-child td {
            border-bottom: none;
        }

        .class-table tbody tr:hover {
            background: #f8fafc;
        }

        .class-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            background: #eff6ff;
            color: #263b60;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
        }

        .class-name {
            color: #263b60;
            font-weight: 700;
            font-size: 13px;
        }

        .class-year {
            color: #64748b;
            font-size: 12px;
        }

        .class-select {
            min-width: 220px;
        }

        .empty-state {
            padding: 40px 20px !important;
            text-align: center;
            color: #64748b !important;
        }

        .empty-state i {
            display: block;
            color: #94a3b8;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .success-message {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
            color: #166534;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .error-message {
            padding: 15px 18px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fef2f2;
            color: #991b1b;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .save-area {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 19px 22px;
        }

        .save-description {
            color: #64748b;
            font-size: 12px;
            margin-right: auto;
        }

        .save-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 11px 23px;
            border: none;
            border-radius: 8px;
            background: #263b60;
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .save-button:hover {
            background: #1e2f4d;
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            .school-settings {
                padding: 20px 12px 35px;
            }

            .settings-hero {
                padding: 23px 20px;
            }

            .settings-hero h1 {
                font-size: 19px;
            }

            .settings-card-header {
                padding: 19px;
            }

            .settings-card-body {
                padding: 18px;
            }

            .save-area {
                flex-direction: column;
                align-items: stretch;
            }

            .save-description {
                margin-right: 0;
                text-align: center;
            }

            .save-button {
                width: 100%;
            }

            .class-table th,
            .class-table td {
                padding: 13px;
            }
        }
    </style>

    <div class="school-settings">

        {{-- HEADER HALAMAN --}}
        <div class="settings-hero">
            <h1>Pengaturan Akademik Sekolah</h1>
            <p>
                Atur penanggung jawab sekolah dan pembagian wali kelas
                untuk memastikan informasi pada rapor serta data akademik
                tersimpan dengan benar.
            </p>
        </div>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="success-message">
                <i class="fas fa-check-circle text-lg mt-0.5"></i>
                <div>
                    <strong>Pengaturan berhasil disimpan.</strong>
                    <p class="mt-1">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if($errors->any())
            <div class="error-message">
                <div class="flex items-center gap-2 font-bold mb-2">
                    <i class="fas fa-exclamation-circle"></i>
                    Periksa kembali data pengaturan.
                </div>

                <ul class="list-disc ml-6 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.school-settings.update') }}">
            @csrf
            @method('PUT')

            {{-- PENGATURAN KEPALA SEKOLAH --}}
            <div class="settings-card">

                <div class="settings-card-header">
                    <div class="settings-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            width="26"
                            height="26"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 21h18"/>
                            <path d="M5 21V7l7-4 7 4v14"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M9 9h.01"/>
                            <path d="M15 9h.01"/>
                            <path d="M9 12h.01"/>
                            <path d="M15 12h.01"/>
                            <path d="M12 3v2"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="settings-card-title">
                            Kepala Sekolah
                        </h3>

                        <p class="settings-card-description">
                            Tentukan guru yang menjabat sebagai kepala sekolah
                            dan bertanggung jawab atas pengesahan rapor.
                        </p>
                    </div>
                </div>

                <div class="settings-card-body">

                    <div class="principal-info">
                        <label for="principal_teacher_id"
                               class="field-label">
                            Pilih Kepala Sekolah
                        </label>

                        <select name="principal_teacher_id"
                                id="principal_teacher_id"
                                class="field-select">

                            <option value="">
                                -- Pilih Kepala Sekolah --
                            </option>

                            @foreach($teachers as $teacher)
                                <option
                                    value="{{ $teacher->id }}"
                                    @selected(
                                        old(
                                            'principal_teacher_id',
                                            $setting?->principal_teacher_id
                                        ) == $teacher->id
                                    )>
                                    {{ $teacher->name }}
                                    — NIP: {{ $teacher->nip ?: '-' }}
                                </option>
                            @endforeach
                        </select>

                        <p class="field-help">
                            Nama dan NIP kepala sekolah akan digunakan
                            pada bagian tanda tangan rapor siswa.
                        </p>
                    </div>

                </div>
            </div>

            {{-- PENGATURAN WALI KELAS --}}
            <div class="settings-card">

                <div class="settings-card-header">
                    <div class="settings-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            width="26"
                            height="26"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="13" rx="1.5"/>
                            <path d="M7 7h5"/>
                            <path d="M7 10h3"/>
                            <circle cx="16" cy="9" r="2"/>
                            <path d="M13 15c.4-1.8 1.4-2.7 3-2.7s2.6.9 3 2.7"/>
                            <path d="M12 16v5"/>
                            <path d="M8 21h8"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="settings-card-title">
                            Pembagian Wali Kelas
                        </h3>

                        <p class="settings-card-description">
                            Tentukan guru yang bertanggung jawab atas
                            masing-masing kelas dan pengelolaan data
                            akademik siswa.
                        </p>
                    </div>
                </div>

                <div class="settings-card-body">

                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h4 class="text-sm font-bold text-slate-700">
                                Daftar Kelas
                            </h4>
                            <p class="text-xs text-slate-500 mt-1">
                                Pilih satu wali kelas untuk setiap rombongan belajar.
                            </p>
                        </div>

                        <div class="px-3 py-2 rounded-lg bg-blue-50 text-blue-800 text-xs font-bold">
                            <i class="fas fa-school mr-1"></i>
                            {{ $classes->count() }} Kelas
                        </div>
                    </div>

                    <div class="class-table-wrapper">
                        <table class="class-table">
                            <thead>
                                <tr>
                                    <th style="width: 65px;">No.</th>
                                    <th style="min-width: 150px;">Kelas</th>
                                    <th style="min-width: 140px;">Tahun Ajaran</th>
                                    <th style="min-width: 260px;">Wali Kelas</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($classes as $schoolClass)
                                    <tr>
                                        <td>
                                            <span class="class-number">
                                                {{ $loop->iteration }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="class-name">
                                                {{ $schoolClass->grade }}
                                                - {{ $schoolClass->class_name }}
                                            </div>
                                            <span class="text-xs text-slate-400">
                                                Rombongan Belajar
                                            </span>
                                        </td>

                                        <td>
                                            <span class="class-year">
                                                <i class="far fa-calendar-alt mr-1"></i>
                                                {{ $schoolClass->academic_year }}
                                            </span>
                                        </td>

                                        <td>
                                            <select
                                                name="homeroom_teacher_ids[{{ $schoolClass->id }}]"
                                                class="field-select class-select">

                                                <option value="">
                                                    -- Belum Ditentukan --
                                                </option>

                                                @foreach($teachers as $teacher)
                                                    <option
                                                        value="{{ $teacher->id }}"
                                                        @selected(
                                                            old(
                                                                'homeroom_teacher_ids.' . $schoolClass->id,
                                                                $schoolClass->homeroom_teacher_id
                                                            ) == $teacher->id
                                                        )>
                                                        {{ $teacher->name }}
                                                        ({{ $teacher->nip ?: '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="empty-state">
                                            <i class="fas fa-folder-open"></i>
                                            <strong class="block text-slate-600">
                                                Belum Ada Data Kelas
                                            </strong>
                                            <span class="text-xs mt-1 block">
                                                Tambahkan data kelas terlebih dahulu
                                                sebelum mengatur wali kelas.
                                            </span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5 flex items-start gap-2 text-xs text-slate-500 leading-relaxed">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                        <p>
                            Pastikan penempatan wali kelas sudah sesuai
                            dengan pembagian tugas guru yang berlaku.
                            Pilihan kosong berarti kelas tersebut belum
                            memiliki wali kelas.
                        </p>
                    </div>

                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="save-area">
                <p class="save-description">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Pastikan seluruh pengaturan sudah benar sebelum disimpan.
                </p>

                <button type="submit" class="save-button">
                    <i class="fas fa-save"></i>
                    Simpan Pengaturan
                </button>
            </div>

        </form>
    </div>
</x-app-layout>