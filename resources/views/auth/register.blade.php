@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h1 class="font-display text-3xl font-bold text-ink">Buat akun baru</h1>
    <p class="mt-2 text-sm text-stone-500">Mulai bangun koleksi buku pribadi Anda hari ini.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="name" class="field-label">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Nama Anda" class="field-input @error('name') border-rose-400 @enderror">
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="field-label">Username <span class="font-normal text-stone-400">(opsional)</span></label>
            <div class="relative">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-stone-400">@</span>
                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username"
                    placeholder="nama_pengguna" class="field-input pl-8 @error('username') border-rose-400 @enderror" minlength="3" maxlength="30">
            </div>
            <p class="mt-1.5 text-xs text-stone-400">Huruf, angka, dan underscore. Akan dibuat otomatis bila dikosongkan.</p>
            @error('username')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                placeholder="nama@email.com" class="field-input @error('email') border-rose-400 @enderror">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                placeholder="Minimal 8 karakter" class="field-input @error('password') border-rose-400 @enderror">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                placeholder="Ulangi password" class="field-input">
        </div>

        <button type="submit" class="btn-primary w-full py-3">
            Daftar & Mulai Mengelola
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-stone-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Masuk di sini</a>
    </p>
@endsection
