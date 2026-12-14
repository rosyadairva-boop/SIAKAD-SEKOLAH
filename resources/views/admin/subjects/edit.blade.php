<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Edit Mata Pelajaran
        </h2>
    </x-slot>

    <style>
        .subject-edit-container {
            max-width: 850px;
            margin: auto;
            padding: 28px 20px;
        }

        .subject-edit-card {
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #294b78;
            box-shadow: 0 2px 10px rgba(15,36,71,.05);
        }

        .subject-edit-title {
            color: #0f2447;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subject-edit-description {
            color: #64748b;
            font-size: 13.5px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .subject-edit-group {
            margin-bottom: 20px;
        }

        .subject-edit-group label {
            display: block;
            margin-bottom: 8px;
            color: #263b60;
            font-size: 14px;
            font-weight: 600;
        }

        .subject-edit-group input,
        .subject-edit-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
        }

        .subject-edit-group input:focus,
        .subject-edit-group textarea:focus {
            outline: none;
            border-color: #294b78;
            box-shadow: 0 0 0 3px rgba(41,75,120,.12);
        }

        .subject-edit-group input[readonly] {
            background: #f1f5f9;
            color: #294b78;
            font-weight: 700;
        }

        .subject-edit-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .subject-edit-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .subject-edit-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .subject-edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .subject-edit-btn:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .subject-edit-btn.save {
            background: #198754;
        }

        .subject-edit-btn.back {
            background: #64748b;
        }

        @media(max-width:600px) {
            .subject-edit-container {
                padding: 18px 12px;
            }

            .subject-edit-card {
                padding: 22px 18px;
            }

            .subject-edit-actions {
                flex-direction: column;
            }

            .subject-edit-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subject-edit-container">
        <div class="subject-edit-card">

            <h3 class="subject-edit-title">
                Form Edit Mata Pelajaran
            </h3>

            <p class="subject-edit-description">
                Perbarui informasi mata pelajaran yang telah terdaftar.
            </p>

            <form action="{{ route('admin.subjects.update', $subject->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="subject-edit-group">
                    <label>Tingkat Kelas</label>
                    <input
                        type="text"
                        value="Kelas {{ $subject->grade }}"
                        readonly
                    >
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
                    <label for="description">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi mata pelajaran"
                    >{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <div class="subject-edit-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="subject-edit-actions">
                    <button type="submit" class="subject-edit-btn save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.subjects.index', ['grade' => $subject->grade]) }}"
                       class="subject-edit-btn back">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>