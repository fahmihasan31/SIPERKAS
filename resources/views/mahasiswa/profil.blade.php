@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Pengaturan Profil')
@section('page_subtitle', 'Perbarui nama, alamat, atau password akun mahasiswa')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="font-bold text-base text-slate-900 mb-1">Informasi Akun</h2>
        <p class="text-xs text-slate-500 mb-5">Perbarui nama, alamat, atau password akun mahasiswa.</p>

        <form action="#" method="POST"
              data-demo-form
              data-demo-message="Perubahan profil berhasil disimpan"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" required value="{{ $currentUser['nama'] }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email (Tidak diubah)</label>
                    <input type="email" id="email" value="{{ $currentUser['email'] }}" disabled
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm" />
                </div>
                <div>
                    <label for="nim" class="block text-xs font-semibold text-slate-700 mb-1">NIM</label>
                    <input type="text" id="nim" value="{{ $currentUser['nim'] }}" disabled
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm" />
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat *</label>
                <input type="text" id="alamat" name="alamat" required value="{{ $currentUser['alamat'] }}"
                       placeholder="Alamat domisili"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Opsional)</label>
                <input type="password" id="password" name="password"
                       placeholder="Kosongkan jika tidak ingin mengubah"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>

            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
