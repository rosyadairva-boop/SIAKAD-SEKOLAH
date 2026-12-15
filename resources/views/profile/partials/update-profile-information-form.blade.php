@php
    // Aman walau kolom foto belum ada di database (hasilnya null)
    $photoPath = data_get($user, 'profile_photo_path');
    $photoUrl = $photoPath ? asset('storage/' . $photoPath) : null;
@endphp

<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post"
          action="{{ route('profile.update') }}"
          enctype="multipart/form-data"
          class="mt-6"
          x-data="{
              preview: @js($photoUrl),
              remove: false,
              pick(event) {
                  const file = event.target.files[0];
                  if (!file) return;
                  this.preview = URL.createObjectURL(file);
                  this.remove = false;
              },
              clear() {
                  this.preview = null;
                  this.remove = true;
                  this.$refs.photo.value = '';
              }
          }">
        @csrf
        @method('patch')

        <input type="hidden" name="remove_photo" :value="remove ? 1 : 0">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-6">

            {{-- FOTO PROFIL --}}
            <div>
                <x-input-label for="photo" value="Foto Profil" />

                <div class="mt-3 flex flex-wrap items-center gap-4">

                    <div class="h-[88px] w-[88px] shrink-0 overflow-hidden rounded-xl
                                border-2 border-blue-950 bg-slate-100
                                flex items-center justify-center">
                        <template x-if="preview">
                            <img :src="preview" alt="Foto profil"
                                 class="h-full w-full object-cover">
                        </template>

                        <template x-if="!preview">
                            <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.5"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 8a2 2 0 012-2h1.5l1-1.5h9l1 1.5H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                                <circle cx="12" cy="12.5" r="3.25"/>
                            </svg>
                        </template>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <input x-ref="photo" id="photo" name="photo" type="file"
                                   accept="image/png,image/jpeg" class="hidden"
                                   @change="pick($event)">

                            <button type="button" @click="$refs.photo.click()"
                                    class="inline-flex items-center gap-2 rounded-lg bg-blue-950
                                           px-4 py-2.5 text-sm font-semibold text-white
                                           hover:bg-blue-900 transition">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3M12 4v12M7 9l5-5 5 5"/>
                                </svg>
                                Unggah Foto Profil
                            </button>

                            <button type="button" @click="clear()"
                                    class="rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                           text-sm font-semibold text-slate-700
                                           hover:bg-slate-50 transition">
                                Hapus
                            </button>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">JPG, PNG maksimal 2 MB</p>
                    </div>
                </div>

                <x-input-error class="mt-2" :messages="$errors->get('photo')" />
            </div>

            {{-- NAMA & EMAIL --}}
            <div class="space-y-5">
                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" type="text"
                                  class="mt-1 block w-full rounded-lg border-slate-300 px-4 py-2.5"
                                  :value="old('name', $user->name)"
                                  required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email"
                                  class="mt-1 block w-full rounded-lg border-slate-300 px-4 py-2.5"
                                  :value="old('email', $user->email)"
                                  required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div>
                            <p class="text-sm mt-2 text-slate-800">
                                Alamat email Anda belum diverifikasi.

                                <button form="send-verification"
                                        class="underline text-sm text-slate-600 hover:text-slate-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Klik di sini untuk mengirim ulang email verifikasi.
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="lg:col-span-2 flex items-center gap-4">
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
                    Simpan Perubahan
                </button>

                @if (session('status') === 'profile-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-slate-600"
                    >Tersimpan.</p>
                @endif
            </div>

        </div>
    </form>
</section>