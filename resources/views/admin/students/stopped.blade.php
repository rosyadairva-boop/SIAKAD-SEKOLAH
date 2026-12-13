{{-- resources/views/admin/students/stopped.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Daftar Siswa Berhenti
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-blue-700">
                            Data Siswa
                        </p>

                        <h1 class="mt-1 text-2xl font-extrabold text-[#1f3057]">
                            Siswa Berhenti
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Daftar siswa yang berstatus berhenti dan dapat diaktifkan kembali.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.index') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali ke Data Murid
                    </a>
                </div>

                {{-- PANDUAN REAKTIVASI --}}
                <div class="mt-7 rounded-xl border border-blue-200 bg-blue-50 p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-[#1f3057]">
                                Panduan Mengaktifkan Kembali Siswa
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                Siswa berstatus berhenti dapat diaktifkan kembali apabila
                                yang bersangkutan kembali melanjutkan pendidikan di sekolah.
                                Sebelum melakukan reaktivasi, perhatikan ketentuan berikut:
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-700">
                        <div class="flex items-start gap-2">
                            <span class="font-bold text-blue-700">1.</span>
                            <p>
                                <strong>Periksa data siswa.</strong>
                                Pastikan siswa yang dipilih merupakan siswa yang benar
                                dan masih tercatat dalam SIAKAD.
                            </p>
                        </div>

                        <div class="flex items-start gap-2">
                            <span class="font-bold text-blue-700">2.</span>
                            <p>
                                <strong>Tentukan kelas tujuan.</strong>
                                Pilih kelas sesuai dengan keputusan sekolah dan kondisi
                                akademik siswa.
                            </p>
                        </div>

                        <div class="flex items-start gap-2">
                            <span class="font-bold text-blue-700">3.</span>
                            <p>
                                <strong>Tentukan tahun ajaran tujuan.</strong>
                                Pastikan tahun ajaran sesuai dengan waktu siswa kembali
                                mengikuti kegiatan pembelajaran.
                            </p>
                        </div>

                        <div class="flex items-start gap-2">
                            <span class="font-bold text-blue-700">4.</span>
                            <p>
                                <strong>Periksa riwayat kelas siswa.</strong>
                                Sistem akan memeriksa apakah siswa sudah memiliki
                                riwayat pada kelas dan tahun ajaran yang dipilih.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <h4 class="font-bold text-amber-800">
                            Mengapa muncul pesan riwayat sudah tersedia?
                        </h4>

                        <p class="mt-2 text-sm leading-relaxed text-amber-900">
                            Apabila muncul pesan
                            <strong>"Riwayat siswa pada kelas dan tahun ajaran tujuan sudah tersedia"</strong>,
                            artinya siswa tersebut sudah mempunyai catatan riwayat
                            pada kelas dan tahun ajaran yang dipilih.
                        </p>

                        <p class="mt-2 text-sm leading-relaxed text-amber-900">
                            Sistem mencegah pembuatan riwayat yang sama agar tidak
                            terjadi data ganda. Pesan ini bukan berarti siswa tidak
                            boleh diaktifkan kembali.
                        </p>

                        <p class="mt-2 text-sm leading-relaxed text-amber-900">
                            Guru atau administrator perlu memeriksa riwayat siswa
                            terlebih dahulu dan memastikan kelas serta tahun ajaran
                            tujuan sudah benar. Jika masih mengalami kendala,
                            hubungi administrator SIAKAD.
                        </p>
                    </div>

                    <div class="mt-4 rounded-lg bg-white p-4">
                        <p class="text-sm font-semibold text-[#1f3057]">
                            Catatan penting:
                        </p>
                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-slate-600">
                            <li>Jangan membuat data siswa baru hanya karena siswa kembali bersekolah.</li>
                            <li>Jangan menghapus riwayat kelas sebelumnya.</li>
                            <li>Pastikan kelas dan tahun ajaran tujuan sesuai dengan keputusan sekolah.</li>
                            <li>Jika ragu, mintalah bantuan administrator sebelum melanjutkan reaktivasi.</li>
                        </ul>
                    </div>
                </div>
                {{-- AKHIR PANDUAN REAKTIVASI --}}

                <form method="GET"
                      action="{{ route('admin.students.stopped') }}"
                      class="mt-7 flex flex-wrap gap-3">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari NIS atau nama siswa..."
                           class="w-full max-w-md rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                    <button type="submit"
                            class="rounded-lg bg-[#234a7d] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1c3c66]">
                        Cari
                    </button>

                    @if (request('search'))
                        <a href="{{ route('admin.students.stopped') }}"
                           class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#1f3258] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left">No</th>
                                <th class="px-5 py-4 text-left">NIS</th>
                                <th class="px-5 py-4 text-left">Nama Siswa</th>
                                <th class="px-5 py-4 text-left">Jenis Kelamin</th>
                                <th class="px-5 py-4 text-left">Kelas Terakhir</th>
                                <th class="px-5 py-4 text-left">Detail</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                            @forelse ($students as $student)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $students->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $student->nis }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-[#1f3057]">
                                        {{ $student->name }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        @if ($student->schoolClass)
                                            {{ $student->schoolClass->grade }}
                                            - {{ $student->schoolClass->class_name }}
                                        @else
                                            Belum tersedia
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <a href="{{ route('admin.students.show', $student->id) }}"
                                           class="font-semibold text-blue-700 hover:underline">
                                            Lihat Detail →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                        Tidak ada siswa berstatus berhenti.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $students->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>