<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Tambah Mata Pelajaran Kelas {{ $grade }}
        </h2>
    </x-slot>

    <style>
        .subject-create-container {
            max-width: 1000px;
            margin: auto;
            padding: 30px 20px 45px;
        }

        .subject-create-hero {
            background: linear-gradient(135deg, #172b4d, #294b78);
            color: white;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(15, 36, 71, .12);
        }

        .subject-create-hero h3 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subject-create-hero p {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.7;
        }

        .subject-create-card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(15, 36, 71, .05);
            margin-bottom: 25px;
        }

        .subject-create-section-title {
            color: #172b4d;
            font-size: 18px;
            font-weight: 700;
            padding-bottom: 15px;
            margin-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .subject-create-description {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .subject-create-group {
            margin-bottom: 23px;
        }

        .subject-create-group label {
            display: block;
            margin-bottom: 9px;
            color: #263b60;
            font-size: 14px;
            font-weight: 700;
        }

        .subject-create-group input,
        .subject-create-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            color: #1e293b;
            background: white;
            transition: .2s;
        }

        .subject-create-group input:focus,
        .subject-create-group textarea:focus {
            outline: none;
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41, 75, 120, .12);
        }

        .subject-create-group textarea {
            min-height: 125px;
            resize: vertical;
        }

        .subject-create-group input[readonly] {
            background: #f1f5f9;
            color: #294b78;
            font-weight: 700;
            cursor: not-allowed;
        }

        .subject-create-hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .subject-create-error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
        }

        .subject-create-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #e2e8f0;
        }

        .subject-create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .subject-create-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .subject-create-btn.save {
            background: #198754;
        }

        .subject-create-btn.back {
            background: #475569;
        }

        .subject-create-alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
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

        /* Panduan Excel */
        .excel-guide {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 36, 71, .05);
        }

        .excel-guide summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px 24px;
            background: #f8fafc;
            color: #172b4d;
            font-weight: 700;
            cursor: pointer;
            font-size: 15px;
            list-style: none;
        }

        .excel-guide summary::-webkit-details-marker {
            display: none;
        }

        .excel-guide summary:hover {
            background: #eff6ff;
        }

        .excel-guide summary::after {
            content: "+";
            font-size: 23px;
            color: #294b78;
            font-weight: 500;
        }

        .excel-guide[open] summary::after {
            content: "−";
        }

        .excel-guide-content {
            padding: 25px;
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
            border-top: 1px solid #e2e8f0;
        }

        .excel-guide-intro {
            margin-bottom: 20px;
        }

        .excel-guide-table {
            overflow-x: auto;
            margin: 15px 0 25px;
            border-radius: 9px;
        }

        .excel-guide table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
        }

        .excel-guide th,
        .excel-guide td {
            border: 1px solid #e2e8f0;
            padding: 12px 14px;
            text-align: left;
        }

        .excel-guide th {
            background: #263b60;
            color: white;
            font-weight: 700;
        }

        .excel-guide td {
            background: white;
        }

        .excel-guide h4 {
            color: #263b60;
            font-weight: 700;
            font-size: 15px;
            margin: 22px 0 10px;
        }

        .excel-guide ol {
            padding-left: 22px;
        }

        .excel-guide li {
            margin-bottom: 7px;
        }

        .excel-guide-note {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            color: #92400e;
            padding: 15px 17px;
            margin-top: 22px;
            border-radius: 7px;
            line-height: 1.7;
        }

        @media(max-width: 600px) {
            .subject-create-container {
                padding: 20px 12px 35px;
            }

            .subject-create-hero {
                padding: 23px 20px;
            }

            .subject-create-hero h3 {
                font-size: 20px;
            }

            .subject-create-card {
                padding: 22px 18px;
            }

            .subject-create-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .subject-create-btn {
                width: 100%;
            }

            .excel-guide summary {
                padding: 17px;
                font-size: 14px;
            }

            .excel-guide-content {
                padding: 18px;
            }
        }
    </style>

    <div class="subject-create-container">

        {{-- HEADER --}}
        <div class="subject-create-hero">
            <h3>Tambah Mata Pelajaran</h3>
            <p>
                Tambahkan mata pelajaran baru ke dalam sistem SIAKAD
                untuk tingkat Kelas {{ $grade }}. Pastikan informasi
                yang dimasukkan sudah sesuai.
            </p>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="subject-create-alert success">
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="subject-create-alert error">
                <strong>Terjadi Kesalahan!</strong>
                <ul style="margin: 8px 0 0 20px; list-style: disc;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM TAMBAH MANUAL --}}
        <div class="subject-create-card">

            <h4 class="subject-create-section-title">
                Form Tambah Mata Pelajaran
            </h4>

            <p class="subject-create-description">
                Lengkapi formulir berikut untuk menambahkan satu mata
                pelajaran secara manual.
            </p>

            <form action="{{ route('admin.subjects.store') }}" method="POST">
                @csrf

                <input type="hidden" name="grade" value="{{ $grade }}">

                <div class="subject-create-group">
                    <label for="grade">Tingkat Kelas</label>
                    <input
                        type="text"
                        id="grade"
                        value="Kelas {{ $grade }}"
                        readonly
                    >
                    <p class="subject-create-hint">
                        Mata pelajaran akan dimasukkan ke dalam daftar kelas ini.
                    </p>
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
                    <label for="description">Deskripsi Mata Pelajaran</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="subject-create-error">{{ $message }}</div>
                    @enderror
                    <p class="subject-create-hint">
                        Bagian ini bersifat opsional. Isi jika terdapat informasi
                        tambahan mengenai mata pelajaran.
                    </p>
                </div>

                <div class="subject-create-actions">
                    <a href="{{ route('admin.subjects.index', ['grade' => $grade]) }}"
                       class="subject-create-btn back">
                        ← Kembali
                    </a>

                    <button type="submit" class="subject-create-btn save">
                        ✓ Simpan Mata Pelajaran
                    </button>
                </div>
            </form>
        </div>

        {{-- PANDUAN EXCEL --}}
        <details class="excel-guide">
            <summary>
                <span>📘 Panduan Pengisian Template Excel</span>
            </summary>

            <div class="excel-guide-content">

                <p class="excel-guide-intro">
                    Panduan ini membantu memastikan format data Excel
                    sesuai dengan ketentuan sistem SIAKAD.
                </p>

                <h4>Struktur Kolom Excel</h4>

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