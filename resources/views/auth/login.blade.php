@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Masuk menggunakan akun Admin, Petugas, atau Mahasiswa SIPERKAS Anda.</p>

    @if ($errors->any())
        <div class="mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3.5 py-2.5 rounded-xl border @error('email') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                   placeholder="nama@kampus.ac.id" />
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
            <div class="relative">
                <input type="password" id="password" name="password" required
                       class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border @error('password') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                       placeholder="••••••••" />
                <button type="button" data-toggle-password="password" aria-label="Tampilkan password"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-brand hover-bg-brand text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            <span>Masuk ke SIPERKAS</span>
        </button>
    </form>

    <p class="mt-6 text-center text-xs sm:text-sm text-slate-600">
        Mahasiswa belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline ml-1">Daftar</a>
    </p>
@endsection
