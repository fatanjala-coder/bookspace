@extends('layouts.app')

@section('title', 'Profile')
@section('subtitle', 'Pengaturan akun dan preferensi Anda')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <!-- Profile Header -->
        <div class="card flex items-center gap-4 p-5 sm:p-6">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-100 font-display text-2xl font-bold text-brand-700">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <h2 class="truncate font-display text-xl font-bold text-ink">{{ $user->name }}</h2>
                <p class="truncate text-sm text-stone-500">{{ $user->email }}</p>
                <p class="mt-1 text-xs text-stone-400">Bergabung {{ $user->created_at->translatedFormat('d F Y') }} &middot; {{ $user->books()->count() }} buku</p>
            </div>
        </div>

        <!-- Update Profile Information -->
        <div class="card p-5 sm:p-7">
            <h3 class="font-display text-lg font-bold text-ink">Informasi Profil</h3>
            <p class="mt-1 text-sm text-stone-500">Perbarui nama dan alamat email akun Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="field-label">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" class="field-input @error('name') border-rose-400 @enderror">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="field-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="field-input @error('email') border-rose-400 @enderror">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="card p-5 sm:p-7">
            <h3 class="font-display text-lg font-bold text-ink">Ubah Password</h3>
            <p class="mt-1 text-sm text-stone-500">Kosongkan jika tidak ingin mengganti password.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="field-label">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                        class="field-input @error('current_password') border-rose-400 @enderror">
                    @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="field-label">Password Baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            class="field-input @error('password') border-rose-400 @enderror">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="field-label">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                            class="field-input">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-secondary">Perbarui Password</button>
                </div>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="card border-rose-200/70 p-5 sm:p-7">
            <h3 class="font-display text-lg font-bold text-rose-700">Hapus Akun</h3>
            <p class="mt-1 text-sm text-stone-500">Menghapus akun akan menghapus seluruh koleksi buku Anda secara permanen.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end"
                data-confirm="Seluruh koleksi buku dan akun Anda akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
                data-confirm-title="Hapus Akun?">
                @csrf
                @method('DELETE')
                <div class="flex-1">
                    <label for="delete_password" class="field-label">Konfirmasi dengan Password</label>
                    <input id="delete_password" name="password" type="password" required autocomplete="current-password"
                        class="field-input @error('password') border-rose-400 @enderror">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-danger w-fit">Hapus Akun Saya</button>
            </form>
        </div>
    </div>
@endsection
