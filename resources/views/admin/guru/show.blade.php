<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Akun Guru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">

                {{-- Header --}}
                <div class="pb-6 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-[#1E325C]">
                        Detail Informasi Guru
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi lengkap identitas dan akun guru dalam sistem akademik.
                    </p>
                </div>

                {{-- Informasi Detail Guru --}}
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Nama Lengkap --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Nama Lengkap
                        </span>

                        <span class="mt-2 block text-lg font-bold text-[#1E325C]">
                            {{ $teacher->name }}
                        </span>
                    </div>

                    {{-- NIP --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            NIP
                        </span>

                        <span class="mt-2 inline-block bg-blue-100 text-[#1E325C] font-semibold px-4 py-2 rounded text-base">
                            {{ $teacher->nip ?? '-' }}
                        </span>
                    </div>

                    {{-- Email --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Alamat Email
                        </span>

                        <span class="mt-2 block text-base font-medium text-gray-800">
                            {{ $teacher->email }}
                        </span>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            No. Telepon / HP
                        </span>

                        <span class="mt-2 block text-base font-medium text-gray-800">
                            {{ $teacher->phone ?? '-' }}
                        </span>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Jenis Kelamin
                        </span>

                        <span class="mt-2 block text-base font-medium text-gray-800">
                            {{ $teacher->gender ?? '-' }}
                        </span>
                    </div>

                    {{-- Tanggal Terdaftar --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Tanggal Terdaftar
                        </span>

                        <span class="mt-2 block text-base font-medium text-gray-800">
                            {{ $teacher->created_at ? $teacher->created_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </div>

                    {{-- Alamat --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 md:col-span-2">
                        <span class="block text-sm font-semibold uppercase tracking-wider text-gray-400">
                            Alamat
                        </span>

                        <span class="mt-2 block text-base font-medium text-gray-800">
                            {{ $teacher->address ?? '-' }}
                        </span>
                    </div>

                </div>

                {{-- Daftar Jadwal Mengajar --}}
                @if(isset($teacher->schedules) && $teacher->schedules->count() > 0)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h2 class="text-lg font-bold text-[#1E325C] mb-4">
                            Jadwal Mengajar
                        </h2>

                        <div class="overflow-x-auto border border-gray-200 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                                <thead class="bg-[#1E325C] text-white">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold w-14">No</th>
                                        <th class="px-4 py-3 font-semibold">Hari</th>
                                        <th class="px-4 py-3 font-semibold">Waktu</th>
                                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                                        <th class="px-4 py-3 font-semibold">Kelas</th>
                                        <th class="px-4 py-3 font-semibold">Ruangan</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach($teacher->schedules as $schedule)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-gray-700">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->day ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                            </td>
                                            <td class="px-4 py-3 font-semibold text-[#1E325C]">
                                                {{ $schedule->subject->name ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->schoolClass->class_name ?? ($schedule->class ?? '-') }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->room ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Tombol Navigasi dan Aksi di Bagian Bawah --}}
                <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center gap-3">
                    {{-- Tombol Kembali (Kiri) --}}
                    <a href="{{ route('admin.guru.index') }}"
                       class="inline-flex justify-center items-center px-5 py-2.5 bg-[#6b7280] hover:bg-[#4b5563] text-white font-bold text-[13px] rounded-[7px] transition">
                        Kembali
                    </a>

                    {{-- Kelompok Tombol Edit & Hapus (Kanan) --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('admin.guru.edit', $teacher->id) }}"
                           class="inline-flex justify-center items-center px-5 py-2.5 bg-[#facc15] hover:bg-[#eab308] text-[#713f12] font-bold text-[13px] rounded-[7px] transition">
                            Edit Data
                        </a>

                        {{-- Tombol Hapus --}}
                        <form method="POST"
                              action="{{ route('admin.guru.destroy', $teacher->id) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');"
                              class="form-hapus-guru m-0">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full inline-flex justify-center items-center px-5 py-2.5 bg-[#ef4444] hover:bg-[#dc2626] text-white font-bold text-[13px] rounded-[7px] transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
