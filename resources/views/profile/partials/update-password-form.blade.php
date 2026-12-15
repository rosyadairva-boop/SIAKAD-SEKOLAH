<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">
            Ubah Kata Sandi
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6">
        @csrf
        @method('put')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div>
                <x-input-label for="update_password_current_password" value="Kata Sandi Saat Ini" />
                <x-text-input id="update_password_current_password" name="current_password" type="password"
                              class="mt-1 block w-full rounded-lg border-slate-300 px-4 py-2.5"
                              autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password" value="Kata Sandi Baru" />
                <x-text-input id="update_password_password" name="password" type="password"
                              class="mt-1 block w-full rounded-lg border-slate-300 px-4 py-2.5"
                              autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" value="Konfirmasi Kata Sandi" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                              class="mt-1 block w-full rounded-lg border-slate-300 px-4 py-2.5"
                              autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            </div>

        </div>

        <div class="mt-6 flex items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-950
                           px-5 py-2.5 text-sm font-semibold text-white shadow-sm
                           hover:bg-blue-900 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h11l3 3v13a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    <path d="M7 3v5h8V3M7 21v-7h10v7"/>
                </svg>
                Simpan Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>