<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-800">
            Profil
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- BANNER --}}
            <div class="rounded-2xl shadow-lg px-6 py-6 sm:px-8
                        bg-gradient-to-r from-[#1a2a5e] via-[#1f3768] to-[#254a7e]">

                <div class="flex items-start justify-between gap-6">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-blue-300">
                            Pengaturan Akun &bull; Profil Guru
                        </p>

                        <h3 class="text-3xl font-bold text-white mt-2">
                            Profil Saya
                        </h3>

                        <p class="text-sm text-blue-100 mt-2">
                            Kelola informasi profil, foto profil, dan kata sandi akun Anda.
                        </p>

                        <span class="inline-flex items-center gap-2 mt-4 px-3 py-1.5
                                     rounded-full bg-white/10 text-xs text-blue-50">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.75"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M3 10h18M8 3v4M16 3v4"/>
                            </svg>
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    {{-- Ikon --}}
                    <div class="hidden sm:flex h-16 w-16 shrink-0 items-center justify-center
                                rounded-xl bg-white text-[#1a2a5e]">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.75"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 4H7a2 2 0 00-2 2v13a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2h-2"/>
                            <rect x="9" y="2.5" width="6" height="3" rx="1"/>
                            <circle cx="12" cy="11" r="2.25"/>
                            <path d="M8 18c.5-2 2-3 4-3s3.5 1 4 3"/>
                        </svg>
                    </div>

                </div>
            </div>

            {{-- INFORMASI PROFIL --}}
            <div class="relative bg-white border border-slate-200 rounded-2xl shadow-sm
                        p-6 sm:p-8">
                @include('profile.partials.card-ornament')

                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- UBAH KATA SANDI --}}
            <div class="relative bg-white border border-slate-200 rounded-2xl shadow-sm
                        p-6 sm:p-8">
                @include('profile.partials.card-ornament')

                @include('profile.partials.update-password-form')
            </div>

            {{-- HAPUS AKUN --}}
            <div class="relative bg-white border border-slate-200 rounded-2xl shadow-sm
                        p-6 sm:p-8">
                @include('profile.partials.card-ornament')

                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>