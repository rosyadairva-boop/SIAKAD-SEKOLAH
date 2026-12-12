<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Kenaikan Kelas Massal
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Pindahkan seluruh siswa aktif dari kelas asal ke kelas tujuan.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 p-4 rounded-lg bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-100 text-red-800">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Form Kenaikan Kelas
                </h3>

                <form action="{{ route('admin.kenaikan-kelas.store') }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menaikkan seluruh siswa aktif dari kelas asal ke kelas tujuan?');">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kelas Asal
                            </label>

                            <select name="source_class_id"
                                    id="source_class_id"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <option value="">Pilih kelas asal</option>

                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        data-grade="{{ strtoupper($class->grade) }}"
                                        data-year="{{ $class->academic_year }}"
                                        {{ old('source_class_id') == $class->id ? 'selected' : '' }}>

                                        {{ $class->grade }}-{{ $class->class_name }}
                                        ({{ $class->academic_year }})
                                        - {{ $class->active_students_count }} siswa aktif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kelas Tujuan
                            </label>

                            <select name="destination_class_id"
                                    id="destination_class_id"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <option value="">Pilih kelas tujuan</option>

                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        data-grade="{{ strtoupper($class->grade) }}"
                                        data-year="{{ $class->academic_year }}"
                                        {{ old('destination_class_id') == $class->id ? 'selected' : '' }}>

                                        {{ $class->grade }}-{{ $class->class_name }}
                                        ({{ $class->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="mt-6 p-4 rounded-lg bg-blue-50 text-blue-800 text-sm">
                        <strong>Perhatian:</strong>
                        Hanya siswa berstatus aktif yang akan dipindahkan.
                        Siswa berhenti dan alumni tidak akan ikut diproses.
                        Pastikan kelas tujuan dan tahun ajaran sudah benar.
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="px-6 py-3 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold">
                            Proses Kenaikan Kelas
                        </button>
                    </div>

                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Daftar Kelas
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-600">
                            <tr>
                                <th class="px-4 py-3">No.</th>
                                <th class="px-4 py-3">Tingkat</th>
                                <th class="px-4 py-3">Nama Kelas</th>
                                <th class="px-4 py-3">Tahun Ajaran</th>
                                <th class="px-4 py-3 text-center">Siswa Aktif</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($classes as $index => $class)
                                <tr>
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium">
                                        {{ $class->grade }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $class->class_name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $class->academic_year }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-semibold">
                                        {{ $class->active_students_count }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>