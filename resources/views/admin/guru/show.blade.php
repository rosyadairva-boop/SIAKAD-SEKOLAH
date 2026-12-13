
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Akun Guru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8">

                {{-- Header dan Tombol Aksi --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-gray-200">

                    <div>
                        <h1 class="text-2xl font-bold text-[#1E325C]">
                            Detail Informasi Guru
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi lengkap identitas dan akun guru dalam sistem akademik.
                        </p>
                    </div>

                    {{-- Tombol Navigasi dan Aksi --}}
                    <div class="flex flex-wrap items-center gap-2.5">

                        {{-- Tombol Kembali --}}
                        <a href="{{ route('admin.guru.index') }}"
                           class="bg-[#6B7280] hover:bg-[#4B5563] text-white font-medium text-sm px-5 py-3 rounded-lg transition">

                            Kembali

                        </a>

                        {{-- Tombol Edit --}}
                        <a href="{{ route('admin.guru.edit', $teacher->id) }}"
                           class="bg-[#EAB308] hover:bg-[#CA8A04] text-white font-medium text-sm px-5 py-3 rounded-lg transition">

                            Edit Data

                        </a>

                        {{-- Tombol Hapus --}}
                        <form method="POST"
                              action="{{ route('admin.guru.destroy', $teacher->id) }}"
                              class="form-hapus-guru">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white font-medium text-sm px-5 py-3 rounded-lg transition">

                                Hapus

                            </button>

                        </form>

                    </div>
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
                                        <th class="px-4 py-3 font-semibold w-14">
                                            No
                                        </th>

                                        <th class="px-4 py-3 font-semibold">
                                            Hari
                                        </th>

                                        <th class="px-4 py-3 font-semibold">
                                            Waktu
                                        </th>

                                        <th class="px-4 py-3 font-semibold">
                                            Mata Pelajaran
                                        </th>

                                        <th class="px-4 py-3 font-semibold">
                                            Kelas
                                        </th>

                                        <th class="px-4 py-3 font-semibold">
                                            Ruangan
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 bg-white">

                                    @foreach($teacher->schedules as $schedule)

                                        <tr class="hover:bg-gray-50">

                                            <td class="px-4 py-3 text-gray-700">
                                                {{ $loop->iteration }}
                                            </td>

                                            <td class="px-4 py-3 font-medium text-gray-800">
                                                {{ $schedule->day }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->start_time }} - {{ $schedule->end_time }}
                                            </td>

                                            <td class="px-4 py-3 font-semibold text-[#1E325C]">
                                                {{ $schedule->subject->name ?? '-' }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->class }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $schedule->room }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>
                    </div>

                @endif

            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('submit', async function (event) {

        const form = event.target.closest('.form-hapus-guru');

        if (!form) return;

        event.preventDefault();

        // Mencegah proses berulang
        if (form.dataset.processing === 'true') return;

        // Popup konfirmasi
        const hasil = await Swal.fire({

            title: 'Hapus Akun Guru?',

            text: 'Apakah kamu yakin ingin menghapus akun guru ini? Data yang dihapus tidak dapat dikembalikan.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus Akun',

            cancelButtonText: 'Batal',

            confirmButtonColor: '#16a34a',

            cancelButtonColor: '#94a3b8',

            reverseButtons: true,

            focusCancel: true,

            // Loading muncul pada tombol konfirmasi
            showLoaderOnConfirm: true,

            // Popup tidak bisa ditutup ketika loading
            allowOutsideClick: () => !Swal.isLoading(),

            allowEscapeKey: () => !Swal.isLoading(),

            // Proses penghapusan
            preConfirm: async () => {

                try {

                    const response = await fetch(form.action, {

                        method: 'POST',

                        body: new FormData(form),

                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }

                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(
                            data.message || 'Gagal menghapus akun guru.'
                        );
                    }

                    return data;

                } catch (error) {

                    Swal.showValidationMessage(error.message);

                    return false;

                }

            }

        });

        // Jika pengguna membatalkan
        if (!hasil.isConfirmed) return;

        // Jika penghapusan berhasil
        if (hasil.isConfirmed && hasil.value) {

            form.dataset.processing = 'true';

            // Popup berhasil dengan centang hijau
        await Swal.fire({

            icon: 'success',

            title: 'Berhasil!',

            text: 'Akun guru berhasil dihapus.',

            showConfirmButton: false,

            timer: 1500,

            allowOutsideClick: false,

            allowEscapeKey: false,

            timerProgressBar: false

        });

        // Kembali ke halaman Data Akun Guru
        window.location.href = "{{ route('admin.guru.index') }}";

        }

    });
</script>

</x-app-layout>
