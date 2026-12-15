<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIAKAD') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <script>
        try {
            if (localStorage.getItem('siakad.sidebarOpen') === 'false') {
                document.documentElement.classList.add('sidebar-closed');
            }
        } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased app-body">

@php
    $user = Auth::user();
    $role = $user->role ?? null;

    $roleLabel = match ($role) {
        'admin' => 'Administrator',
        'guru'  => 'Guru',
        'siswa' => 'Siswa',
        default => ucfirst($role ?? 'Pengguna'),
    };

    // Foto profil (null bila pengguna belum mengunggah foto)
    $photoPath = $user->profile_photo_path ?? null;
    $photoUrl = $photoPath ? asset('storage/' . $photoPath) : null;
@endphp

@auth

<div
    x-data="{
        sidebarOpen: !document.documentElement.classList.contains('sidebar-closed'),
        mobileOpen: false,

        toggle() {
            if (window.innerWidth < 1024) {
                this.mobileOpen = !this.mobileOpen;
                return;
            }

            this.sidebarOpen = !this.sidebarOpen;

            document.documentElement.classList.toggle(
                'sidebar-closed',
                !this.sidebarOpen
            );

            try {
                localStorage.setItem(
                    'siakad.sidebarOpen',
                    this.sidebarOpen ? 'true' : 'false'
                );
            } catch (e) {}
        },

        closeMobile() {
            this.mobileOpen = false;
        }
    }"

    x-init="$watch('mobileOpen', value => {
        document.body.classList.toggle(
            'overflow-hidden',
            value && window.innerWidth < 1024
        );
    })"

    :class="{
        'is-mobile-open': mobileOpen,
        'sidebar-is-closed': !sidebarOpen
    }"

    @keydown.escape.window="closeMobile()"
    @resize.window="if (window.innerWidth >= 1024) closeMobile()"
    @click="if ($event.target.closest('a[href]') && window.innerWidth < 1024) closeMobile()"

    class="app-wrapper"
>

    {{-- SIDEBAR BERDASARKAN ROLE --}}
    @if ($role === 'admin')

        @include('layouts.admin-sidebar')

    @elseif ($role === 'guru')

        @include('layouts.guru-sidebar')

    @else

        @include('layouts.sidebar', [
            'roleLabel' => $roleLabel,
            'menuItems' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'icon' => 'home',
                    'active' => ['dashboard']
                ],
            ],
        ])

    @endif

    {{-- OVERLAY MOBILE --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        @click="closeMobile()"
        aria-hidden="true"
        class="app-sidebar-overlay"
    ></div>

    {{-- KONTEN UTAMA --}}
    <div class="app-content">

        {{-- HEADER --}}
        <header class="app-header">

            <div class="app-header-left">

                <button
                    @click="toggle()"
                    type="button"
                    title="Tampilkan / sembunyikan menu"
                    aria-label="Tampilkan / sembunyikan menu"
                    :aria-expanded="window.innerWidth < 1024 ? mobileOpen : sidebarOpen"
                    class="app-menu-toggle"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="app-menu-icon"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                </button>

                <h1 class="app-page-title">
                    @isset($header)
                        {{ $header }}
                    @elseif (View::hasSection('title'))
                        @yield('title')
                    @else
                        {{ $title ?? 'Dashboard' }}
                    @endisset
                </h1>

            </div>

            {{-- INFORMASI PENGGUNA --}}
            <div class="app-header-right">

                <div class="app-date">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="app-date-icon"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.6"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />
                    </svg>

                    <span>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                <div class="app-user-info">
                    <p class="app-user-name">{{ $user->name }}</p>
                    <p class="app-user-role">{{ $roleLabel }}</p>
                </div>

                @if (Route::has('profile.edit'))
                    <a
                        href="{{ route('profile.edit') }}"
                        title="Pengaturan Profil"
                        aria-label="Pengaturan Profil"
                        class="app-profile-avatar overflow-hidden"
                    >
                        @if ($photoUrl)
                            <img
                                src="{{ $photoUrl }}"
                                alt="{{ $user->name }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        @endif
                    </a>
                @else
                    <div class="app-profile-avatar overflow-hidden">
                        @if ($photoUrl)
                            <img
                                src="{{ $photoUrl }}"
                                alt="{{ $user->name }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                @endif

            </div>
        </header>

        {{-- ISI HALAMAN --}}
        <main class="app-main">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

    </div>
</div>

@else

{{-- HALAMAN BELUM LOGIN --}}
<div class="app-guest-wrapper">

    <header class="app-header app-guest-header">

        <div class="app-guest-brand">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="app-guest-logo"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.73z"
                />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                <line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>

            <span>{{ config('app.name', 'SIAKAD') }}</span>
        </div>

        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="app-login-button">
                Masuk
            </a>
        @endif

    </header>

    <main class="app-main">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

</div>

@endauth

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>