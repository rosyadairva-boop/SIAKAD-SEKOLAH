{{-- resources/views/admin/students/active-year.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Daftar Siswa Aktif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- HEADER HALAMAN --}}
                <div class="relative overflow-hidden bg-[#1f3057] px-6 py-8 sm:px-9">
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-5">
                        <div>
                            <span class="text-sm font-semibold text-blue-200">
                                Siswa Aktif / Angkatan {{ $year }}
                            </span>

                            <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                                Angkatan {{ $year }}
                            </h1>

                            <p class="mt-2 text-sm leading-7 text-slate-200">
                                Daftar siswa aktif pada angkatan ini.
                                Kelola data dan pantau informasi siswa melalui halaman ini.
                            </p>
                        </div>

                        <a href="{{ route('admin.students.active') }}"
                           class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            <span>←</span>
                            Kembali ke Angkatan
                        </a>
                    </div>

                    <div class="pointer-events-none absolute -right-12 -top-24 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-32 right-32 h-56 w-56 rounded-full border-[25px] border-white/5"></div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- NOTIFIKASI --}}
                    @if (session('success'))
                        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- PENCARIAN --}}
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 sm:p-6">
                        <div class="mb-4">
                            <h2 class="font-bold text-[#1f3057]">
                                Cari Data Siswa
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Masukkan NIS atau nama siswa untuk menemukan data.
                            </p>
                        </div>

                        <form method="GET"
                              action="{{ route('admin.students.active.year', ['year' => $year]) }}"
                              class="flex flex-col gap-3 sm:flex-row">

                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari NIS atau nama siswa..."
                                   class="min-h-[48px] w-full rounded-xl border-slate-300 px-4 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">

                            <div class="flex gap-3">
                                <button type="submit"
                                        class="min-h-[48px] rounded-xl bg-[#234a7d] px-7 text-sm font-bold text-white transition hover:bg-[#1c3c66]">
                                    Cari
                                </button>

                                @if (request('search'))
                                    <a href="{{ route('admin.students.active.year', ['year' => $year]) }}"
                                       class="inline-flex min-h-[48px] items-center justify-center rounded-xl border border-slate-300 bg-white px-6 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- PERUBAHAN STATUS MASSAL --}}
                    <form id="bulkStatusForm"
                          action="{{ route('admin.students.bulk-status') }}"
                          method="POST"
                          class="mt-6 rounded-2xl border border-blue-200 bg-blue-50/60 p-5 sm:p-6"
                          onsubmit="return confirm('Yakin ingin mengubah status siswa yang dipilih?')">
                        @csrf
                        @method('PATCH')

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                            <div class="flex-1">
                                <h2 class="font-bold text-[#1f3057]">
                                    Pengelolaan Status Siswa
                                </h2>

                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    Pilih satu atau beberapa siswa melalui checkbox pada tabel,
                                    kemudian tentukan status barunya.
                                </p>

                                <div class="mt-4 max-w-md">
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                                        Status Baru
                                    </label>

                                    <select name="status"
                                            required
                                            class="min-h-[48px] w-full rounded-xl border-slate-300 bg-white px-4 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="berhenti">Berhenti</option>
                                        <option value="alumni">Alumni</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit"
                                    class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-[#234a7d] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1c3c66]">
                                Terapkan Perubahan
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </form>

                    {{-- HAPUS SISWA MASSAL --}}
                    <div class="mt-4 rounded-2xl border border-red-200 bg-red-50/60 p-5 sm:p-6">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <h2 class="font-bold text-red-800">
                                    Hapus Data Siswa
                                </h2>

                                <p class="mt-1 text-sm leading-6 text-red-700">
                                    Pilih siswa melalui checkbox pada tabel, kemudian tekan tombol
                                    di samping untuk menghapus data siswa yang dipilih.
                                </p>
                            </div>

                            <button
                                type="button"
                                id="bulkDeleteButton"
                                class="inline-flex min-h-[48px] shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-11 0h16"/>
                                </svg>

                                Hapus Siswa Terpilih
                            </button>

                        </div>
                    </div>

                    {{-- FORM KHUSUS HAPUS MASSAL --}}
                    <form id="bulkDeleteForm"
                        action="{{ route('admin.students.bulk-delete') }}"
                        method="POST"
                        class="hidden">

                        @csrf
                        @method('DELETE')

                    </form>

                    {{-- DAFTAR SISWA --}}
                    <div class="mt-9">

                        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-extrabold text-[#1f3057]">
                                    Daftar Siswa
                                </h2>

                                <p class="mt-1 text-sm text-slate-500">
                                    Informasi siswa aktif angkatan {{ $year }}.
                                </p>
                            </div>

                            <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700">
                                Angkatan {{ $year }}
                            </span>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-slate-200">

                            <div class="overflow-x-auto">
                                <table class="min-w-[900px] w-full text-sm">
                                    <thead class="bg-[#1f3057] text-white">
                                        <tr>
                                            <th class="w-14 px-4 py-4 text-center">
                                                <input type="checkbox"
                                                       id="selectAllStudents"
                                                       aria-label="Pilih semua siswa"
                                                       class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                            </th>

                                            <th class="w-16 px-4 py-4 text-left font-bold">
                                                No
                                            </th>

                                            <th class="px-5 py-4 text-left font-bold">
                                                NIS
                                            </th>

                                            <th class="px-5 py-4 text-left font-bold">
                                                Nama Siswa
                                            </th>

                                            <th class="px-5 py-4 text-left font-bold">
                                                Jenis Kelamin
                                            </th>

                                            <th class="px-5 py-4 text-left font-bold">
                                                Kelas Saat Ini
                                            </th>

                                            <th class="px-5 py-4 text-center font-bold">
                                                Detail
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-slate-100 bg-white">
                                        @forelse ($students as $student)
                                            <tr class="transition hover:bg-blue-50/50">

                                                <td class="px-4 py-4 text-center">
                                                    <input type="checkbox"
                                                           name="student_ids[]"
                                                           value="{{ $student->id }}"
                                                           form="bulkStatusForm"
                                                           class="student-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                                </td>

                                                <td class="px-4 py-4 text-slate-500">
                                                    {{ $students->firstItem() + $loop->index }}
                                                </td>

                                                <td class="px-5 py-4 font-medium text-slate-700">
                                                    {{ $student->nis }}
                                                </td>

                                                <td class="px-5 py-4">
                                                    <span class="font-bold text-[#1f3057]">
                                                        {{ $student->name }}
                                                    </span>
                                                </td>

                                                <td class="px-5 py-4 text-slate-600">
                                                    {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                </td>

                                                <td class="px-5 py-4">
                                                    <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                                        {{ $student->schoolClass?->grade }}
                                                        {{ $student->schoolClass?->class_name }}
                                                    </span>
                                                </td>

                                                <td class="px-5 py-4 text-center">
                                                    <a href="{{ route('admin.students.show', $student->id) }}"
                                                       class="inline-flex items-center justify-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 font-bold text-blue-700 transition hover:border-blue-400 hover:bg-blue-100">
                                                        Lihat Detail
                                                        <span aria-hidden="true">→</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="px-5 py-14 text-center">
                                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="h-7 w-7"
                                                             fill="none"
                                                             viewBox="0 0 24 24"
                                                             stroke="currentColor"
                                                             stroke-width="1.8">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                                        </svg>
                                                    </div>

                                                    <h3 class="mt-4 font-bold text-slate-700">
                                                        Tidak Ada Data Siswa
                                                    </h3>

                                                    <p class="mt-2 text-sm text-slate-500">
                                                        Tidak ada siswa aktif pada angkatan ini.
                                                    </p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- PAGINATION --}}
                        <div class="mt-6">
                            {{ $students->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT CHECKBOX --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const selectAll = document.getElementById('selectAllStudents');
            const checkboxes = document.querySelectorAll('.student-checkbox');

            const bulkStatusForm = document.getElementById('bulkStatusForm');
            const bulkDeleteForm = document.getElementById('bulkDeleteForm');
            const bulkDeleteButton = document.getElementById('bulkDeleteButton');

            // Mengambil seluruh siswa yang dicentang
            function getSelectedStudents() {
                return [...checkboxes].filter(checkbox => checkbox.checked);
            }

            // Pilih semua siswa
            selectAll?.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAll.checked;
                });
            });

            // Memperbarui kondisi checkbox pilih semua
            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {

                    selectAll.checked = [...checkboxes].every(
                        item => item.checked
                    );

                    selectAll.indeterminate =
                        getSelectedStudents().length > 0 &&
                        getSelectedStudents().length < checkboxes.length;
                });
            });

            // Validasi perubahan status massal
            bulkStatusForm?.addEventListener('submit', function (event) {

                if (getSelectedStudents().length === 0) {
                    event.preventDefault();
                    alert('Pilih minimal satu siswa terlebih dahulu.');
                }

            });

            // Penghapusan siswa massal
            bulkDeleteButton?.addEventListener('click', function () {

                const selectedStudents = getSelectedStudents();

                if (selectedStudents.length === 0) {
                    alert('Pilih minimal satu siswa yang ingin dihapus.');
                    return;
                }

                const confirmation = confirm(
                    'Apakah kamu yakin ingin menghapus ' +
                    selectedStudents.length +
                    ' siswa yang dipilih dari daftar siswa aktif?'
                );

                if (!confirmation) {
                    return;
                }

                // Bersihkan input sebelumnya
                bulkDeleteForm.querySelectorAll(
                    'input[name="student_ids[]"]'
                ).forEach(input => input.remove());

                // Masukkan ID siswa yang dipilih ke form hapus
                selectedStudents.forEach(function (checkbox) {

                    const input = document.createElement('input');

                    input.type = 'hidden';
                    input.name = 'student_ids[]';
                    input.value = checkbox.value;

                    bulkDeleteForm.appendChild(input);

                });

                bulkDeleteForm.submit();

            });

        });
    </script>
</x-app-layout>