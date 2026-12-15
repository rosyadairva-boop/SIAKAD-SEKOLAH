<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-[#1E325C]">
                Jadwal {{ $schoolClass->class_name }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pengelolaan jadwal pelajaran rombongan belajar.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Tombol kembali --}}
            <div class="mb-6">
                <a href="{{ route('admin.schedules.grade', ['grade' => $grade]) }}"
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
                    Kembali ke Daftar Kelas
                </a>
            </div>

            {{-- Header utama --}}
            <div class="relative mb-8 overflow-hidden rounded-2xl bg-[#1E325C] p-6 text-white shadow-lg md:p-8">
                <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                            <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-100">
                                {{ $gradeLabel ?? 'Tingkat ' . $grade }}
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold md:text-3xl">
                            Jadwal {{ $schoolClass->class_name }}
                        </h1>

                        <div class="mt-3 flex items-center gap-2 text-sm text-blue-100">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 01 1 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                            Tahun Ajaran {{ $schoolClass->academic_year }}
                        </div>
                    </div>

                    <a href="{{ route('admin.schedules.create', ['class_id' => $schoolClass->id]) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-[#1E325C] shadow-sm transition hover:bg-blue-50">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Jadwal
                    </a>
                </div>

                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-28 right-40 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.5A2 2 0 003.55 21h16.9a2 2 0 001.73-2.5L13.7 3.86a2 2 0 00-3.4 0z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-5 text-red-800 shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 9v4m0 4h.01M10.3 3.86L1.82 18.5A2 2 0 003.55 21h16.9a2 2 0 001.73-2.5L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                        <p class="font-bold">Import Jadwal Gagal</p>
                    </div>

                    <ul class="mt-3 list-inside list-disc space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Ringkasan jadwal --}}
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-[#1E325C]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-7 w-7"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Jadwal Pelajaran
                        </p>
                        <p class="mt-1 text-3xl font-bold text-[#1E325C]">
                            {{ $schedules->count() }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-7 w-7"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Rombongan Belajar
                        </p>
                        <p class="mt-1 text-2xl font-bold text-[#1E325C]">
                            {{ $schoolClass->class_name }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- Pengelolaan Excel --}}
            <div class="mb-9 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 md:px-7">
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
                                      d="M4 5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5z"/>
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8 8h8M8 12h8M8 16h4"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-[#1E325C]">
                                Pengelolaan Data Excel
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Kelola jadwal pelajaran melalui file Microsoft Excel.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2 md:p-7">

                    {{-- Import --}}
                    <div class="flex flex-col rounded-xl border border-slate-200 bg-slate-50 p-5 md:p-6">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#1E325C] text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 16V4m0 0L7 9m5-5l5 5M5 20h14"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800">Import Jadwal</h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Masukkan data dari Excel
                                </p>
                            </div>
                        </div>

                        <p class="mb-5 text-sm leading-relaxed text-slate-600">
                            Gunakan fitur ini untuk memasukkan banyak jadwal sekaligus
                            tanpa perlu menambahkan satu per satu.
                        </p>

                        <form action="{{ route('admin.schedules.import', [
                                'grade' => $grade,
                                'schoolClass' => $schoolClass->id
                            ]) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="mt-auto">

                            @csrf

                            <label for="schedule_file"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Pilih File Excel
                            </label>

                            <input type="file"
                                   id="schedule_file"
                                   name="file"
                                   accept=".xlsx,.xls"
                                   required
                                   class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-[#1E325C] hover:file:bg-blue-100">

                            <p class="mt-2 text-xs text-slate-500">
                                Format XLSX atau XLS. Maksimal ukuran file 5 MB.
                            </p>

                            <button type="submit"
                                    onclick="return confirm('Yakin ingin mengimpor jadwal untuk {{ $schoolClass->class_name }}?')"
                                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-[#1E325C] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#294779]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 16V4m0 0L7 9m5-5l5 5M5 20h14"/>
                                </svg>
                                Import Excel
                            </button>
                        </form>

                        <a href="{{ route('admin.schedules.template', [
                                'grade' => $grade,
                                'schoolClass' => $schoolClass->id
                            ]) }}"
                           class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl border border-[#1E325C] bg-white px-5 py-3 text-sm font-bold text-[#1E325C] transition hover:bg-blue-50">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 4v12m0 0l-5-5m5 5l5-5M5 20h14"/>
                            </svg>
                            Unduh Template Excel
                        </a>
                    </div>

                    {{-- Export --}}
                    <div class="flex flex-col rounded-xl border border-slate-200 bg-slate-50 p-5 md:p-6">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-700 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 4v12m0 0l-5-5m5 5l5-5M5 20h14"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-slate-800">Export Jadwal</h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Unduh data ke format Excel
                                </p>
                            </div>
                        </div>

                        <p class="mb-5 text-sm leading-relaxed text-slate-600">
                            Unduh seluruh jadwal yang tersimpan untuk
                            <span class="font-semibold text-slate-800">{{ $schoolClass->class_name }}</span>.
                            File berisi nama mata pelajaran, guru, hari, waktu, dan ruangan.
                        </p>

                        <div class="mt-auto rounded-xl border border-green-100 bg-green-50 p-4">
                            <p class="text-sm font-semibold text-green-800">
                                Data siap diunduh
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-green-700">
                                File Excel akan dibuat berdasarkan jadwal kelas yang sedang dibuka.
                            </p>
                        </div>

                        <a href="{{ route('admin.schedules.export', [
                                'grade' => $grade,
                                'schoolClass' => $schoolClass->id
                            ]) }}"
                           class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 4v12m0 0l-5-5m5 5l5-5M5 20h14"/>
                            </svg>
                            Export Jadwal ke Excel
                        </a>
                    </div>

                </div>

                {{-- Petunjuk Excel --}}
                <div class="border-t border-slate-100 bg-blue-50/70 px-6 py-5 md:px-7">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#1E325C] shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 18h.01M12 14a4 4 0 10-4-4"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-[#1E325C]">
                                Petunjuk Pengisian Excel
                            </h4>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Isi kolom Mata Pelajaran, Guru, Hari, Waktu, dan Ruangan.
                                Format waktu harus menggunakan
                                <span class="font-semibold">HH:mm - HH:mm</span>,
                                misalnya <span class="font-semibold">07:30 - 09:00</span>.
                                Nama mata pelajaran dan guru harus sesuai dengan data SIAKAD.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daftar jadwal --}}
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">
                        Daftar Jadwal Pelajaran
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Jadwal dikelompokkan berdasarkan hari.
                    </p>
                </div>

                <span class="text-sm font-medium text-slate-500">
                    {{ $schedules->count() }} jadwal tersimpan
                </span>
            </div>

            {{-- Jadwal per hari --}}
            @foreach ($days as $day)

                @php
                    $daySchedules = $schedulesByDay->get($day, collect());
                @endphp

                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    {{-- Header hari --}}
                    <div class="flex items-center justify-between border-b border-slate-100 bg-white px-5 py-4 md:px-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1E325C] text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-[#1E325C]">{{ $day }}</h3>
                                <p class="text-xs text-slate-500">
                                    Jadwal pelajaran
                                </p>
                            </div>
                        </div>

                        <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-[#1E325C]">
                            {{ $daySchedules->count() }} Jadwal
                        </span>
                    </div>

                    {{-- Tabel --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-4 font-bold">No.</th>
                                    <th class="whitespace-nowrap px-5 py-4 font-bold">Waktu</th>
                                    <th class="whitespace-nowrap px-5 py-4 font-bold">Mata Pelajaran</th>
                                    <th class="whitespace-nowrap px-5 py-4 font-bold">Guru</th>
                                    <th class="whitespace-nowrap px-5 py-4 font-bold">Ruangan</th>
                                    <th class="whitespace-nowrap px-5 py-4 text-center font-bold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @forelse ($daySchedules as $schedule)
                                    <tr class="transition hover:bg-slate-50">

                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 font-bold text-[#1E325C]">
                                                {{ substr($schedule->start_time, 0, 5) }}
                                                -
                                                {{ substr($schedule->end_time, 0, 5) }}
                                            </span>
                                        </td>

                                        <td class="min-w-[180px] px-5 py-4">
                                            <p class="font-bold text-slate-800">
                                                {{ $schedule->subject->name ?? '-' }}
                                            </p>
                                        </td>

                                        <td class="min-w-[180px] px-5 py-4 text-slate-600">
                                            {{ $schedule->teacher->name ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700">
                                                {{ $schedule->room ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                                   class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-4 w-4"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="2">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                    </svg>
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini? Seluruh data absensi terkait juga akan terhapus.');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="h-4 w-4"
                                                             fill="none"
                                                             viewBox="0 0 24 24"
                                                             stroke="currentColor"
                                                             stroke-width="2">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-9 text-center">
                                            <p class="font-semibold text-slate-600">
                                                Belum ada jadwal pada hari {{ strtolower($day) }}.
                                            </p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                Jadwal yang ditambahkan akan muncul di sini.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            @endforeach

            {{-- Kondisi seluruh jadwal kosong --}}
            @if ($schedules->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-[#1E325C]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-8 w-8"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1-1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Belum Ada Jadwal Pelajaran
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                        Belum terdapat jadwal pelajaran untuk kelas ini.
                        Silakan tambahkan jadwal secara manual atau gunakan fitur Import Excel.
                    </p>

                    <a href="{{ route('admin.schedules.create', ['class_id' => $schoolClass->id]) }}"
                       class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-[#1E325C] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#294779]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Jadwal Pertama
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>