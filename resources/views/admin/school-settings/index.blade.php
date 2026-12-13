<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Sekolah
        </h2>
    </x-slot>

    <style>
        .settings-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .settings-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 22px;
        }

        .settings-title {
            color: #263b60;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .settings-description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .field-select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: white;
            color: #334155;
        }

        .class-table-wrapper {
            overflow-x: auto;
        }

        .class-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .class-table th,
        .class-table td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .class-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
        }

        .save-button {
            background: #263b60;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
        }

        .success-message {
            padding: 12px 15px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
            margin-bottom: 18px;
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            .settings-container {
                padding: 12px;
            }

            .settings-card {
                padding: 17px;
            }
        }
    </style>

    <div class="py-6">
        <div class="settings-container">

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message" style="margin-bottom: 15px;">
                    Periksa kembali data yang dipilih.
                    <ul>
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

                {{-- KEPALA SEKOLAH --}}
                <div class="settings-card">
                    <h3 class="settings-title">
                        Pengaturan Kepala Sekolah
                    </h3>

                    <p class="settings-description">
                        Pilih guru yang menjabat sebagai kepala sekolah.
                        Nama dan NIP akan digunakan pada tanda tangan rapor.
                    </p>

                    <label class="field-label">
                        Kepala Sekolah
                    </label>

                    <select name="principal_teacher_id"
                            class="field-select">
                        <option value="">
                            -- Pilih Kepala Sekolah --
                        </option>

                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}"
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
                </div>

                {{-- WALI KELAS --}}
                <div class="settings-card">
                    <h3 class="settings-title">
                        Pengaturan Wali Kelas
                    </h3>

                    <p class="settings-description">
                        Tentukan guru yang bertanggung jawab sebagai wali
                        kelas untuk setiap kelas.
                    </p>

                    <div class="class-table-wrapper">
                        <table class="class-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Kelas</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Wali Kelas</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($classes as $schoolClass)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $schoolClass->grade }}
                                            - {{ $schoolClass->class_name }}
                                        </td>

                                        <td>
                                            {{ $schoolClass->academic_year }}
                                        </td>

                                        <td>
                                            <select
                                                name="homeroom_teacher_ids[{{ $schoolClass->id }}]"
                                                class="field-select">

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
                                        <td colspan="4" style="text-align:center;">
                                            Belum ada data kelas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="save-button">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>