@extends('layouts.app')

@section('title', 'Buat Laporan Kerusakan')
@section('page_title', 'Buat Laporan Kerusakan')
@section('page_subtitle', 'Laporkan kerusakan fasilitas kampus lengkap dengan foto dan lokasi')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-7">
        <div class="mb-5">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Form Laporan Kerusakan Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Status awal otomatis menjadi <strong>Verifikasi</strong> dan akan diperiksa oleh Admin.
            </p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data"
              data-demo-form
              data-demo-message="Laporan berhasil dikirim (Status: Verifikasi)"
              data-demo-redirect="{{ route('mahasiswa.laporan.index') }}"
              class="space-y-4">
            @csrf

            <div>
                <label for="judul" class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Kerusakan *</label>
                <input type="text" id="judul" name="judul" required
                       placeholder="Contoh: Proyektor ruang kelas buram"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="id_lokasi" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi (Gedung - Lantai - Ruangan) *</label>
                    <select id="id_lokasi" name="id_lokasi" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                        @foreach ($lokasis as $l)
                            <option value="{{ $l['id'] }}">{{ $l['gedung'] }} - Lt.{{ $l['lantai'] }} - {{ $l['ruangan'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Kerusakan *</label>
                    <select id="id_kategori" name="id_kategori" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                        @foreach ($kategoris as $k)
                            <option value="{{ $k['id'] }}">{{ $k['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="foto" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Bukti Kerusakan *</label>
                <label for="foto" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-xl p-5 bg-slate-50 hover:bg-slate-100/70 cursor-pointer transition text-center">
                    <div id="create-photo-placeholder" class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-slate-400 mb-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-700">Klik untuk pilih foto (JPG/PNG, maks 2MB)</span>
                        <span class="text-[11px] text-slate-400 mt-0.5">Pastikan foto jelas agar tidak ditolak saat verifikasi</span>
                    </div>
                    <img id="create-photo-preview" src="" alt="Preview Foto" class="hidden max-h-56 rounded-xl object-cover border border-slate-200" />
                    <span id="create-photo-filename" class="hidden mt-2 text-xs font-semibold text-brand"></span>
                    <input type="file" id="foto" name="foto" accept="image/*" class="hidden"
                           data-image-input
                           data-image-preview="create-photo-preview"
                           data-image-placeholder="create-photo-placeholder"
                           data-image-filename="create-photo-filename" />
                </label>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap *</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required
                          placeholder="Jelaskan kondisi kerusakan secara singkat dan jelas..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <a href="{{ route('mahasiswa.laporan.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs sm:text-sm font-semibold shadow-xs transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <span>Kirim Laporan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
