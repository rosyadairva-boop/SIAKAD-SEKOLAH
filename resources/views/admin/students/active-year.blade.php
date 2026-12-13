{{-- resources/views/admin/students/active-year.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Daftar Siswa Aktif
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-blue-700">
                            Siswa Aktif / Angkatan {{ $year }}
                        </p>
                        <h1 class="mt-1 text-2xl font-extrabold text-[#1f3057]">
                            Angkatan {{ $year }}
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Daftar siswa aktif pada angkatan ini.
                        </p>
                    </div>

                    <a href="{{ route('admin.students.active') }}"
                       class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        ← Kembali ke Angkatan
                    </a>
                </div>

                <form method="GET"
                      action="{{ route('admin.students.active.year', ['year' => $year]) }}"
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
                        <a href="{{ route('admin.students.active.year', ['year' => $year]) }}"
                           class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </form>

                <form id="bulkStatusForm"
                    action="{{ route('admin.students.bulk-status') }}"
                    method="POST"
                    class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-5"
                    onsubmit="return confirm('Yakin ingin mengubah status siswa yang dipilih?')">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-wrap items-end gap-4">
                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Status Baru
                            </label>

                            <select name="status"
                                    required
                                    class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="">-- Pilih Status --</option>
                                <option value="berhenti">Berhenti</option>
                                <option value="alumni">Alumni</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="rounded-lg bg-[#234a7d] px-6 py-3 text-sm font-bold text-white hover:bg-[#1c3c66]">
                            Terapkan Perubahan
                        </button>
                    </div>

                    <p class="mt-3 text-sm text-slate-600">
                        Pilih satu atau beberapa siswa melalui checkbox pada tabel.
                    </p>
                </form>

                <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-[#1f3258] text-white">
                            <tr>
                                <th class="px-5 py-4 text-center"><input type="checkbox" id="selectAllStudents" class="rounded border-slate-300"></th>
                                <th class="px-5 py-4 text-left">No</th>
                                <th class="px-5 py-4 text-left">NIS</th>
                                <th class="px-5 py-4 text-left">Nama Siswa</th>
                                <th class="px-5 py-4 text-left">Jenis Kelamin</th>
                                <th class="px-5 py-4 text-left">Kelas Saat Ini</th>
                                <th class="px-5 py-4 text-left">Detail</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">
                            @forelse ($students as $student)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 text-center">
                                        <input type="checkbox"
                                            name="student_ids[]"
                                            value="{{ $student->id }}"
                                            form="bulkStatusForm"
                                            class="student-checkbox rounded border-slate-300">
                                    </td>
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
                                        {{ $student->schoolClass?->grade }}
                                        {{ $student->schoolClass?->class_name }}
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
                                        Tidak ada siswa aktif pada angkatan ini.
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAllStudents');
            const checkboxes = document.querySelectorAll('.student-checkbox');

            selectAll?.addEventListener('change', function () {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = selectAll.checked;
                });
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    selectAll.checked = [...checkboxes].every(
                        item => item.checked
                    );
                });
            });

            document.getElementById('bulkStatusForm')
                ?.addEventListener('submit', function (event) {
                    if (![...checkboxes].some(item => item.checked)) {
                        event.preventDefault();
                        alert('Pilih minimal satu siswa terlebih dahulu.');
                    }
                });
        });
    </script>
</x-app-layout>