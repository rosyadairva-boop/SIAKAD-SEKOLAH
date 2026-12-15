<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-slate-900">
            Hapus Akun
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Setelah akun Anda dihapus, seluruh data dan sumber daya di dalamnya akan dihapus secara permanen. Sebelum menghapus akun, mohon unduh data atau informasi yang ingin Anda simpan.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center rounded-lg bg-red-600 px-5 py-2.5
               text-sm font-semibold text-white shadow-sm
               hover:bg-red-700 transition"
    >Hapus Akun</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-slate-900">
                Apakah Anda yakin ingin menghapus akun Anda?
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Setelah akun Anda dihapus, seluruh data dan sumber daya di dalamnya akan dihapus secara permanen. Masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun secara permanen.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata Sandi" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 rounded-lg border-slate-300 px-4 py-2.5"
                    placeholder="Kata Sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                        class="rounded-lg border border-slate-300 bg-white px-5 py-2.5
                               text-sm font-semibold text-slate-700
                               hover:bg-slate-50 transition">
                    Batal
                </button>

                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold
                               text-white shadow-sm hover:bg-red-700 transition">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>