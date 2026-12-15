@php
    $referenceComponent = $components->first();

    $allComplete = $recapRows->isNotEmpty()
        && $recapRows->every(function ($row) {
            return $row->is_complete
                && $row->temporary_score !== null;
        });

    $canFinalize = !$finalized
        && $allComplete
        && $components->contains('type', 'uts')
        && $components->contains('type', 'uas');
@endphp

<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-800">
            Rekap Nilai Penilaian
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- PANEL UTAMA: banner + isi dalam satu kotak biru soft --}}
            <div class="overflow-hidden rounded-2xl shadow-sm border border-blue-100
                        bg-gradient-to-br from-blue-50 via-blue-50 to-indigo-100/70">

            {{-- INFORMASI KELOMPOK (banner biru tua) --}}
            <div class="relative overflow-hidden
                        bg-gradient-to-r from-blue-950 via-blue-900 to-blue-800
                        px-6 py-8 sm:px-10">

                <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                    <div>
                        <p class="text-sm font-medium uppercase tracking-wide text-blue-200">
                            Informasi Kelompok Penilaian
                        </p>

                        <h3 class="text-3xl font-bold text-white mt-2">
                            {{ $referenceComponent->subject->name }}
                        </h3>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-4 text-sm text-blue-100">
                            <span>
                                Kelas:
                                <strong class="font-bold text-white">
                                    {{ $referenceComponent->schoolClass->class_name }}
                                </strong>
                            </span>

                            <span class="text-blue-300/50">|</span>

                            <span>
                                Semester:
                                <strong class="font-bold text-white">
                                    {{ $referenceComponent->semester }}
                                </strong>
                            </span>

                            <span class="text-blue-300/50">|</span>

                            <span>
                                Tahun Ajaran:
                                <strong class="font-bold text-white">
                                    {{ $referenceComponent->academic_year }}
                                </strong>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">

                        {{-- Ikon Nilai Siswa (sama dengan sidebar) --}}
                        <div class="hidden sm:flex h-14 w-14 items-center justify-center
                                    rounded-xl bg-white/10 text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                            </svg>
                        </div>

                        <a href="{{ route('guru.grades.classes', $referenceComponent->subject_id) }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3
                                  rounded-lg border border-white/25 bg-white/10
                                  hover:bg-white/20 text-white font-semibold text-sm
                                  transition">
                            <span>←</span>
                            Kembali
                        </a>
                    </div>

                </div>
            </div>

            {{-- ISI PANEL --}}
            <div class="p-6 sm:p-10">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800
                            rounded-xl p-4 mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800
                            rounded-xl p-5 mb-6">

                    <p class="font-bold mb-2">Terdapat kesalahan:</p>

                    <ul class="list-disc pl-5 space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- STATUS KELOMPOK --}}
            @if ($finalized)
                <div class="bg-amber-50 border-l-4 border-amber-500 rounded-xl
                            px-5 py-4 mb-8">
                    <p class="font-semibold text-amber-900">
                        Nilai Telah Difinalisasi
                    </p>
                    <p class="text-sm text-amber-800 mt-1">
                        Kelompok penilaian ini sudah difinalisasi.
                        Pengubahan nilai dan komponen penilaian tidak tersedia.
                    </p>
                </div>
            @else
                <div class="bg-white/70 border-l-4 border-blue-900 rounded-xl
                            px-5 py-4 mb-8">
                    <p class="font-semibold text-slate-900">
                        Petunjuk Pengelolaan
                    </p>
                    <p class="text-sm text-slate-700 mt-2">
                        Pilih komponen penilaian untuk memeriksa nilai siswa.
                        Pastikan seluruh nilai telah diperiksa sebelum melakukan finalisasi.
                    </p>
                </div>
            @endif

            {{-- KOMPONEN PENILAIAN --}}
            <section class="mb-10">

                <div class="flex flex-col sm:flex-row sm:items-start
                            sm:justify-between gap-4 mb-6">

                    <div>
                        <h3 class="text-xl font-bold text-slate-900">
                            Komponen Penilaian
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Pilih komponen untuk melihat detail penilaian siswa.
                        </p>
                    </div>

                    @if (!$finalized)
                        <a href="{{ route('guru.grades.create', [
                            'class_id' => $referenceComponent->class_id,
                            'subject_id' => $referenceComponent->subject_id,
                            'semester' => $referenceComponent->semester,
                            'academic_year' => $referenceComponent->academic_year,
                            'type' => 'tugas'
                        ]) }}"
                           class="inline-flex items-center justify-center gap-2
                                  px-6 py-3 bg-blue-900 hover:bg-blue-950
                                  text-white rounded-lg text-sm font-semibold
                                  shadow-sm transition">

                            <span class="text-lg leading-none">+</span>
                            Tambah Tugas
                        </a>
                    @endif

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    @forelse ($components as $component)

                        @php
                            $componentDetails = $component->details->keyBy('student_id');

                            $componentComplete = $students->isNotEmpty()
                                && $students->every(function ($student) use ($componentDetails) {
                                    $detail = $componentDetails->get($student->id);

                                    if (!$detail || $detail->status === 'pending') {
                                        return false;
                                    }

                                    if (
                                        $detail->status === 'completed'
                                        && $detail->score === null
                                    ) {
                                        return false;
                                    }

                                    return true;
                                });

                            $typeLabel = match ($component->type) {
                                'uts' => 'UTS',
                                'uas' => 'UAS',
                                default => 'TUGAS',
                            };

                            $typeClass = match ($component->type) {
                                'uts' => 'bg-indigo-100 text-blue-900',
                                'uas' => 'bg-indigo-100 text-blue-900',
                                default => 'bg-blue-100 text-blue-900',
                            };
                        @endphp

                        <div class="relative bg-white border border-blue-100 rounded-2xl
                                    shadow-sm overflow-hidden
                                    hover:border-blue-300 hover:shadow-md transition">

                            {{-- Ornamen garis diagonal di pojok kanan atas --}}
                            <svg class="absolute top-2 right-2 h-4 w-4 text-slate-800 pointer-events-none"
                                 viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                 stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                <path d="M1 1L15 15"/>
                                <path d="M1 6L10 15"/>
                            </svg>

                            <a href="{{ route('guru.grades.show', $component->id) }}"
                               class="block p-6">

                                <div class="flex items-start justify-between gap-3">

                                    <span class="inline-block px-3 py-1.5 rounded-md
                                                 text-xs font-bold {{ $typeClass }}">
                                        {{ $typeLabel }}
                                    </span>

                                    <span class="text-xl text-slate-400 mt-1 mr-4">→</span>

                                </div>

                                <h4 class="text-xl font-bold text-slate-900 mt-4">
                                    {{ $component->name }}
                                </h4>

                                <div class="mt-6">
                                    <p class="text-sm text-slate-500">
                                        Bobot Penilaian
                                    </p>

                                    <p class="text-3xl font-bold text-slate-900 mt-1">
                                        {{ number_format($component->weight, 2, ',', '.') }}%
                                    </p>
                                </div>

                                <div class="mt-6 pt-4 border-t border-blue-100">

                                    @if ($componentComplete)
                                        <span class="text-sm font-semibold text-green-700">
                                            ✓ Seluruh siswa telah diperiksa
                                        </span>
                                    @else
                                        <span class="text-sm font-semibold text-amber-700">
                                            ! Penilaian belum lengkap
                                        </span>
                                    @endif

                                </div>

                            </a>

                            @if ($component->type === 'tugas' && !$finalized)

                                <div class="px-6 py-4 bg-blue-50/70 border-t border-blue-100">

                                    <form
                                        action="{{ route('guru.grades.destroy', $component->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh nilai siswa pada tugas ini juga akan dihapus.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-semibold text-red-600
                                                       hover:text-red-800 transition">
                                            Hapus Tugas
                                        </button>
                                    </form>

                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="col-span-full bg-white border border-blue-100
                                    rounded-xl p-10 text-center">

                            <p class="font-semibold text-slate-700">
                                Belum ada komponen penilaian.
                            </p>

                            <p class="text-sm text-slate-500 mt-2">
                                Tambahkan komponen penilaian untuk mulai mengelola nilai siswa.
                            </p>

                        </div>

                    @endforelse

                </div>
            </section>

            {{-- REKAP NILAI --}}
            <section class="mt-6 bg-white border border-blue-200 shadow-md rounded-2xl
                            overflow-hidden">

                <div class="p-6 sm:p-7 bg-white border-b-2 border-blue-200">

                    <div class="flex flex-col sm:flex-row sm:items-center
                                sm:justify-between gap-5">

                        <div>
                            <h3 class="text-xl font-bold text-slate-900">
                                Rekap Nilai Sementara
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Rekap hasil penilaian seluruh siswa.
                            </p>
                        </div>

                        <a href="{{ route('guru.grades.export', $referenceComponent->id) }}"
                           class="inline-flex items-center justify-center gap-2
                                  px-6 py-3 bg-blue-900 hover:bg-blue-950
                                  text-white rounded-lg text-sm font-semibold
                                  shadow-sm transition">

                            <span>↓</span>
                            Export Excel
                        </a>

                    </div>
                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-blue-100">

                        <thead class="bg-blue-900">
                            <tr>
                                <th class="w-20 px-6 py-4 text-center text-xs
                                           font-bold uppercase tracking-wide text-white">
                                    No.
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold uppercase tracking-wide text-white">
                                    Nama Siswa
                                </th>

                                <th class="w-64 px-6 py-4 text-center text-xs
                                           font-bold uppercase tracking-wide text-white">
                                    Rekap Nilai Sementara
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-blue-100">

                            @forelse ($recapRows as $index => $row)

                                <tr class="hover:bg-blue-50/60 transition">

                                    <td class="px-6 py-5 text-center text-sm text-slate-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-5 text-sm font-medium text-slate-800">
                                        {{ $row->student->name }}
                                    </td>

                                    <td class="px-6 py-5 text-center">

                                        @if ($row->temporary_score !== null)
                                            <span class="font-bold text-slate-900 text-base">
                                                {{ number_format($row->temporary_score, 2, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-sm text-slate-400">
                                                Belum tersedia
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center">
                                        <p class="font-semibold text-slate-700">
                                            Belum ada data siswa.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($recapRows->isNotEmpty())
                    <div class="px-6 py-4 bg-blue-50/70 border-t border-blue-100">
                        <p class="text-sm text-slate-500">
                            Jumlah siswa: {{ $recapRows->count() }} orang
                        </p>
                    </div>
                @endif

            </section>

            {{-- INFORMASI PERHITUNGAN --}}
            <div class="mt-8 px-5 py-4 bg-white/70 border-l-4 border-blue-900 rounded-xl">

                <p class="text-sm font-semibold text-slate-900">
                    Informasi Perhitungan Nilai
                </p>

                <p class="text-sm text-slate-700 mt-2 leading-relaxed">
                    Nilai sementara dihitung berdasarkan bobot seluruh komponen
                    penilaian. Siswa dengan status Tidak Mengerjakan memperoleh
                    nilai 0, tetapi bobot komponennya tetap diperhitungkan.
                    Siswa yang belum diperiksa belum memperoleh rekap nilai sementara.
                </p>

            </div>

            {{-- FINALISASI --}}
            <div class="mt-8 pt-6 border-t border-blue-200/70">

                @if (!$finalized)

                    <div class="flex flex-col sm:flex-row sm:items-center
                                sm:justify-between gap-5">

                        <div>
                            <h3 class="font-bold text-slate-900">
                                Finalisasi Nilai
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Pastikan seluruh penilaian sudah benar sebelum difinalisasi.
                            </p>
                        </div>

                        <form
                            action="{{ route('guru.grades.finalize', $referenceComponent->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin memfinalisasi seluruh nilai pada kelompok penilaian ini? Nilai yang sudah difinalisasi tidak dapat diubah oleh guru.');"
                        >
                            @csrf

                            <button
                                type="submit"
                                {{ !$canFinalize ? 'disabled' : '' }}
                                class="rounded-lg bg-blue-900 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-950 transition disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-900"
                            >
                                Finalisasi Nilai
                            </button>
                        </form>

                    </div>

                    @if (!$canFinalize)
                        <p class="text-sm text-amber-700 mt-4">
                            Finalisasi belum tersedia. Pastikan seluruh siswa sudah
                            diperiksa serta komponen UTS dan UAS tersedia.
                        </p>
                    @endif

                @else

                    <div class="bg-green-50 border-l-4 border-green-600 rounded-xl px-5 py-4">
                        <p class="font-semibold text-green-800">
                            ✓ Nilai Telah Difinalisasi
                        </p>
                        <p class="text-sm text-green-700 mt-1">
                            Seluruh nilai pada kelompok ini telah difinalisasi.
                        </p>
                    </div>

                @endif

            </div>

            </div>{{-- /isi panel --}}
            </div>{{-- /panel utama --}}

        </div>
    </div>

</x-app-layout>