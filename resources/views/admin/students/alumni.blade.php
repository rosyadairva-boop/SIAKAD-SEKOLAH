{{-- resources/views/admin/students/alumni.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Data Alumni
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-[#1f3057]">
                            Data Alumni
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Pilih tahun kelulusan untuk melihat daftar alumni.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali
                    </a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- TAHUN KELULUSAN --}}
                    @forelse ($years as $year)
                        <a href="{{ route('admin.students.alumni.year', ['year' => $year]) }}"
                           class="rounded-xl border-2 border-blue-100 bg-blue-50/50 p-6 transition hover:border-blue-400 hover:bg-blue-50">

                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#1f3057] text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-7-9v5c0 1.5 3.1 3 7 3s7-1.5 7-3v-5"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-[#1f3057]">
                                Alumni {{ $year }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-600">
                                Lihat daftar alumni tahun {{ $year }}.
                            </p>

                            <span class="mt-5 inline-block text-sm font-bold text-blue-700">
                                Lihat Alumni →
                            </span>
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 p-6">
                            <p class="font-semibold text-slate-700">
                                Belum ada tahun kelulusan.
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Data akan muncul berdasarkan riwayat kelas XII.
                            </p>
                        </div>
                    @endforelse

                    {{-- TAHUN BELUM DITENTUKAN --}}
                    @if ($undeterminedCount > 0)
                        <a href="{{ route('admin.students.alumni.year', ['year' => 'belum-ditentukan']) }}"
                           class="rounded-xl border-2 border-amber-200 bg-amber-50/50 p-6 transition hover:border-amber-400 hover:bg-amber-50">

                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-600 text-white">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 11v5m0-8h.01"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-amber-800">
                                Tahun Belum Ditentukan
                            </h3>

                            <p class="mt-2 text-sm text-slate-600">
                                {{ $undeterminedCount }} alumni belum memiliki riwayat kelas XII.
                            </p>

                            <span class="mt-5 inline-block text-sm font-bold text-amber-700">
                                Lihat Alumni →
                            </span>
                        </a>
                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>