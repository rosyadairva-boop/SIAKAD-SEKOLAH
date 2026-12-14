{{-- resources/views/admin/students/stopped.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-800">
            Data Siswa Berhenti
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
                                Siswa Berhenti
                            </h1>

                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                                Kelola data siswa yang berstatus berhenti dan periksa
                                informasi mereka apabila akan melanjutkan pendidikan kembali.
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

                <div class="flex items-start gap-3 border-b border-slate-100 bg-slate-50 px-6 py-4 sm:px-8">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.6A1.6 1.6 0 003.2 21h17.6a1.6 1.6 0 001.4-2.4L13.7 3.9a2 2 0 00-3.4 0z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-slate-800">
                            Informasi Status Siswa
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Data siswa berhenti tetap tersimpan dalam sistem. Apabila siswa
                            kembali bersekolah, administrator dapat melakukan proses reaktivasi
                            tanpa membuat data siswa baru.
                        </p>
                    </div>
                </div>
            </div>

            {{-- PANDUAN REAKTIVASI --}}
            <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

                <div class="flex items-center gap-3 border-b border-blue-100 bg-blue-50/70 px-6 py-5 sm:px-8">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#1f3057] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-extrabold text-[#1f3057]">
                            Panduan Mengaktifkan Kembali Siswa
                        </h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Perhatikan langkah-langkah berikut sebelum melakukan reaktivasi.
                        </p>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <p class="text-sm leading-relaxed text-slate-600">
                        Siswa berstatus berhenti dapat diaktifkan kembali apabila
                        yang bersangkutan kembali melanjutkan pendidikan di sekolah.
                        Sebelum melakukan reaktivasi, pastikan seluruh informasi berikut
                        telah diperiksa.
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">

                        {{-- LANGKAH 1 --}}
                        <div class="flex gap-4 rounded-xl border border-slate-200 p-5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-base font-extrabold text-blue-800">
                                1
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Periksa Data Siswa
                                </h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    Pastikan siswa yang dipilih merupakan siswa yang benar
                                    dan masih tercatat dalam SIAKAD.
                                </p>
                            </div>
                        </div>

                        {{-- LANGKAH 2 --}}
                        <div class="flex gap-4 rounded-xl border border-slate-200 p-5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-base font-extrabold text-blue-800">
                                2
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Tentukan Kelas Tujuan
                                </h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    Pilih kelas sesuai dengan keputusan sekolah dan kondisi
                                    akademik siswa.
                                </p>
                            </div>
                        </div>

                        {{-- LANGKAH 3 --}}
                        <div class="flex gap-4 rounded-xl border border-slate-200 p-5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-base font-extrabold text-blue-800">
                                3
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Tentukan Tahun Ajaran
                                </h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    Pastikan tahun ajaran sesuai dengan waktu siswa kembali
                                    mengikuti kegiatan pembelajaran.
                                </p>
                            </div>
                        </div>

                        {{-- LANGKAH 4 --}}
                        <div class="flex gap-4 rounded-xl border border-slate-200 p-5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-base font-extrabold text-blue-800">
                                4
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Periksa Riwayat Kelas
                                </h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    Sistem akan memeriksa apakah siswa sudah memiliki
                                    riwayat pada kelas dan tahun ajaran yang dipilih.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- PERINGATAN RIWAYAT --}}
                    <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.6A1.6 1.6 0 003.2 21h17.6a1.6 1.6 0 001.4-2.4L13.7 3.9a2 2 0 00-3.4 0z"/>
                                </svg>
                            </div>

                            <div>
                                <h4 class="font-extrabold text-amber-900">
                                    Mengapa Muncul Pesan Riwayat Sudah Tersedia?
                                </h4>

                                <p class="mt-3 text-sm leading-relaxed text-amber-900">
                                    Apabila muncul pesan
                                    <strong>"Riwayat siswa pada kelas dan tahun ajaran tujuan sudah tersedia"</strong>,
                                    artinya siswa tersebut sudah mempunyai catatan riwayat
                                    pada kelas dan tahun ajaran yang dipilih.
                                </p>

                                <p class="mt-3 text-sm leading-relaxed text-amber-900">
                                    Sistem mencegah pembuatan riwayat yang sama agar tidak
                                    terjadi data ganda. Pesan ini bukan berarti siswa tidak
                                    boleh diaktifkan kembali.
                                </p>

                                <p class="mt-3 text-sm leading-relaxed text-amber-900">
                                    Guru atau administrator perlu memeriksa riwayat siswa
                                    terlebih dahulu dan memastikan kelas serta tahun ajaran
                                    tujuan sudah benar. Jika masih mengalami kendala,
                                    hubungi administrator SIAKAD.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- CATATAN PENTING --}}
                    <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-5 sm:p-6">
                        <h4 class="flex items-center gap-2 font-extrabold text-[#1f3057]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622C17.176 19.29 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Catatan Penting
                        </h4>

                        <ul class="mt-3 space-y-2 text-sm leading-relaxed text-slate-600">
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 font-bold text-blue-700">✓</span>
                                Jangan membuat data siswa baru hanya karena siswa kembali bersekolah.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 font-bold text-blue-700">✓</span>
                                Jangan menghapus riwayat kelas sebelumnya.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 font-bold text-blue-700">✓</span>
                                Pastikan kelas dan tahun ajaran tujuan sesuai dengan keputusan sekolah.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 font-bold text-blue-700">✓</span>
                                Jika ragu, mintalah bantuan administrator sebelum melanjutkan reaktivasi.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- DAFTAR SISWA BERHENTI --}}
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="text-lg font-extrabold text-[#1f3057]">
                            Daftar Siswa Berhenti
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Cari siswa untuk melihat informasi dan riwayat akademiknya.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-800">
                        Status: Berhenti
                    </span>
                </div>

                {{-- PENCARIAN --}}
                <form method="GET"
                      action="{{ route('admin.students.stopped') }}"
                      class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">

                    <label for="search" class="mb-2 block text-sm font-bold text-slate-700">
                        Pencarian Siswa
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M21 21l-4.35-4.35"/>
                            </svg>

                            <input type="text"
                                   id="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Masukkan NIS atau nama siswa..."
                                   class="w-full rounded-xl border-slate-300 py-3 pl-10 pr-4 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#234a7d] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#1c3c66]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor"
                                     stroke-width="2">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M21 21l-4.35-4.35"/>
                                </svg>
                                Cari Siswa
                            </button>

                            @if (request('search'))
                                <a href="{{ route('admin.students.stopped') }}"
                                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                {{-- TABEL SISWA --}}
                <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-[#1f3057] text-white">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-4 text-left font-bold">No</th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left font-bold">NIS</th>
                                    <th class="min-w-[200px] px-5 py-4 text-left font-bold">Nama Siswa</th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left font-bold">Jenis Kelamin</th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left font-bold">Kelas Terakhir</th>
                                    <th class="whitespace-nowrap px-5 py-4 text-center font-bold">Detail</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($students as $student)
                                    <tr class="transition hover:bg-blue-50/50">
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                            {{ $students->firstItem() + $loop->index }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                            {{ $student->nis }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="font-bold text-[#1f3057]">
                                                {{ $student->name }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                            {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                            @if ($student->schoolClass)
                                                <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700">
                                                    {{ $student->schoolClass->grade }}
                                                    - {{ $student->schoolClass->class_name }}
                                                </span>
                                            @else
                                                <span class="text-slate-400">
                                                    Belum tersedia
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            <a href="{{ route('admin.students.show', $student->id) }}"
                                               class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#234a7d] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#1c3c66]">
                                                Lihat Detail
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-4 w-4" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor"
                                                     stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-12 text-center">
                                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                     class="h-7 w-7" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor"
                                                     stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M12 7a4 4 0 11-8 0 4 4 0 018 0zm8 4a4 4 0 10-3-6.87"/>
                                                </svg>
                                            </div>

                                            <h4 class="mt-4 font-bold text-slate-700">
                                                Tidak Ada Data Siswa
                                            </h4>

                                            <p class="mt-1 text-sm text-slate-500">
                                                @if (request('search'))
                                                    Tidak ditemukan siswa yang sesuai dengan pencarian.
                                                @else
                                                    Belum ada siswa yang berstatus berhenti.
                                                @endif
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                @if ($students->hasPages())
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        {{ $students->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>