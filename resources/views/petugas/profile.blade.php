@extends('layouts.app')

@section('title', 'Profil Petugas')
@section('page_title', 'Pengaturan Profil Petugas')
@section('page_subtitle', 'Perbarui nama, alamat, atau password akun petugas')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="font-bold text-base text-slate-900 mb-1">Informasi Akun</h2>
        <p class="text-xs text-slate-500 mb-5">Perbarui nama, alamat, atau password akun petugas.</p>

        <form action="#" method="POST" data-demo-form data-demo-message="Perubahan profil petugas berhasil disimpan" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="nama" required value="{{ $currentUser['nama'] }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email (Tidak diubah)</label>
                <input type="email" value="{{ $currentUser['email'] }}" disabled class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat *</label>
                <input type="text" name="alamat" required value="{{ $currentUser['alamat'] }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs cursor-pointer">Simpan Perubahan</button>
        </form>
    </div>
@endsection
