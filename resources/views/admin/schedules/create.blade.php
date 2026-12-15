<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-[#1E325C]">
                Tambah Jadwal Pelajaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan jadwal pelajaran untuk rombongan belajar.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Tombol kembali --}}
            <div class="mb-6">
                <a href="{{ $selectedClass
                    ? route('admin.schedules.class', [
                        'grade' => $selectedClass->grade,
                        'schoolClass' => $selectedClass->id
                    ])
                    : route('admin.schedules.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#1E325C] hover:bg-blue-50 hover:text-[#1E325C]">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>

            {{-- Header halaman --}}
            <div class="relative mb-7 overflow-hidden rounded-2xl bg-[#1E325C] p-6 text-white shadow-lg md:p-8">
                <div class="relative z-10">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-blue-100">
                            Manajemen Jadwal
                        </span>
                    </div>

                    <h1 class="text-2xl font-bold md:text-3xl">
                        Form Tambah Jadwal
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-blue-100 md:text-base">
                        Lengkapi informasi kelas, mata pelajaran, guru pengajar,
                        hari, waktu, dan ruangan untuk menambahkan jadwal pelajaran.
                    </p>

                    @if($selectedClass)
                        <div class="mt-5 inline-flex flex-wrap items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-3">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5 text-blue-200"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>

                            <span class="text-sm text-blue-100">
                                Kelas yang dipilih:
                            </span>

                            <span class="text-sm font-bold text-white">
                                {{ $selectedClass->class_name }}
                                (Tingkat {{ $selectedClass->grade }})
                            </span>
                        </div>
                    @endif
                </div>

                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-28 right-40 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
            </div>

            {{-- Pesan kesalahan --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-red-800 shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5 shrink-0"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.5A2 2 0 003.55 21h16.9a2 2 0 001.73-2.5L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>

                        <p class="font-bold">
                            Jadwal Belum Dapat Disimpan
                        </p>
                    </div>

                    <ul class="mt-3 list-inside list-disc space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form utama --}}
            <form action="{{ route('admin.schedules.store') }}"
                  method="POST"
                  id="scheduleForm">

                @csrf

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    {{-- Judul form --}}
                    <div class="border-b border-slate-100 px-6 py-5 md:px-8">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-[#1E325C]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1-1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-[#1E325C]">
                                    Informasi Jadwal Pelajaran
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Isi seluruh informasi yang diperlukan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8 p-6 md:p-8">

                        {{-- Bagian 1: Informasi akademik --}}
                        <section>
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1E325C] text-sm font-bold text-white">
                                    1
                                </span>

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Informasi Akademik
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Tentukan kelas, mata pelajaran, dan guru pengajar.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Kelas --}}
                                <div>
                                    <label for="class_id"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Kelas <span class="text-red-500">*</span>
                                    </label>

                                    @if($selectedClass)
                                        <input type="text"
                                               value="{{ $selectedClass->class_name }} (Tingkat {{ $selectedClass->grade }})"
                                               readonly
                                               class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-600">

                                        <input type="hidden"
                                               name="class_id"
                                               id="class_id"
                                               data-grade="{{ $selectedClass->grade }}"
                                               value="{{ $selectedClass->id }}">
                                    @else
                                        <select name="class_id"
                                                id="class_id"
                                                required
                                                data-placeholder="-- Pilih Kelas --"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                            <option value="">-- Pilih Kelas --</option>

                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}"
                                                        data-grade="{{ $class->grade }}"
                                                    {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->class_name }}
                                                    (Tingkat {{ $class->grade }})
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>

                                {{-- Mata Pelajaran --}}
                                <div>
                                    <label for="subject_id"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Mata Pelajaran <span class="text-red-500">*</span>
                                    </label>

                                    <select name="subject_id"
                                            id="subject_id"
                                            required
                                            data-old="{{ old('subject_id') }}"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                        <option value="">-- Pilih Mata Pelajaran --</option>

                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}"
                                                    data-grade="{{ $subject->grade }}"
                                                {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <p id="subjectHint"
                                       class="mt-2 text-xs text-slate-500">
                                        Pilih kelas terlebih dahulu untuk menampilkan mata pelajaran yang sesuai.
                                    </p>
                                </div>

                                {{-- Guru --}}
                                <div>
                                    <label for="teacher_id"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Guru Pengajar <span class="text-red-500">*</span>
                                    </label>

                                    <select name="teacher_id"
                                            id="teacher_id"
                                            required
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                        <option value="">-- Pilih Guru --</option>

                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}"
                                                {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </section>

                        <div class="border-t border-slate-100"></div>

                        {{-- Bagian 2: Waktu --}}
                        <section>
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1E325C] text-sm font-bold text-white">
                                    2
                                </span>

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Hari dan Waktu Pelaksanaan
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Tentukan hari serta jam berlangsungnya pelajaran.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Hari --}}
                                <div>
                                    <label for="day"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Hari <span class="text-red-500">*</span>
                                    </label>

                                    <select name="day"
                                            id="day"
                                            required
                                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                        <option value="">-- Pilih Hari --</option>

                                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                                            <option value="{{ $day }}"
                                                {{ old('day') == $day ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Jam Mulai --}}
                                <div>
                                    <label for="start_time"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Jam Mulai <span class="text-red-500">*</span>
                                    </label>

                                    <input type="time"
                                           name="start_time"
                                           id="start_time"
                                           value="{{ old('start_time') }}"
                                           required
                                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                </div>

                                {{-- Jam Selesai --}}
                                <div>
                                    <label for="end_time"
                                           class="mb-2 block text-sm font-semibold text-slate-700">
                                        Jam Selesai <span class="text-red-500">*</span>
                                    </label>

                                    <input type="time"
                                           name="end_time"
                                           id="end_time"
                                           value="{{ old('end_time') }}"
                                           required
                                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">
                                </div>

                            </div>

                            <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-4">
                                <div class="flex items-start gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="mt-0.5 h-5 w-5 shrink-0 text-[#1E325C]"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 18h.01M12 14a4 4 0 10-4-4"/>
                                        <circle cx="12" cy="12" r="9"/>
                                    </svg>

                                    <p class="text-xs leading-relaxed text-slate-600">
                                        Pastikan jam selesai lebih besar daripada jam mulai.
                                        Periksa juga agar jadwal tidak bertabrakan dengan jadwal
                                        kelas maupun guru yang bersangkutan.
                                    </p>
                                </div>
                            </div>
                        </section>

                        <div class="border-t border-slate-100"></div>

                        {{-- Bagian 3: Ruangan --}}
                        <section>
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1E325C] text-sm font-bold text-white">
                                    3
                                </span>

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Informasi Ruangan
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Tentukan lokasi pelaksanaan pembelajaran.
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="room"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Ruangan
                                </label>

                                <input type="text"
                                       name="room"
                                       id="room"
                                       value="{{ old('room') }}"
                                       placeholder="Contoh: Ruang X-A atau Laboratorium Fisika"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#1E325C] focus:ring-2 focus:ring-blue-100">

                                <p class="mt-2 text-xs text-slate-500">
                                    Isi nama atau nomor ruangan tempat pembelajaran berlangsung.
                                </p>
                            </div>
                        </section>

                    </div>

                    {{-- Footer form --}}
                    <div class="border-t border-slate-100 bg-slate-50 px-6 py-5 md:px-8">
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs text-slate-500">
                                <span class="font-bold text-red-500">*</span>
                                Wajib diisi.
                            </p>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                                <a href="{{ $selectedClass
                                    ? route('admin.schedules.class', [
                                        'grade' => $selectedClass->grade,
                                        'schoolClass' => $selectedClass->id
                                    ])
                                    : route('admin.schedules.index') }}"
                                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                                    Batal
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-7 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-300 focus:ring-offset-2">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Jadwal
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Filter mata pelajaran berdasarkan tingkat kelas --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const classInput = document.getElementById('class_id');
            const subjectSelect = document.getElementById('subject_id');
            const subjectHint = document.getElementById('subjectHint');

            if (!classInput || !subjectSelect) return;

            function filterSubjects() {
                let selectedGrade = '';

                if (classInput.tagName === 'SELECT') {
                    const selectedClassOption =
                        classInput.options[classInput.selectedIndex];

                    selectedGrade = selectedClassOption
                        ? selectedClassOption.dataset.grade || ''
                        : '';
                } else {
                    selectedGrade = classInput.dataset.grade || '';
                }

                const previousSubject = subjectSelect.value;
                let matchingSubjects = 0;

                Array.from(subjectSelect.options).forEach(option => {
                    if (option.value === '') {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const isMatch =
                        selectedGrade !== '' &&
                        option.dataset.grade === selectedGrade;

                    option.hidden = !isMatch;
                    option.disabled = !isMatch;

                    if (isMatch) matchingSubjects++;
                });

                if (previousSubject) {
                    const selectedOption = Array.from(subjectSelect.options)
                        .find(option => option.value === previousSubject);

                    if (!selectedOption || selectedOption.disabled) {
                        subjectSelect.value = '';
                    }
                }

                if (subjectHint) {
                    if (!selectedGrade) {
                        subjectHint.textContent =
                            'Pilih kelas terlebih dahulu untuk menampilkan mata pelajaran yang sesuai.';
                    } else if (matchingSubjects === 0) {
                        subjectHint.textContent =
                            'Belum ada mata pelajaran untuk tingkat kelas ini.';
                    } else {
                        subjectHint.textContent =
                            matchingSubjects + ' mata pelajaran tersedia untuk tingkat ' + selectedGrade + '.';
                    }
                }
            }

            filterSubjects();

            if (classInput.tagName === 'SELECT') {
                classInput.addEventListener('change', filterSubjects);
            }
        });
    </script>
</x-app-layout>