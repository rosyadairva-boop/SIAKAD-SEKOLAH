<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Tambah Mata Pelajaran Kelas {{ $grade }}
        </h2>
    </x-slot>

    <style>
        .subject-create-container {
            max-width: 900px;
            margin: auto;
            padding: 28px 20px;
        }

        .subject-create-card {
            background: #fff;
            padding: 28px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #294b78;
            box-shadow: 0 2px 10px rgba(15,36,71,.05);
            margin-bottom: 22px;
        }

        .subject-create-title {
            color: #0f2447;
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subject-create-description {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .subject-create-group {
            margin-bottom: 20px;
        }

        .subject-create-group label {
            display: block;
            margin-bottom: 8px;
            color: #263b60;
            font-size: 14px;
            font-weight: 600;
        }

        .subject-create-group input,
        .subject-create-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
        }

        .subject-create-group input:focus,
        .subject-create-group textarea:focus {
            outline: none;
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41,75,120,.12);
        }

        .subject-create-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .subject-create-group input[readonly] {
            background: #f1f5f9;
            color: #294b78;
            font-weight: 700;
        }

        .subject-create-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .subject-create-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .subject-create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .subject-create-btn:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .subject-create-btn.save {
            background: #198754;
        }

        .subject-create-btn.back {
            background: #64748b;
        }

        .subject-create-btn.import {
            background: #0f766e;
        }

        .subject-create-btn.template {
            background: #294b78;
        }

        .subject-create-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13.5px;
        }

        .subject-create-alert.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .subject-create-alert.success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .subject-create-note {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            color: #115e59;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .excel-guide {
            margin: 20px 0;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            overflow: hidden;
        }

        .excel-guide summary {
            padding: 15px 18px;
            background: #eff6ff;
            color: #263b60;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }

        .excel-guide summary:hover {
            background: #dbeafe;
        }

        .excel-guide-content {
            padding: 20px;
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
        }

        .excel-guide-table {
            overflow-x: auto;
            margin: 15px 0;
        }

        .excel-guide table {
            width: 100%;
            min-width: 500px;
            border-collapse: collapse;
        }

        .excel-guide th,
        .excel-guide td {
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            text-align: left;
        }

        .excel-guide th {
            background: #263b60;
            color: white;
        }

        .excel-guide h4 {
            color: #263b60;
            font-weight: 700;
            font-size: 15px;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .excel-guide ol {
            padding-left: 22px;
        }

        .excel-guide li {
            margin-bottom: 5px;
        }

        .excel-guide-note {
            background: #fffbeb;
            border-left: 4px solid #d97706;
            padding: 13px 15px;
            margin-top: 20px;
            border-radius: 4px;
        }


        @media(max-width:600px) {
            .subject-create-container {
                padding: 18px 12px;
            }

            .subject-create-card {
                padding: 22px 17px;
            }

            .subject-create-actions {
                flex-direction: column;
            }

            .subject-create-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-create-container">

        @if(session('success'))
            <div class="subject-create-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="subject-create-alert error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:8px 0 0 20px; list-style:disc;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM TAMBAH MANUAL --}}
        <div class="subject-create-card">

            <h3 class="subject-create-title">
                Form Tambah Mata Pelajaran
            </h3>

            <p class="subject-create-description">
                Masukkan informasi mata pelajaran yang akan ditambahkan
                ke dalam daftar mata pelajaran kelas {{ $grade }}.
            </p>

            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <input type="hidden" name="grade" value="{{ $grade }}">

                <div class="subject-create-group">
                    <label>Tingkat Kelas</label>
                    <input type="text" value="Kelas {{ $grade }}" readonly>
                </div>

                <div class="subject-create-group">
                    <label for="code">Kode Mata Pelajaran</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="Contoh: MTK001"
                        required
                    >
                    @error('code')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-group">
                    <label for="name">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Matematika"
                        required
                    >
                    @error('name')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-group">
                    <label for="description">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-create-actions">
                    <button type="submit" class="subject-create-btn save">
                        Simpan Mata Pelajaran
                    </button>

                    <a href="{{ route('admin.subjects.index', ['grade' => $grade]) }}"
                       class="subject-create-btn back">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

        {{-- FORM IMPORT EXCEL --}}
        <details class="excel-guide">
            <summary>
                📘 Panduan Pengisian Template Excel
            </summary>

            <div class="excel-guide-content">
                <p>
                    Silakan ikuti panduan berikut agar data mata pelajaran
                    dapat diimpor ke dalam sistem SIAKAD dengan benar.
                </p>

                <div class="excel-guide-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Kolom</th>
                                <th>Contoh Pengisian</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kode</td>
                                <td>MTK001</td>
                                <td>Kode mata pelajaran wajib diisi.</td>
                            </tr>
                            <tr>
                                <td>Nama Mata Pelajaran</td>
                                <td>Matematika</td>
                                <td>Nama mata pelajaran wajib diisi.</td>
                            </tr>
                            <tr>
                                <td>Deskripsi</td>
                                <td>Pembelajaran Matematika</td>
                                <td>Keterangan tambahan, boleh dikosongkan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4>Ketentuan Pengisian</h4>

                <ol>
                    <li>Gunakan template Excel yang telah disediakan oleh sistem.</li>
                    <li>Jangan mengubah nama maupun urutan kolom.</li>
                    <li>Kode mata pelajaran wajib diisi dan maksimal 20 karakter.</li>
                    <li>Nama mata pelajaran wajib diisi dan maksimal 100 karakter.</li>
                    <li>Kode tidak boleh sama dengan mata pelajaran lain pada tingkat kelas yang sedang dipilih.</li>
                    <li>Deskripsi boleh dikosongkan.</li>
                    <li>Setiap baris hanya digunakan untuk satu mata pelajaran.</li>
                    <li>Jangan menghapus baris judul kolom.</li>
                    <li>Pastikan tidak ada kode mata pelajaran yang berulang dalam satu file.</li>
                    <li>Gunakan format XLSX, XLS, atau CSV.</li>
                </ol>

                <div class="excel-guide-note">
                    <strong>Catatan Penting:</strong>
                    Proses import akan dibatalkan apabila ditemukan kesalahan
                    pada data. Periksa kembali seluruh isian sebelum mengunggah file.
                </div>
            </div>
        </details>
    </div>
</x-app-layout>