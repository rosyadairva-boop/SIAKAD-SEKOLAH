{{-- resources/views/admin/students/edit.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Edit Data Murid
        </h2>
    </x-slot>

    <style>
        .edit-student-container {
            max-width: 1000px;
            margin: 28px auto;
            padding: 0 20px;
        }

        .edit-hero {
            background: linear-gradient(135deg, #1f3057, #304b78);
            color: white;
            padding: 28px 32px;
            border-radius: 16px;
            margin-bottom: 24px;
            box-shadow: 0 5px 16px rgba(31, 48, 87, .13);
        }

        .edit-hero h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .edit-hero p {
            color: #e0e7f2;
            font-size: 14px;
        }

        .edit-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e5eaf1;
        }

        .section-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eaf0fa;
            color: #1f3057;
            font-weight: 700;
        }

        .section-heading h3 {
            color: #1f3057;
            font-size: 17px;
            font-weight: 700;
        }

        .section-heading p {
            color: #64748b;
            font-size: 13px;
            margin-top: 2px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .required-mark {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #1e293b;
            font-size: 14px;
            outline: none;
            transition: .2s ease;
        }

        .form-control:focus {
            border-color: #315b96;
            box-shadow: 0 0 0 3px rgba(49, 91, 150, .12);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .form-hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .status-information {
            display: flex;
            gap: 10px;
            padding: 13px 15px;
            margin-top: 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            color: #475569;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .form-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 12px 22px;
            border: none;
            border-radius: 9px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-back {
            background: #64748b;
        }

        .btn-back:hover {
            background: #475569;
        }

        .btn-save {
            background: #1f3057;
        }

        .btn-save:hover {
            background: #172746;
        }

        @media (max-width: 640px) {
            .edit-student-container {
                padding: 0 12px;
                margin-top: 18px;
            }

            .edit-hero {
                padding: 22px;
            }

            .edit-hero h2 {
                font-size: 21px;
            }

            .edit-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-btn {
                width: 100%;
            }
        }
    </style>

    <div class="py-6">
        <div class="edit-student-container">

            <div class="edit-hero">
                <h2>Edit Data Murid</h2>
                <p>
                    Perbarui informasi identitas dan data akademik murid
                    sesuai dengan data terbaru.
                </p>
            </div>

            <div class="edit-card">

                <form action="{{ route('admin.students.update', $student->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- IDENTITAS MURID --}}
                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-number">01</div>
                            <div>
                                <h3>Identitas Murid</h3>
                                <p>Informasi dasar dan identitas pribadi murid.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label for="nis">
                                    Nomor Induk Siswa (NIS)
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="nis"
                                    name="nis"
                                    class="form-control"
                                    value="{{ old('nis', $student->nis) }}"
                                    required
                                >

                                @error('nis')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="name">
                                    Nama Lengkap
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $student->name) }}"
                                    required
                                >

                                @error('name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="gender">
                                    Jenis Kelamin
                                    <span class="required-mark">*</span>
                                </label>

                                <select
                                    id="gender"
                                    name="gender"
                                    class="form-control"
                                    required
                                >
                                    <option value="">Pilih Jenis Kelamin</option>

                                    <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>

                                    <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>

                                @error('gender')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="birth_date">Tanggal Lahir</label>

                                <input
                                    type="date"
                                    id="birth_date"
                                    name="birth_date"
                                    class="form-control"
                                    value="{{ old('birth_date', $student->birth_date) }}"
                                >

                                @error('birth_date')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="address">Alamat</label>

                            <textarea
                                id="address"
                                name="address"
                                class="form-control"
                                rows="4"
                                placeholder="Masukkan alamat lengkap murid..."
                            >{{ old('address', $student->address) }}</textarea>

                            @error('address')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- INFORMASI AKADEMIK --}}
                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-number">02</div>
                            <div>
                                <h3>Informasi Akademik</h3>
                                <p>Pengaturan kelas dan status administrasi murid.</p>
                            </div>
                        </div>

                        <div class="form-grid">

                            <div class="form-group">
                                <label for="class_id">
                                    Kelas
                                    <span class="required-mark">*</span>
                                </label>

                                <select
                                    id="class_id"
                                    name="class_id"
                                    class="form-control"
                                    required
                                >
                                    <option value="">Pilih Kelas</option>

                                    @foreach($classes as $class)
                                        <option
                                            value="{{ $class->id }}"
                                            {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}
                                        >
                                            {{ $class->class_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('class_id')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">
                                    Status Siswa
                                    <span class="required-mark">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    class="form-control"
                                    required
                                >
                                    <option value="aktif" {{ old('status', $student->status) == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="berhenti" {{ old('status', $student->status) == 'berhenti' ? 'selected' : '' }}>
                                        Berhenti
                                    </option>

                                    <option value="alumni" {{ old('status', $student->status) == 'alumni' ? 'selected' : '' }}>
                                        Alumni
                                    </option>
                                </select>

                                @error('status')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="status-information">
                            <span>ⓘ</span>
                            <p>
                                <strong>Informasi status:</strong>
                                Aktif berarti masih terdaftar sebagai murid.
                                Berhenti berarti tidak lagi melanjutkan pendidikan di sekolah.
                                Alumni berarti telah menyelesaikan pendidikan.
                                Perubahan status perlu disesuaikan dengan riwayat akademik murid.
                            </p>
                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="form-actions">

                        <a href="{{ route('admin.students.active.year', [
                                'year' => str_replace('/', '-', $student->schoolClass->academic_year)
                            ]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl
                                border border-slate-300 bg-white px-5 py-3
                                text-sm font-semibold text-slate-700 shadow-sm
                                transition duration-200
                                hover:border-[#1f3057] hover:bg-[#1f3057] hover:text-white
                                focus:outline-none focus:ring-2 focus:ring-[#1f3057]
                                focus:ring-offset-2">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 19l-7-7 7-7M8 12h13" />
                            </svg>

                            <span>Kembali ke Daftar Siswa</span>
                        </a>

                        <button type="submit" class="form-btn btn-save">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>