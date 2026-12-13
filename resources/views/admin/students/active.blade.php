{{-- resources/views/admin/students/active.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Siswa Aktif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-[#1f3057]">
                            Siswa Aktif
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Pilih tahun angkatan untuk melihat daftar siswa.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali
                    </a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($years as $year)
                        <a href="{{ route('admin.students.active.year', ['year' => str_replace('/', '-', $year)]) }}"
                           class="rounded-xl border-2 border-blue-100 bg-blue-50/50 p-6 transition hover:border-blue-400 hover:bg-blue-50">

                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-700 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-[#1f3057]">
                                Angkatan {{ $year }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-600">
                                Lihat daftar siswa pada tahun ajaran {{ $year }}.
                            </p>

                            <span class="mt-5 inline-block text-sm font-bold text-blue-700">
                                Lihat Siswa →
                            </span>
                        </a>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-10 text-center">
                            <p class="font-semibold text-slate-700">
                                Belum ada data siswa aktif.
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Angkatan akan muncul setelah riwayat kelas siswa tersedia.
                            </p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>