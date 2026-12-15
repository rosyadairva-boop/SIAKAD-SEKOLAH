<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Jadwal Pelajaran
        </h2>
    </x-slot>

    <style>
        .schedule-edit-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 32px 20px;
        }

        .schedule-edit-card {
            background: white;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.07);
        }

        .schedule-edit-title {
            color: #263b60;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .schedule-edit-description {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .schedule-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 25px;
        }

        .schedule-section-title {
            color: #263b60;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .schedule-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .schedule-form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .schedule-form-group label {
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .schedule-form-group input,
        .schedule-form-group select {
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #334155;
            font-size: 14px;
        }

        .schedule-form-group input:focus,
        .schedule-form-group select:focus {
            outline: none;
            border-color: #263b60;
            box-shadow: 0 0 0 3px rgba(38, 59, 96, 0.10);
        }

        .schedule-required {
            color: #dc2626;
        }

        .schedule-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 13px 16px;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .schedule-form-note {
            color: #64748b;
            font-size: 12px;
            margin-top: 20px;
            line-height: 1.6;
        }

        .schedule-subject-hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 2px;
        }

        .schedule-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        .schedule-form-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 22px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .schedule-btn-save {
            background: #263b60;
            color: white;
        }

        .schedule-btn-save:hover {
            background: #1e2f4d;
        }

        .schedule-btn-cancel {
            background: #e2e8f0;
            color: #334155;
        }

        .schedule-btn-cancel:hover {
            background: #cbd5e1;
        }

        @media (max-width: 640px) {
            .schedule-edit-container {
                padding: 20px 12px;
            }

            .schedule-edit-card {
                padding: 20px;
            }

            .schedule-form-section {
                padding: 17px;
            }

            .schedule-form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .schedule-form-actions {
                flex-direction: column-reverse;
            }

            .schedule-form-button {
                width: 100%;
            }
        }
    </style>

    <div class="schedule-edit-container">
        <div class="schedule-edit-card">

            <h1 class="schedule-edit-title">Form Edit Jadwal</h1>

            <p class="schedule-edit-description">
                Perbarui informasi jadwal pelajaran. Pastikan kelas, mata
                pelajaran, guru, dan waktu yang dipilih sudah sesuai.
            </p>

            @if($errors->any())
                <div class="schedule-error">
                    <strong>Perubahan belum dapat disimpan.</strong>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.schedules.update', $schedule->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="schedule-form-section">

                    <h3 class="schedule-section-title">
                        Informasi Jadwal Pelajaran
                    </h3>

                    <div class="schedule-form-grid">

                        {{-- Kelas --}}
                        <div class="schedule-form-group">
                            <label for="class_id">
                                Kelas <span class="schedule-required">*</span>
                            </label>

                            <select name="class_id" id="class_id" required>
                                @foreach($classes as $class)
                                    <option
                                        value="{{ $class->id }}"
                                        data-grade="{{ $class->grade }}"
                                        {{ old('class_id', $schedule->class_id) == $class->id ? 'selected' : '' }}>
                                        {{ $class->class_name }}
                                        (Kelas {{ $class->grade }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Mata Pelajaran --}}
                        <div class="schedule-form-group">
                            <label for="subject_id">
                                Mata Pelajaran <span class="schedule-required">*</span>
                            </label>

                            <select name="subject_id" id="subject_id" required>
                                <option value="">Pilih Mata Pelajaran</option>

                                @foreach($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}"
                                        data-grade="{{ $subject->grade }}"
                                        {{ old('subject_id', $schedule->subject_id) == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="schedule-subject-hint" id="subjectHint">
                                Mata pelajaran akan disesuaikan dengan tingkat kelas.
                            </p>
                        </div>

                        {{-- Guru --}}
                        <div class="schedule-form-group">
                            <label for="teacher_id">
                                Guru <span class="schedule-required">*</span>
                            </label>

                            <select name="teacher_id" id="teacher_id" required>
                                <option value="">Pilih Guru</option>

                                @foreach($teachers as $teacher)
                                    <option
                                        value="{{ $teacher->id }}"
                                        {{ old('teacher_id', $schedule->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Hari --}}
                        <div class="schedule-form-group">
                            <label for="day">
                                Hari <span class="schedule-required">*</span>
                            </label>

                            <select name="day" id="day" required>
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                    <option
                                        value="{{ $day }}"
                                        {{ old('day', $schedule->day) == $day ? 'selected' : '' }}>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jam Mulai --}}
                        <div class="schedule-form-group">
                            <label for="start_time">
                                Jam Mulai <span class="schedule-required">*</span>
                            </label>

                            <input
                                type="time"
                                name="start_time"
                                id="start_time"
                                value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}"
                                required>
                        </div>

                        {{-- Jam Selesai --}}
                        <div class="schedule-form-group">
                            <label for="end_time">
                                Jam Selesai <span class="schedule-required">*</span>
                            </label>

                            <input
                                type="time"
                                name="end_time"
                                id="end_time"
                                value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}"
                                required>
                        </div>

                        {{-- Ruangan --}}
                        <div class="schedule-form-group">
                            <label for="room">Ruangan</label>

                            <input
                                type="text"
                                name="room"
                                id="room"
                                placeholder="Contoh: Ruang X-A"
                                value="{{ old('room', $schedule->room) }}">
                        </div>

                    </div>

                    <p class="schedule-form-note">
                        <span class="schedule-required">*</span> Wajib diisi.
                        Perubahan jadwal akan diperiksa untuk memastikan tidak
                        terjadi bentrok waktu dengan jadwal lainnya.
                    </p>

                </div>

                <div class="schedule-form-actions">
                    <a href="{{ route('admin.schedules.class', [
                        'grade' => $selectedClass->grade,
                        'schoolClass' => $selectedClass->id
                    ]) }}"
                       class="schedule-form-button schedule-btn-cancel">
                        Batal
                    </a>

                    <button type="submit"
                            class="schedule-form-button schedule-btn-save">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const classSelect = document.getElementById('class_id');
            const subjectSelect = document.getElementById('subject_id');
            const subjectHint = document.getElementById('subjectHint');

            if (!classSelect || !subjectSelect) return;

            function filterSubjects() {
                const selectedClass = classSelect.options[classSelect.selectedIndex];
                const selectedGrade = selectedClass
                    ? selectedClass.dataset.grade || ''
                    : '';

                let matchingSubjects = 0;

                Array.from(subjectSelect.options).forEach(option => {
                    if (option.value === '') {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const isMatch = selectedGrade !== ''
                        && option.dataset.grade === selectedGrade;

                    option.hidden = !isMatch;
                    option.disabled = !isMatch;

                    if (isMatch) matchingSubjects++;
                });

                const currentSubject = subjectSelect.options[subjectSelect.selectedIndex];

                if (currentSubject && currentSubject.disabled) {
                    subjectSelect.value = '';
                }

                if (subjectHint) {
                    if (!selectedGrade) {
                        subjectHint.textContent =
                            'Pilih kelas terlebih dahulu.';
                    } else if (matchingSubjects === 0) {
                        subjectHint.textContent =
                            'Belum ada mata pelajaran untuk tingkat kelas ini.';
                    } else {
                        subjectHint.textContent =
                            matchingSubjects + ' mata pelajaran tersedia untuk kelas ' +
                            selectedGrade + '.';
                    }
                }
            }

            classSelect.addEventListener('change', filterSubjects);

            filterSubjects();
        });
    </script>
</x-app-layout>