@extends('layouts.app')

@section('title', 'Edit Laporan #' . $report['id'])
@section('page_title', 'Edit Laporan')
@section('page_subtitle', 'Perbarui Laporan #' . $report['id'] . ' (hanya tersedia saat status Verifikasi)')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-7">
        <div class="flex items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Edit Laporan Kerusakan</h2>
                <p class="text-xs text-slate-500 mt-0.5">ID Laporan #{{ $report['id'] }} &bull; Status: <strong>Verifikasi</strong></p>
            </div>
            <x-status-badge status="verifikasi" />
        </div>

        <form action="#" method="POST" enctype="multipart/form-data"
              data-demo-form
              data-demo-message="Perubahan laporan berhasil disimpan!"
              data-demo-redirect="{{ route('mahasiswa.laporan.show', $report['id']) }}"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="judul" class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Kerusakan *</label>
                <input type="text" id="judul" name="judul" required value="{{ $report['judul'] }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="id_lokasi" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi (Gedung - Lantai - Ruangan) *</label>
                    <select id="id_lokasi" name="id_lokasi" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                        @foreach ($lokasis as $l)
                            <option value="{{ $l['id'] }}" {{ $report['id_lokasi'] === $l['id'] ? 'selected' : '' }}>
                                {{ $l['gedung'] }} - Lt.{{ $l['lantai'] }} - {{ $l['ruangan'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Kerusakan *</label>
                    <select id="id_kategori" name="id_kategori" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                        @foreach ($kategoris as $k)
                            <option value="{{ $k['id'] }}" {{ $report['id_kategori'] === $k['id'] ? 'selected' : '' }}>
                                {{ $k['nama'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="edit_foto" class="block text-xs font-semibold text-slate-700 mb-1.5">Ganti Foto Bukti (Opsional)</label>
                <label for="edit_foto" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-xl p-5 bg-slate-50 hover:bg-slate-100/70 cursor-pointer transition text-center">
                    <div id="edit-photo-placeholder">
                        <span class="text-xs font-semibold text-slate-700 block">Foto saat ini: {{ $report['foto'] }}</span>
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Klik jika ingin mengunggah foto pengganti</span>
                    </div>
                    <img id="edit-photo-preview" src="" alt="Preview Foto Baru" class="hidden max-h-56 rounded-xl object-cover border border-slate-200" />
                    <span id="edit-photo-filename" class="hidden mt-2 text-xs font-semibold text-brand"></span>
                    <input type="file" id="edit_foto" name="foto" accept="image/*" class="hidden"
                           data-image-input
                           data-image-preview="edit-photo-preview"
                           data-image-placeholder="edit-photo-placeholder"
                           data-image-filename="edit-photo-filename" />
                </label>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap *</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand">{{ $report['deskripsi'] }}</textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <a href="{{ route('mahasiswa.laporan.show', $report['id']) }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs sm:text-sm font-semibold shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
