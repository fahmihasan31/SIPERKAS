@extends('layouts.guest')

@section('title', 'Registrasi Mahasiswa')

@section('content')
    <h2 class="text-2xl font-bold text-slate-900">Registrasi Akun Mahasiswa</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Pendaftaran mandiri khusus mahasiswa. Lengkapi data diri Anda.</p>

    @if ($errors->any())
        <div class="mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="mt-5 space-y-3.5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required autofocus
                       class="w-full px-3 py-2 rounded-xl border @error('nama') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                       placeholder="Contoh: Rina Sari" />
                @error('nama') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="nim" class="block text-xs font-semibold text-slate-700 mb-1">NIM *</label>
                <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required
                       class="w-full px-3 py-2 rounded-xl border @error('nim') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                       placeholder="2021101003" />
                @error('nim') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-3 py-2 rounded-xl border @error('email') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                   placeholder="rina@student.kampus.ac.id" />
            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat *</label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" required
                   class="w-full px-3 py-2 rounded-xl border @error('alamat') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                   placeholder="Jl. Mulyorejo No. 12, Surabaya" />
            @error('alamat') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="reg_password" class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                <div class="relative">
                    <input type="password" id="reg_password" name="password" required minlength="8"
                           class="w-full pl-3 pr-9 py-2 rounded-xl border @error('password') border-rose-400 @else border-slate-300 @enderror text-sm ring-brand"
                           placeholder="Minimal 8 karakter" />
                    <button type="button" data-toggle-password="reg_password" aria-label="Tampilkan password"
                            class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           class="w-full pl-3 pr-9 py-2 rounded-xl border border-slate-300 text-sm ring-brand"
                           placeholder="Ulangi password" />
                    <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password"
                            class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-brand hover-bg-brand text-white font-semibold text-sm shadow-xs transition cursor-pointer">
            Daftar Sekarang
        </button>
    </form>

    <p class="mt-6 text-center text-xs sm:text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline ml-1">Login</a>
    </p>
@endsection
