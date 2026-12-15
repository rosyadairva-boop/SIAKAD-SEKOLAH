<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#1E325C]">
            Jadwal Pelajaran {{ $gradeLabel }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-8">
                    <a href="{{ route('admin.schedules.index') }}"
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
                        Kembali ke Data Jadwal
                    </a>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <span class="text-sm font-semibold uppercase tracking-wider text-blue-700">
                                Tingkat {{ $grade }}
                            </span>

                            <h1 class="mt-2 text-2xl font-bold text-[#1E325C]">
                                Rombongan Belajar {{ $gradeLabel }}
                            </h1>

                            <p class="mt-2 text-sm text-gray-500">
                                Pilih rombongan belajar untuk melihat jadwal pelajaran secara terperinci.
                            </p>
                        </div>

                        <div class="rounded-xl bg-blue-50 px-5 py-3">
                            <p class="text-2xl font-bold text-[#1E325C]">
                                {{ $classes->count() }}
                            </p>
                            <p class="text-xs font-medium text-gray-500">
                                Total Rombongan Belajar
                            </p>
                        </div>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    @forelse ($classes as $class)

                        <a href="{{ route('admin.schedules.class', [
                                'grade' => $grade,
                                'schoolClass' => $class->id
                            ]) }}"
                           class="group rounded-2xl border border-gray-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-[#1E325C] hover:shadow-lg">

                            <div class="flex items-center justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#1E325C] text-white transition group-hover:bg-[#294779]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-7 w-7"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                </div>

                                <span class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                    {{ $class->schedules_count }} Jadwal
                                </span>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-gray-800 transition group-hover:text-[#1E325C]">
                                    {{ $class->class_name }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $gradeLabel }} · Tahun Ajaran {{ $class->academic_year }}
                                </p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span class="text-sm font-semibold text-[#1E325C]">
                                    Lihat Jadwal Kelas
                                </span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5 text-[#1E325C] transition group-hover:translate-x-1"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>

                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-[#1E325C]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-8 w-8"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-lg font-bold text-gray-800">
                                Belum Ada Rombongan Belajar
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Data kelas untuk {{ $gradeLabel }} belum tersedia.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>
        </div>
    </div>
</x-app-layout>