<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#1E325C]">
            Jadwal {{ $schoolClass->class_name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-7">
                    <a href="{{ route('admin.schedules.grade', ['grade' => $grade]) }}"
                       class="mb-5 inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:border-[#1E325C] hover:bg-blue-50 hover:text-[#1E325C]">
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

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <span class="text-sm font-semibold uppercase tracking-wider text-blue-700">
                                {{ $gradeLabel ?? 'Tingkat ' . $grade }}
                            </span>

                            <h1 class="mt-2 text-2xl font-bold text-[#1E325C]">
                                Jadwal {{ $schoolClass->class_name }}
                            </h1>

                            <p class="mt-2 text-sm text-gray-500">
                                Tahun Ajaran {{ $schoolClass->academic_year }}
                            </p>
                        </div>

                        <a href="{{ route('admin.schedules.create', ['class_id' => $schoolClass->id]) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800">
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
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-bold">Import jadwal gagal:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Pengelolaan Excel --}}
                <div class="mb-8 rounded-2xl border border-gray-200 bg-gray-50 p-5 md:p-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-[#1E325C]">
                            Pengelolaan Data Excel
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Import atau export jadwal khusus {{ $schoolClass->class_name }}.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                        {{-- Import --}}
                        <div class="rounded-xl border border-gray-200 bg-white p-5">
                            <div class="mb-4 flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-[#1E325C]">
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
                                    <h4 class="font-bold text-gray-800">Import Jadwal</h4>
                                    <p class="text-xs text-gray-500">Unggah data dari Excel</p>
                                </div>
                            </div>

                            <form action="{{ route('admin.schedules.import', [
                                    'grade' => $grade,
                                    'schoolClass' => $schoolClass->id
                                ]) }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Pilih File Excel
                                </label>

                                <input type="file"
                                       name="file"
                                       accept=".xlsx,.xls"
                                       required
                                       class="w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-3 file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:font-semibold file:text-[#1E325C]">

                                <p class="mt-2 text-xs text-gray-500">
                                    XLSX atau XLS, maksimal 5 MB.
                                </p>

                                <button type="submit"
                                        onclick="return confirm('Yakin ingin mengimpor jadwal untuk {{ $schoolClass->class_name }}?')"
                                        class="mt-4 w-full rounded-lg bg-[#1E325C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#294779]">
                                    Import Excel
                                </button>
                            </form>

                            <a href="{{ route('admin.schedules.template', [
                                    'grade' => $grade,
                                    'schoolClass' => $schoolClass->id
                                ]) }}"
                               class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#1E325C] hover:underline">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4 w-4"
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
                        <div class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5">
                            <div>
                                <div class="mb-4 flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-green-700">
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
                                        <h4 class="font-bold text-gray-800">Export Jadwal</h4>
                                        <p class="text-xs text-gray-500">Unduh jadwal dalam format Excel</p>
                                    </div>
                                </div>

                                <p class="text-sm leading-relaxed text-gray-500">
                                    Unduh seluruh jadwal yang tersimpan untuk {{ $schoolClass->class_name }} beserta nama mata pelajaran, guru, hari, waktu, dan ruangan.
                                </p>
                            </div>

                            <a href="{{ route('admin.schedules.export', [
                                    'grade' => $grade,
                                    'schoolClass' => $schoolClass->id
                                ]) }}"
                               class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-green-700 bg-white px-5 py-3 text-sm font-semibold text-green-700 transition hover:bg-green-50">
                                Export Excel
                            </a>
                        </div>

                    </div>

                    <div class="mt-5 rounded-lg border border-blue-100 bg-blue-50 p-4">
                        <p class="text-sm font-semibold text-[#1E325C]">
                            Petunjuk pengisian Excel
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600">
                            Isi kolom Mata Pelajaran, Guru, Hari, Waktu, dan Ruangan. Format waktu harus berupa HH:mm - HH:mm, misalnya 07:30 - 09:00. Nama mata pelajaran dan guru harus sesuai dengan data SIAKAD.
                        </p>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                        <p class="text-sm font-medium text-gray-600">Jumlah Jadwal</p>
                        <p class="mt-2 text-3xl font-bold text-[#1E325C]">
                            {{ $schedules->count() }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                        <p class="text-sm font-medium text-gray-600">Rombongan Belajar</p>
                        <p class="mt-2 text-xl font-bold text-[#1E325C]">
                            {{ $schoolClass->class_name }}
                        </p>
                    </div>
                </div>

                {{-- Jadwal per hari --}}
                @foreach ($days as $day)

                    @php
                        $daySchedules = $schedulesByDay->get($day, collect());
                    @endphp

                    <div class="mb-7 overflow-hidden rounded-xl border border-gray-200">
                        <div class="flex items-center justify-between bg-[#1E325C] px-5 py-4">
                            <h3 class="font-bold text-white">{{ $day }}</h3>
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white">
                                {{ $daySchedules->count() }} Jadwal
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-700">
                                    <tr>
                                        <th class="px-5 py-4 font-semibold">No.</th>
                                        <th class="px-5 py-4 font-semibold">Waktu</th>
                                        <th class="px-5 py-4 font-semibold">Mata Pelajaran</th>
                                        <th class="px-5 py-4 font-semibold">Guru</th>
                                        <th class="px-5 py-4 font-semibold">Ruangan</th>
                                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($daySchedules as $schedule)
                                        <tr class="transition hover:bg-gray-50">
                                            <td class="px-5 py-4 text-gray-600">
                                                {{ $loop->iteration }}
                                            </td>

                                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#1E325C]">
                                                {{ substr($schedule->start_time, 0, 5) }}
                                                -
                                                {{ substr($schedule->end_time, 0, 5) }}
                                            </td>

                                            <td class="px-5 py-4 font-semibold text-gray-800">
                                                {{ $schedule->subject->name ?? '-' }}
                                            </td>

                                            <td class="px-5 py-4 text-gray-600">
                                                {{ $schedule->teacher->name ?? '-' }}
                                            </td>

                                            <td class="px-5 py-4 text-gray-600">
                                                {{ $schedule->room ?? '-' }}
                                            </td>

                                            <td class="px-5 py-4">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                                       class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini? Seluruh data absensi terkait juga akan terhapus.');">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                                Belum ada jadwal pelajaran pada hari {{ strtolower($day) }}.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @endforeach

                @if ($schedules->isEmpty())
                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 px-5 py-10 text-center">
                        <h3 class="font-bold text-gray-700">
                            Belum Ada Jadwal Pelajaran
                        </h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Silakan tambahkan jadwal secara manual atau gunakan fitur Import Excel.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>