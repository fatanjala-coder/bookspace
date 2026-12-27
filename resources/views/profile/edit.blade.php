@extends('layouts.app')

@section('title', 'Settings')
@section('subtitle', 'Profil publik, akun, dan preferensi Anda')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:p-6">
            @if ($user->profile_photo_url)
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="h-16 w-16 shrink-0 rounded-2xl object-cover">
            @else
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-brand-100 font-display text-2xl font-bold text-brand-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
            @endif
            <div class="min-w-0 flex-1">
                <h2 class="truncate font-display text-xl font-bold text-ink">{{ $user->name }}</h2>
                <p class="truncate text-sm text-stone-500">{{ '@'.$user->username }} · {{ $user->email }}</p>
                <p class="mt-1 text-xs text-stone-400">Bergabung {{ $user->created_at->translatedFormat('d F Y') }} &middot; {{ $user->books()->count() }} buku</p>
            </div>
            <a href="{{ route('users.show', $user) }}" class="btn-secondary w-fit">View Public Profile</a>
        </div>

        <div class="card p-5 sm:p-7">
            <h3 class="font-display text-lg font-bold text-ink">Informasi Profil</h3>
            <p class="mt-1 text-sm text-stone-500">Atur identitas akun dan profil publik Anda. Email tidak ditampilkan di profil publik.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="field-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" class="field-input @error('name') border-rose-400 @enderror">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="username" class="field-label">Username</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-stone-400">@</span>
                            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required minlength="3" maxlength="30" class="field-input pl-8 @error('username') border-rose-400 @enderror">
                        </div>
                        @error('username') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="field-label">Email (pribadi)</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="field-input @error('email') border-rose-400 @enderror">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bio" class="field-label">Bio Singkat <span class="font-normal text-stone-400">(opsional)</span></label>
                    <textarea id="bio" name="bio" rows="3" maxlength="280" class="field-input @error('bio') border-rose-400 @enderror" placeholder="Ceritakan sedikit tentang selera baca Anda...">{{ old('bio', $user->bio) }}</textarea>
                    <p class="mt-1.5 text-xs text-stone-400">Maks. 280 karakter. Ditampilkan di profil publik.</p>
                    @error('bio') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile_photo" class="field-label">Foto Profil <span class="font-normal text-stone-400">(opsional)</span></label>
                    <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                    @error('profile_photo') <p class="field-error">{{ $message }}</p> @enderror
                    @if ($user->profile_photo_path)
                        <label class="mt-2 inline-flex items-center gap-2 text-xs font-medium text-rose-600">
                            <input type="checkbox" name="remove_profile_photo" value="1" class="h-4 w-4 rounded border-stone-300 text-rose-600 focus:ring-rose-500">
                            Hapus foto profil saat ini
                        </label>
                    @endif
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>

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
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="field-input">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-secondary">Perbarui Password</button>
                </div>
            </form>
        </div>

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
