<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Edit Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-edit-container {
            max-width: 950px;
            margin: auto;
            padding: 30px 20px 45px;
        }

        .subject-edit-hero {
            background: linear-gradient(135deg, #172b4d, #294b78);
            color: white;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(15, 36, 71, .12);
        }

        .subject-edit-hero h3 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subject-edit-hero p {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.6;
        }

        .subject-edit-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(15, 36, 71, .05);
        }

        .subject-edit-section-title {
            color: #172b4d;
            font-size: 17px;
            font-weight: 700;
            padding-bottom: 15px;
            margin-bottom: 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .subject-edit-group {
            margin-bottom: 23px;
        }

        .subject-edit-group label {
            display: block;
            margin-bottom: 9px;
            color: #263b60;
            font-size: 14px;
            font-weight: 700;
        }

        .subject-edit-group input,
        .subject-edit-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            color: #1e293b;
            background: #fff;
            transition: .2s;
        }

        .subject-edit-group input:focus,
        .subject-edit-group textarea:focus {
            outline: none;
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41, 75, 120, .12);
        }

        .subject-edit-group input[readonly] {
            background: #f1f5f9;
            color: #294b78;
            font-weight: 700;
            cursor: not-allowed;
        }

        .subject-edit-group textarea {
            min-height: 130px;
            resize: vertical;
        }

        .subject-edit-hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 7px;
        }

        .subject-edit-error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
        }

        .subject-edit-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #e2e8f0;
        }

        .subject-edit-action-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .subject-edit-btn {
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

        .subject-edit-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .subject-edit-btn.save {
            background: #198754;
        }

        .subject-edit-btn.back {
            background: #475569;
        }

        @media(max-width: 600px) {
            .subject-edit-container {
                padding: 20px 12px 35px;
            }

            .subject-edit-hero {
                padding: 23px 20px;
            }

            .subject-edit-hero h3 {
                font-size: 20px;
            }

            .subject-edit-card {
                padding: 22px 18px;
            }

            .subject-edit-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .subject-edit-action-group {
                flex-direction: column;
            }

            .subject-edit-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-edit-container">

        {{-- Header halaman --}}
        <div class="subject-edit-hero">
            <h3>Perbarui Data Mata Pelajaran</h3>
            <p>
                Silakan periksa dan sesuaikan informasi mata pelajaran.
                Pastikan data yang diperbarui sudah benar sebelum disimpan.
            </p>
        </div>

        {{-- Form edit --}}
        <div class="subject-edit-card">

            <h4 class="subject-edit-section-title">
                Informasi Mata Pelajaran
            </h4>

            <form action="{{ route('admin.subjects.update', $subject->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="subject-edit-group">
                    <label for="grade">Tingkat Kelas</label>
                    <input
                        type="text"
                        id="grade"
                        value="Kelas {{ $subject->grade }}"
                        readonly
                    >
                    <p class="subject-edit-hint">
                        Tingkat kelas mengikuti data mata pelajaran yang sudah terdaftar.
                    </p>
                </div>

                <div class="subject-edit-group">
                    <label for="code">Kode Mata Pelajaran</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $subject->code) }}"
                        placeholder="Contoh: MTK001"
                        required
                    >
                    @error('code')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-group">
                    <label for="name">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $subject->name) }}"
                        placeholder="Contoh: Matematika"
                        required
                    >
                    @error('name')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-group">
                    <label for="description">Deskripsi Mata Pelajaran</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran..."
                    >{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                    <p class="subject-edit-hint">
                        Deskripsi bersifat opsional dan dapat digunakan untuk memberikan
                        informasi tambahan mengenai mata pelajaran.
                    </p>
                </div>

                {{-- Tombol aksi --}}
                <div class="subject-edit-actions">
                    <a href="{{ route('admin.subjects.index', ['grade' => $subject->grade]) }}"
                       class="subject-edit-btn back">
                        ← Kembali
                    </a>

                    <div class="subject-edit-action-group">
                        <button type="submit" class="subject-edit-btn save">
                            ✓ Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>