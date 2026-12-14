{{-- resources/views/admin/students/alumni.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-800">
            Data Alumni
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- HEADER HALAMAN --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="bg-[#1f3057] px-6 py-8 sm:px-8">
                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                        <div>
                            <div class="mb-3 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-blue-100">
                                MANAJEMEN DATA MURID
                            </div>

                            <h1 class="text-2xl font-extrabold text-white sm:text-3xl">
                                Data Alumni
                            </h1>

                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                                Kelola dan lihat data murid yang telah menyelesaikan pendidikan
                                berdasarkan tahun kelulusan.
                            </p>
                        </div>

                        <a href="{{ route('admin.students.index') }}"
                           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali ke Data Murid
                        </a>
                    </div>
                </div>

                {{-- INFORMASI --}}
                <div class="flex items-start gap-3 border-b border-slate-100 bg-slate-50 px-6 py-4 sm:px-8">
                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 11v5m0-8h.01"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-slate-800">
                            Pilih Tahun Kelulusan
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Tekan salah satu kartu tahun untuk melihat daftar nama alumni
                            beserta informasi dan riwayat nilai mereka.
                        </p>
                    </div>
                </div>
            </div>

            {{-- DAFTAR TAHUN ALUMNI --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-extrabold text-[#1f3057]">
                        Daftar Tahun Kelulusan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih tahun yang ingin dilihat.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- TAHUN KELULUSAN --}}
                    @forelse ($years as $year)
                        <a href="{{ route('admin.students.alumni.year', ['year' => $year]) }}"
                           class="group flex min-h-[230px] flex-col rounded-2xl border border-slate-200 bg-white p-6 transition duration-200 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg">

                            <div class="flex items-center justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#1f3057] text-white shadow-sm transition group-hover:bg-blue-800">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-7 w-7" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor"
                                         stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-7-9v5c0 1.5 3.1 3 7 3s7-1.5 7-3v-5"/>
                                    </svg>
                                </div>

                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                                    Alumni
                                </span>
                            </div>

                            <div class="mt-5">
                                <h4 class="text-xl font-extrabold text-[#1f3057]">
                                    Tahun {{ $year }}
                                </h4>

                                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                    Lihat daftar alumni yang lulus pada tahun {{ $year }}.
                                </p>
                            </div>

                            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-5">
                                <span class="text-sm font-bold text-blue-700">
                                    Lihat Daftar Alumni
                                </span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5 text-blue-700 transition group-hover:translate-x-1"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-7 w-7" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>
                                </svg>
                            </div>

                            <h4 class="mt-4 text-base font-bold text-slate-800">
                                Belum Ada Tahun Kelulusan
                            </h4>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                                Data alumni akan ditampilkan berdasarkan riwayat murid
                                yang telah mencapai kelas XII.
                            </p>
                        </div>
                    @endforelse

                    {{-- TAHUN BELUM DITENTUKAN --}}
                    @if ($undeterminedCount > 0)
                        <a href="{{ route('admin.students.alumni.year', ['year' => 'belum-ditentukan']) }}"
                           class="group flex min-h-[230px] flex-col rounded-2xl border border-amber-200 bg-amber-50/40 p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg">

                            <div class="flex items-center justify-between">
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-600 text-white shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-7 w-7" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor"
                                         stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 11v5m0-8h.01"/>
                                    </svg>
                                </div>

                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                                    Perlu Diperiksa
                                </span>
                            </div>

                            <div class="mt-5">
                                <h4 class="text-xl font-extrabold text-amber-900">
                                    Tahun Belum Ditentukan
                                </h4>

                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    Terdapat {{ $undeterminedCount }} alumni yang belum
                                    memiliki riwayat kelas XII.
                                </p>
                            </div>

                            <div class="mt-auto flex items-center justify-between border-t border-amber-200 pt-5">
                                <span class="text-sm font-bold text-amber-800">
                                    Periksa Data Alumni
                                </span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5 text-amber-800 transition group-hover:translate-x-1"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>