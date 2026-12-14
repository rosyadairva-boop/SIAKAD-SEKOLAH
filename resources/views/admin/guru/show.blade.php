<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-[#1E325C] leading-tight">
                Detail Guru
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap profil dan akun guru.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Profil --}}
            <div class="bg-gradient-to-r from-[#1E325C] to-[#304D7D]
                        rounded-2xl shadow-lg overflow-hidden mb-7">

                <div class="p-6 sm:p-8 flex flex-col sm:flex-row
                            sm:items-center gap-5">

                    <div class="w-20 h-20 rounded-2xl bg-white/15
                                border border-white/20 flex items-center
                                justify-center text-white text-3xl font-bold">
                        {{ strtoupper(substr($teacher->name ?? 'G', 0, 1)) }}
                    </div>

                    <div class="flex-1">
                        <p class="text-blue-100 text-sm font-medium mb-1">
                            PROFIL GURU
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold text-white">
                            {{ $teacher->name }}
                        </h1>

                        <p class="text-blue-100 mt-2 text-sm">
                            NIP: {{ $teacher->nip ?? '-' }}
                        </p>
                    </div>

                    <div class="self-start sm:self-center">
                        <span class="inline-flex items-center px-4 py-2
                                     rounded-full bg-white/15 text-white
                                     border border-white/20 text-sm font-semibold">
                            Akun Guru
                        </span>
                    </div>
                </div>
            </div>

            {{-- Informasi Identitas --}}
            <div class="bg-white rounded-2xl shadow-sm
                        border border-gray-200 overflow-hidden mb-7">

                <div class="px-6 py-5 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-[#1E325C]">
                        Informasi Identitas
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Data pribadi dan informasi kontak guru.
                    </p>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Email --}}
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Alamat Email
                        </p>
                        <p class="mt-2 text-base font-semibold text-gray-800 break-all">
                            {{ $teacher->email ?? '-' }}
                        </p>
                    </div>

                    {{-- Telepon --}}
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Nomor Telepon / HP
                        </p>
                        <p class="mt-2 text-base font-semibold text-gray-800">
                            {{ $teacher->phone ?? '-' }}
                        </p>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Jenis Kelamin
                        </p>
                        <p class="mt-2 text-base font-semibold text-gray-800">
                            {{ $teacher->gender ?? '-' }}
                        </p>
                    </div>

                    {{-- Tanggal Terdaftar --}}
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Tanggal Terdaftar
                        </p>
                        <p class="mt-2 text-base font-semibold text-gray-800">
                            {{ $teacher->created_at
                                ? $teacher->created_at->format('d M Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                    {{-- Alamat --}}
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-100 md:col-span-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                            Alamat
                        </p>
                        <p class="mt-2 text-base font-medium text-gray-800 leading-relaxed">
                            {{ $teacher->address ?: 'Belum ada alamat yang dicantumkan.' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Jadwal Mengajar --}}
            <div class="bg-white rounded-2xl shadow-sm
                        border border-gray-200 overflow-hidden mb-7">

                <div class="px-6 py-5 border-b border-gray-200
                            flex flex-col sm:flex-row sm:items-center
                            sm:justify-between gap-2">

                    <div>
                        <h2 class="text-lg font-bold text-[#1E325C]">
                            Jadwal Mengajar
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Daftar jadwal mengajar guru.
                        </p>
                    </div>

                    <span class="inline-flex items-center px-4 py-2
                                 rounded-lg bg-blue-50 text-[#1E325C]
                                 text-sm font-bold">
                        {{ $teacher->schedules->count() }} Jadwal
                    </span>
                </div>

                @if($teacher->schedules->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-[#F1F5FB]">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        No.
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        Hari
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        Waktu
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        Mata Pelajaran
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        Kelas
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs
                                               font-bold text-[#1E325C] uppercase">
                                        Ruangan
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach($teacher->schedules as $schedule)
                                    <tr class="hover:bg-blue-50/50 transition">
                                        <td class="px-5 py-4 text-sm text-gray-600">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-5 py-4 text-sm font-semibold text-gray-800">
                                            {{ $schedule->day ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                            {{ $schedule->start_time
                                                ? substr($schedule->start_time, 0, 5)
                                                : '--:--' }}
                                            -
                                            {{ $schedule->end_time
                                                ? substr($schedule->end_time, 0, 5)
                                                : '--:--' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm font-semibold text-[#1E325C]">
                                            {{ $schedule->subject->name ?? '-' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $schedule->schoolClass->class_name
                                                ?? ($schedule->class ?? '-') }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-600">
                                            {{ $schedule->room ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 mx-auto rounded-full
                                    bg-gray-100 flex items-center justify-center">
                            <span class="text-2xl text-gray-400">📅</span>
                        </div>

                        <h3 class="mt-4 text-base font-bold text-gray-700">
                            Belum Ada Jadwal Mengajar
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Guru ini belum memiliki jadwal mengajar yang terdaftar.
                        </p>
                    </div>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="bg-white rounded-2xl shadow-sm
                        border border-gray-200 p-5 sm:p-6">

                <div class="flex flex-col-reverse sm:flex-row
                            sm:items-center sm:justify-between gap-4">

                    <a href="{{ route('admin.guru.index') }}"
                       class="inline-flex justify-center items-center
                              px-6 py-3 rounded-xl bg-gray-600
                              hover:bg-gray-700 text-white font-bold
                              text-sm transition">
                        ← Kembali ke Data Guru
                    </a>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('admin.guru.edit', $teacher->id) }}"
                           class="inline-flex justify-center items-center
                                  px-6 py-3 rounded-xl bg-amber-400
                                  hover:bg-amber-500 text-amber-950
                                  font-bold text-sm transition">
                            Edit Data Guru
                        </a>

                        <form method="POST"
                              action="{{ route('admin.guru.destroy', $teacher->id) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full inline-flex justify-center
                                           items-center px-6 py-3 rounded-xl
                                           bg-red-600 hover:bg-red-700
                                           text-white font-bold text-sm transition">
                                Hapus Guru
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>