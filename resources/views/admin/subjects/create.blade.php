<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-[#172b4d]">
                Tambah Mata Pelajaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pengelolaan mata pelajaran Kelas {{ $grade }}
            </p>
        </div>
    </x-slot>

    <style>
        .subject-page {
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px 50px;
        }

        .subject-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 34px;
            margin-bottom: 26px;
            border-radius: 16px;
            color: white;
            background: linear-gradient(120deg, #172b4d, #315785);
            box-shadow: 0 8px 22px rgba(23, 43, 77, .12);
        }

        .subject-hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            right: -45px;
            top: -75px;
            border: 25px solid rgba(255,255,255,.07);
            border-radius: 50%;
        }

        .subject-hero h3 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .subject-hero p {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.7;
            max-width: 650px;
        }

        .grade-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 17px;
            padding: 7px 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 7px;
            background: rgba(255,255,255,.12);
            font-size: 13px;
            font-weight: 700;
        }

        .subject-alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .subject-alert.success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .subject-alert.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .subject-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 28px;
            margin-bottom: 23px;
            box-shadow: 0 3px 12px rgba(15, 36, 71, .045);
        }

        .card-heading {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 24px;
        }

        .heading-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 11px;
            font-size: 21px;
        }

        .heading-icon.manual {
            background: #eff6ff;
            color: #294b78;
        }

        .heading-icon.excel {
            background: #ecfdf5;
            color: #15803d;
        }

        .card-heading h3 {
            color: #172b4d;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .subject-form-group {
            margin-bottom: 21px;
        }

        .subject-form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subject-form-control {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #1e293b;
            font-size: 14px;
            transition: .2s;
        }

        .subject-form-control:focus {
            outline: none;
            border-color: #315785;
            box-shadow: 0 0 0 3px rgba(49, 87, 133, .12);
        }

        .subject-form-control[readonly] {
            background: #f1f5f9;
            color: #294b78;
            font-weight: 700;
            cursor: not-allowed;
        }

        textarea.subject-form-control {
            min-height: 115px;
            resize: vertical;
        }

        .subject-hint {
            margin-top: 7px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .subject-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .subject-divider {
            border: 0;
            border-top: 1px solid #e2e8f0;
            margin: 25px 0 20px;
        }

        .subject-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .subject-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 19px;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .subject-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .subject-btn.back {
            background: #475569;
        }

        .subject-btn.save {
            background: #198754;
        }

        .subject-btn.download {
            background: #294b78;
        }

        .subject-btn.import {
            background: #198754;
        }

        .import-information {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 15px 17px;
            margin-bottom: 23px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.7;
        }

        .import-information .info-icon {
            font-size: 19px;
            flex-shrink: 0;
        }

        .upload-area {
            padding: 25px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            transition: .2s;
        }

        .upload-area:focus-within,
        .upload-area:hover {
            border-color: #315785;
            background: #f1f7ff;
        }

        .upload-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .upload-area h4 {
            color: #263b60;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .upload-area p {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .upload-area input {
            display: block;
            width: 100%;
            max-width: 430px;
            margin: auto;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #475569;
            font-size: 12px;
        }

        .import-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
        }

        .excel-guide {
            overflow: hidden;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 36, 71, .04);
        }

        .excel-guide summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 19px 23px;
            background: #f8fafc;
            color: #172b4d;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            list-style: none;
        }

        .excel-guide summary::-webkit-details-marker {
            display: none;
        }

        .excel-guide summary::after {
            content: "+";
            color: #294b78;
            font-size: 22px;
            font-weight: 500;
        }

        .excel-guide[open] summary::after {
            content: "−";
        }

        .excel-guide summary:hover {
            background: #eff6ff;
        }

        .guide-content {
            padding: 24px;
            border-top: 1px solid #e2e8f0;
            color: #475569;
            font-size: 13px;
            line-height: 1.7;
        }

        .guide-content h4 {
            margin: 20px 0 10px;
            color: #263b60;
            font-size: 14px;
            font-weight: 800;
        }

        .guide-table {
            overflow-x: auto;
            margin: 13px 0 22px;
        }

        .guide-table table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
        }

        .guide-table th,
        .guide-table td {
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            text-align: left;
        }

        .guide-table th {
            background: #263b60;
            color: white;
            font-weight: 700;
        }

        .guide-table td {
            background: white;
        }

        .guide-content ol {
            padding-left: 21px;
        }

        .guide-content li {
            margin-bottom: 7px;
        }

        .guide-note {
            padding: 14px 16px;
            margin-top: 20px;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 8px;
            background: #fffbeb;
            color: #92400e;
        }

        @media(max-width: 640px) {
            .subject-page {
                padding: 20px 13px 35px;
            }

            .subject-hero {
                padding: 24px 21px;
            }

            .subject-hero h3 {
                font-size: 21px;
            }

            .subject-card {
                padding: 21px 17px;
            }

            .subject-actions,
            .import-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .subject-btn {
                width: 100%;
            }

            .upload-area {
                padding: 20px 14px;
            }

            .excel-guide summary {
                padding: 17px;
            }

            .guide-content {
                padding: 18px;
            }
        }
    </style>

    <div class="subject-page">

        {{-- HERO --}}
        <div class="subject-hero">
            <h3>Tambah Mata Pelajaran</h3>
            <p>
                Kelola daftar mata pelajaran sekolah dengan menambahkan
                data secara manual atau mengunggah beberapa data sekaligus
                menggunakan file Excel.
            </p>

            <div class="grade-label">
                <span>▣</span>
                Tingkat Kelas {{ $grade }}
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="subject-alert success">
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="subject-alert error">
                <strong>Terjadi Kesalahan!</strong>
                <ul style="margin: 8px 0 0 20px; list-style: disc;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TAMBAH MANUAL --}}
        <section class="subject-card">

            <div class="card-heading">
                <div class="heading-icon manual">✎</div>
                <div>
                    <h3>Tambah Mata Pelajaran Manual</h3>
                    <p>
                        Masukkan informasi satu mata pelajaran melalui
                        formulir berikut.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <input type="hidden" name="grade" value="{{ $grade }}">

                <div class="subject-form-group">
                    <label for="grade">Tingkat Kelas</label>
                    <input
                        type="text"
                        id="grade"
                        class="subject-form-control"
                        value="Kelas {{ $grade }}"
                        readonly
                    >
                    <p class="subject-hint">
                        Mata pelajaran akan dimasukkan ke dalam tingkat kelas ini.
                    </p>
                </div>

                <div class="subject-form-group">
                    <label for="code">Kode Mata Pelajaran</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        class="subject-form-control"
                        value="{{ old('code') }}"
                        placeholder="Contoh: MTK001"
                        required
                    >
                    @error('code')
                        <div class="subject-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-form-group">
                    <label for="name">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="subject-form-control"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Matematika"
                        required
                    >
                    @error('name')
                        <div class="subject-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-form-group">
                    <label for="description">Deskripsi Mata Pelajaran</label>
                    <textarea
                        id="description"
                        name="description"
                        class="subject-form-control"
                        placeholder="Masukkan deskripsi mata pelajaran..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="subject-error">{{ $message }}</div>
                    @enderror

                    <p class="subject-hint">
                        Opsional. Isi apabila terdapat informasi tambahan
                        mengenai mata pelajaran.
                    </p>
                </div>

                <hr class="subject-divider">

                <div class="subject-actions">
                    <a
                        href="{{ route('admin.subjects.index', ['grade' => $grade]) }}"
                        class="subject-btn back"
                    >
                        ← Kembali
                    </a>

                    <button type="submit" class="subject-btn save">
                        ✓ Simpan Mata Pelajaran
                    </button>
                </div>
            </form>
        </section>

        {{-- IMPORT EXCEL --}}
        <section class="subject-card">

            <div class="card-heading">
                <div class="heading-icon excel">▤</div>
                <div>
                    <h3>Import Mata Pelajaran melalui Excel</h3>
                    <p>
                        Tambahkan banyak mata pelajaran sekaligus
                        tanpa perlu menginputnya satu per satu.
                    </p>
                </div>
            </div>

            <div class="import-information">
                <div class="info-icon">ⓘ</div>
                <div>
                    <strong>Informasi Import</strong><br>
                    Data yang diunggah akan dimasukkan ke dalam daftar
                    mata pelajaran Kelas {{ $grade }}. Pastikan kode
                    mata pelajaran tidak duplikat dan format file sesuai
                    dengan template SIAKAD.
                </div>
            </div>

            <form
                action="{{ route('admin.subjects.import', ['grade' => $grade]) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="upload-area">
                    <div class="upload-icon">📂</div>
                    <h4>Pilih File Excel yang Akan Diunggah</h4>
                    <p>
                        Pilih file berisi daftar mata pelajaran
                        yang ingin dimasukkan ke sistem.
                    </p>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept=".xlsx,.xls,.csv"
                        required
                    >

                    @error('file')
                        <div class="subject-error">{{ $message }}</div>
                    @enderror

                    <p class="subject-hint" style="margin-top: 12px;">
                        Format file: XLSX, XLS, atau CSV.
                    </p>
                </div>

                <div class="import-actions">
                    <a
                        href="{{ route('admin.subjects.template', ['grade' => $grade]) }}"
                        class="subject-btn download"
                    >
                        ↓ Unduh Template Excel
                    </a>

                    <button
                        type="submit"
                        class="subject-btn import"
                        onclick="return confirm('Apakah kamu yakin ingin mengimport data mata pelajaran dari file Excel ini?')"
                    >
                        ↑ Import Mata Pelajaran
                    </button>
                </div>
            </form>
        </section>

        {{-- PANDUAN EXCEL --}}
        <details class="excel-guide">
            <summary>
                <span>📘 Panduan Pengisian Template Excel</span>
            </summary>

            <div class="guide-content">

                <p>
                    Ikuti panduan berikut agar data mata pelajaran
                    dapat diproses dengan benar oleh sistem SIAKAD.
                </p>

                <h4>Struktur Kolom Excel</h4>

                <div class="guide-table">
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
                    <li>Gunakan template Excel yang disediakan sistem.</li>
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

                <div class="guide-note">
                    <strong>Catatan Penting:</strong>
                    Proses import akan dibatalkan apabila ditemukan
                    kesalahan pada data. Periksa kembali seluruh isian
                    sebelum mengunggah file.
                </div>

            </div>
        </details>

    </div>
</x-app-layout>