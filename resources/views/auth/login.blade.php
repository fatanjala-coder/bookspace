@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h1 class="font-display text-3xl font-bold text-ink">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-stone-500">Masuk untuk mengakses koleksi buku pribadi Anda.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                placeholder="nama@email.com" class="field-input @error('email') border-rose-400 @enderror">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                placeholder="Masukkan password" class="field-input @error('password') border-rose-400 @enderror">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm text-stone-600">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-500">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full py-3">
            Masuk ke Bookspace
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-stone-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700">Buat akun baru</a>
    </p>

    <div class="mt-6 rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-xs text-stone-500">
        <span class="font-semibold text-stone-700">Akun demo:</span> demo@bookspace.test &middot; password
    </div>
@endsection
