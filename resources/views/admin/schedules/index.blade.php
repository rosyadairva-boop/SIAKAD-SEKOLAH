<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#1E325C]">
            Manajemen Jadwal Pelajaran
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-8">
                    <span class="text-sm font-semibold uppercase tracking-wider text-blue-700">
                        Akademik
                    </span>

                    <h1 class="mt-2 text-2xl font-bold text-[#1E325C]">
                        Data Jadwal Pelajaran
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Pilih tingkat pendidikan untuk melihat dan mengelola jadwal pelajaran setiap rombongan belajar.
                    </p>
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

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                    @foreach ([
                        'X' => 'Kelas 10',
                        'XI' => 'Kelas 11',
                        'XII' => 'Kelas 12',
                    ] as $grade => $label)

                        <a href="{{ route('admin.schedules.grade', ['grade' => $grade]) }}"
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
                                              d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                    </svg>
                                </div>

                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#1E325C]">
                                    Tingkat {{ $grade }}
                                </span>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-gray-800 transition group-hover:text-[#1E325C]">
                                    {{ $label }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-500">
                                    Kelola jadwal pelajaran untuk seluruh rombongan belajar {{ strtolower($label) }}.
                                </p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">
                                <div>
                                    <p class="text-2xl font-bold text-[#1E325C]">
                                        {{ $classCounts[$grade] ?? 0 }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Rombongan belajar
                                    </p>
                                </div>

                                <span class="inline-flex items-center gap-2 rounded-lg bg-[#1E325C] px-4 py-2.5 text-sm font-semibold text-white transition group-hover:bg-[#294779]">
                                    Pilih Kelas
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4 transition group-hover:translate-x-1"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </a>

                    @endforeach

                </div>

            </div>
        </div>
    </div>
</x-app-layout>