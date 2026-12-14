@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    $cards = [
        [
            'label'   => 'Total Guru',
            'value'   => $totalGuru  ?? 0,
            'link'    => 'Lihat guru',
            'route'   => 'admin.guru.index',
            'accent'  => 'border-l-4 border-l-[#1e3a8a]',
            'iconBox' => 'bg-blue-50 text-[#1e3a8a]',
            'icon'    => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z',
        ],
        [
            'label'   => 'Total Siswa',
            'value'   => $totalSiswa ?? 0,
            'link'    => 'Lihat siswa',
            'route'   => 'admin.students.index',
            'accent'  => 'border-l-4 border-l-emerald-600',
            'iconBox' => 'bg-emerald-50 text-emerald-700',
            'icon'    => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label'   => 'Total Kelas',
            'value'   => $totalKelas ?? 0,
            'link'    => 'Lihat kelas',
            'route'   => 'admin.classes.index',
            'accent'  => 'border-l-4 border-l-amber-500',
            'iconBox' => 'bg-amber-50 text-amber-700',
            'icon'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        [
            'label'   => 'Mata Pelajaran',
            'value'   => $totalMapel ?? 0,
            'link'    => 'Lihat mapel',
            'route'   => 'admin.subjects.index',
            'accent'  => 'border-l-4 border-l-indigo-600',
            'iconBox' => 'bg-indigo-50 text-indigo-700',
            'icon'    => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ],
    ];

    $jumlahKeluhan = !empty($keluhans) ? count($keluhans) : 0;

    $linkSelesai = fn ($id) => \Illuminate\Support\Facades\Route::has('admin.keluhan.selesai')
        ? route('admin.keluhan.selesai', $id)
        : null;

    $nomorWa = function ($kontak) {
        $kontak = (string) $kontak;
        $angka  = preg_replace('/\D+/', '', $kontak);

        if (strlen($angka) < 9 || preg_match('/[A-Za-z@]/', $kontak)) {
            return null;
        }

        if (str_starts_with($angka, '0'))  return '62' . substr($angka, 1);
        if (str_starts_with($angka, '62')) return $angka;
        if (str_starts_with($angka, '8'))  return '62' . $angka;

        return $angka;
    };
@endphp

@if (session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
        {{ session('success') }}
    </div>
@endif

<div class="space-y-5">

    {{-- BANNER SAMBUTAN --}}
    <section class="rounded-2xl border border-slate-200/80 bg-gradient-to-r from-[#0e203d] via-[#17305c] to-[#234a7d] p-6 text-white shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-blue-100">
                    Panel Administrator
                </span>
                <h2 class="mt-2 text-2xl font-bold tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}!
                </h2>
                <p class="mt-1 text-sm text-blue-100/90">
                    Ringkasan data akademik sekolah hari ini.
                </p>
            </div>

            <div class="rounded-xl bg-white/10 px-4 py-3 text-left sm:text-right">
                <p class="text-xs font-medium text-blue-100">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <p class="mt-0.5 text-sm font-semibold text-white">
                    Tahun Ajaran {{ $tahunAjaran ?? (now()->month >= 7 ? now()->year . '/' . (now()->year + 1) : (now()->year - 1) . '/' . now()->year) }}
                </p>
            </div>
        </div>
    </section>

    {{-- RINGKASAN DATA --}}
    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $c)
            <a href="{{ $r($c['route']) }}"
               class="group block rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#271f7d] {{ $c['accent'] }}">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500 transition-colors group-hover:text-slate-700">
                            {{ $c['label'] }}
                        </p>
                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ $c['value'] }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-105 {{ $c['iconBox'] }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}"/>
                        </svg>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold text-slate-600 group-hover:text-[#1e3a8a]">
                    <span>{{ $c['link'] }}</span>
                    <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                </div>
            </a>
        @endforeach
    </section>

    {{-- KELUHAN & TINDAK LANJUT --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">

        <div class="lg:col-span-2 bg-white/90 rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-t-[3px] border-[#294b78] border-b border-b-slate-100 flex items-center justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-slate-800">Keluhan &amp; Permintaan Akun Masuk</h3>
                    <p class="text-xs text-slate-500 mt-1">Daftar pesan yang dikirim melalui halaman login</p>
                </div>

                @if ($jumlahKeluhan > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold rounded-full bg-amber-50 text-amber-800 border border-amber-200/70 px-3 py-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        {{ $jumlahKeluhan }} Pesan
                    </span>
                @endif
            </div>

            @if ($jumlahKeluhan > 0)
                <div class="divide-y divide-slate-100" id="daftar-keluhan">
                    @foreach ($keluhans as $item)
                        <div class="keluhan-item px-5 py-4 transition-colors hover:bg-slate-50/80"
                             x-data="{ tersalin: false }">

                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-slate-800">{{ $item->nama }}</p>
                                <span class="text-xs text-slate-500">
                                    {{ optional($item->created_at)->diffForHumans() ?? '-' }}
                                </span>
                            </div>

                            <p class="mt-0.5 text-xs font-medium text-[#294b78]">
                                Kontak: {{ $item->kontak }}
                            </p>

                            <p class="mt-2 rounded-lg bg-slate-50 border border-slate-100 px-3.5 py-2.5 text-sm text-slate-700">
                                {{ $item->pesan }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs font-semibold">

                                <button type="button"
                                        class="rounded-full border border-slate-200 px-4 py-2"
                                        @click="salinTeks(@js($item->kontak)).then(() => { tersalin = true; setTimeout(() => tersalin = false, 2000) })">
                                    <span x-text="tersalin ? 'Tersalin!' : 'Salin Kontak'">Salin Kontak</span>
                                </button>

                                @if ($wa = $nomorWa($item->kontak))
                                    <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo ' . $item->nama . ', kami admin SIAKAD menanggapi pesan Anda.') }}"
                                       target="_blank" rel="noopener"
                                       class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-emerald-700">
                                        Balas WhatsApp
                                    </a>
                                @endif

                                @if (filter_var($item->kontak, FILTER_VALIDATE_EMAIL))
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ rawurlencode($item->kontak) }}&su={{ rawurlencode('Balasan dari Admin SIAKAD') }}&body={{ rawurlencode('Halo ' . $item->nama . ', kami admin SIAKAD menanggapi pesan Anda: "' . $item->pesan . '"') }}"
                                       target="_blank" rel="noopener"
                                       class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-blue-700">
                                        Balas Email
                                    </a>
                                @endif

                                {{-- TOMBOL TANDAI SELESAI --}}
                                @if ($urlSelesai = $linkSelesai($item->id))
                                    <form method="POST"
                                          action="{{ $urlSelesai }}"
                                          class="ml-auto form-tandai-selesai">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="rounded-full bg-slate-900 px-4 py-2 text-white hover:bg-slate-700 transition">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-4">
                    <div class="min-h-[230px] rounded-xl border border-blue-100 bg-blue-50/60 flex flex-col items-center justify-center text-center p-6">
                        <div class="w-12 h-12 rounded-xl bg-white border border-blue-100 text-[#294b78] flex items-center justify-center mb-3 shadow-2xs">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                        </div>

                        <h4 class="font-semibold text-slate-800">
                            Belum ada pesan masuk
                        </h4>

                        <p class="text-sm text-slate-500 mt-1">
                            Permintaan bantuan akun dari halaman login akan tampil di sini.
                        </p>
                    </div>
                </div>
            @endif
        </div>

        @include('partials.kalender-akademik')
    </section>
</div>

{{-- FUNGSI SALIN KE CLIPBOARD --}}
<script>
    window.salinTeks = async function (teks) {
        try {
            await navigator.clipboard.writeText(teks);
        } catch (e) {
            var a = document.createElement('textarea');
            a.value = teks;
            document.body.appendChild(a);
            a.select();
            document.execCommand('copy');
            a.remove();
        }
    };
</script>

{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('submit', async function (event) {
    const form = event.target.closest('.form-tandai-selesai');

    if (!form) return;

    event.preventDefault();

    // Mencegah pengiriman berulang
    if (form.dataset.processing === 'true') return;

    const item = form.closest('.keluhan-item');
    const tombol = form.querySelector('button');

    form.dataset.processing = 'true';
    tombol.disabled = true;

    // Popup konfirmasi
    Swal.fire({
        title: 'Selesaikan Permintaan?',
        text: 'Apakah kamu yakin ingin menandai keluhan atau permintaan akun ini sebagai selesai?',
        icon: 'warning',

        showCancelButton: true,
        confirmButtonText: 'Ya, Tandai Selesai',
        cancelButtonText: 'Batal',

        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#94a3b8',
        reverseButtons: true,
        focusCancel: true,

        showLoaderOnConfirm: true,

        allowOutsideClick: () => !Swal.isLoading(),
        allowEscapeKey: () => !Swal.isLoading(),

        preConfirm: async () => {
            try {
                // Loading tetap berada di popup yang sama
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal memproses permintaan.');
                }

                const contentType = response.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    const data = await response.json();

                    if (data.success === false) {
                        throw new Error(data.message || 'Permintaan gagal diproses.');
                    }
                }

                // Matikan loading
                Swal.hideLoading();

                // Ubah tanda seru menjadi centang hijau
                Swal.update({
                    title: 'Berhasil!',
                    text: 'Keluhan atau permintaan akun berhasil diselesaikan.',
                    icon: 'success',
                    iconColor: '#16a34a',

                    showCancelButton: false,
                    showConfirmButton: false,
                    showLoaderOnConfirm: false,

                    allowOutsideClick: false,
                    allowEscapeKey: false
                });

                // Hilangkan pesan dari daftar dengan animasi
                if (item) {
                    setTimeout(() => {
                        item.style.transition = 'opacity 350ms ease, transform 350ms ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(20px)';

                        setTimeout(() => {
                            item.remove();

                            const daftar = document.getElementById('daftar-keluhan');

                            if (daftar && daftar.querySelectorAll('.keluhan-item').length === 0) {
                                daftar.innerHTML = `
                                    <div class="p-4">
                                        <div class="min-h-[230px] rounded-xl border border-blue-100 bg-blue-50/60 flex flex-col items-center justify-center text-center p-6">
                                            <div class="w-12 h-12 rounded-xl bg-white border border-blue-100 text-[#294b78] flex items-center justify-center mb-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                                </svg>
                                            </div>
                                            <h4 class="font-semibold text-slate-800">Belum ada pesan masuk</h4>
                                            <p class="text-sm text-slate-500 mt-1">Semua pesan sudah diselesaikan.</p>
                                        </div>
                                    </div>
                                `;
                            }
                        }, 350);
                    }, 300);
                }

                // Popup tetap tampil selama 1,8 detik
                setTimeout(() => {
                    Swal.close();
                }, 1800);

                // False membuat popup tetap terbuka
                return false;

            } catch (error) {
                form.dataset.processing = 'false';
                tombol.disabled = false;

                Swal.hideLoading();

                Swal.showValidationMessage(
                    error.message || 'Terjadi kesalahan. Silakan coba lagi.'
                );

                return false;
            }
        }
    }).then((hasil) => {
        // Jika admin menekan Batal
        if (!hasil.isConfirmed && !form.dataset.processing) {
            tombol.disabled = false;
        }

        // Jika popup ditutup melalui tombol Batal
        if (hasil.dismiss) {
            form.dataset.processing = 'false';
            tombol.disabled = false;
        }
    });
});
</script>

@endsection
