@extends('layouts.app')

@section('title', 'Detail Laporan Admin #' . $report->id)
@section('page_title', 'Detail & Verifikasi Laporan')
@section('page_subtitle', 'Periksa laporan, terima atau tolak, edit, atau tugaskan petugas lapangan')

@section('content')
    @php
        $rejectedEntry = $report->riwayat->firstWhere('status', 'ditolak');
    @endphp

    @if ($errors->any())
        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>{{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400">ID Laporan #{{ $report->id }}</span>
            <button type="button" data-open-modal="modal-edit-laporan"
                    class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-xs font-semibold transition cursor-pointer">
                Edit
            </button>
            <button type="button"
                    data-confirm-delete
                    data-delete-url="{{ route('laporan.destroy', $report) }}"
                    data-delete-title="Laporan #{{ $report->id }} - {{ $report->judul }}"
                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold transition cursor-pointer">
                Hapus
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left: Report Info + Admin Action Panel --}}
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <x-status-badge :status="$report->status" />
                    <span class="text-xs text-slate-400">{{ $report->created_at?->format('d M Y, H:i') }}</span>
                </div>

                <h2 class="text-lg font-extrabold text-slate-900">{{ $report->judul }}</h2>
                @if ($report->deskripsi)
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $report->deskripsi }}</p>
                @else
                    <p class="text-xs text-slate-400 italic mt-2">Tidak ada detail deskripsi tambahan.</p>
                @endif

                <div class="mt-4">
                    <x-photo-thumb :report="$report" height="h-56" />
                </div>

                @if ($rejectedEntry)
                    <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                        <div class="font-bold">Alasan Penolakan:</div>
                        <p class="mt-0.5">{{ $rejectedEntry->catatan }}</p>
                    </div>
                @endif

                <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 block">Lokasi</span>
                        <strong class="text-slate-800">
                            {{ $report->lokasi_label }}
                        </strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Pelapor</span>
                        <strong class="text-slate-800">
                            {{ $report->pelapor?->nama ?? '-' }}
                            @if ($report->pelapor?->nim) ({{ $report->pelapor->nim }}) @endif
                        </strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Petugas</span>
                        <strong class="text-slate-800">{{ $report->petugas?->nama ?? 'Belum ditugaskan' }}</strong>
                    </div>
                </div>
            </div>

            {{-- Conditional Admin Actions --}}
            @if ($report->status === 'verifikasi')
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-1">Tindakan Verifikasi Admin</h3>
                    <p class="text-xs text-amber-800 mb-3">Periksa foto dan deskripsi laporan sebelum menerima atau menolak.</p>
                    <div class="flex flex-wrap gap-2">
                        <form action="{{ route('laporan.update', $report) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="diterima" />
                            <input type="hidden" name="catatan" value="Laporan diterima" />
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer">
                                <span>Terima Laporan</span>
                            </button>
                        </form>
                        <button type="button" data-open-modal="reject-modal"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer">
                            <span>Tolak (Wajib Alasan)</span>
                        </button>
                    </div>
                </div>
            @elseif (in_array($report->status, ['diterima', 'progress'], true))
                <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold text-sky-900 uppercase tracking-wider mb-1">
                        {{ $report->petugas ? 'Ganti Petugas Lapangan' : 'Tugaskan Petugas' }}
                    </h3>
                    <p class="text-xs text-sky-800 mb-3">Penugasan boleh dilakukan atau diganti selama status belum <strong>Selesai</strong>.</p>
                    <form action="{{ route('laporan.update', $report) }}" method="POST"
                          class="flex flex-col sm:flex-row gap-2">
                        @csrf
                        @method('PUT')
                        <select name="id_petugas" required class="flex-1 px-3 py-2 rounded-xl border border-sky-300 bg-white text-xs font-semibold text-slate-800">
                            <option value="">-- Pilih Petugas --</option>
                            @foreach ($petugasList as $p)
                                <option value="{{ $p->id }}" {{ $report->id_petugas === $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} ({{ $p->alamat ?? $p->email }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shrink-0 transition cursor-pointer">
                            Simpan Penugasan
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Right: Timeline --}}
        <div class="lg:col-span-5">
            <x-timeline :riwayat="$report->riwayat" />
        </div>
    </div>
@endsection

@push('modals')
    {{-- Modal Tolak --}}
    <div id="reject-modal" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Tolak Laporan</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Alasan penolakan wajib diisi agar mahasiswa mengetahui perbaikannya.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('laporan.update', $report) }}" method="POST" class="flex flex-col min-h-0">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="ditolak" />
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="reject-catatan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="reject-catatan" name="catatan" rows="3" required
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                  placeholder="Contoh: Foto tidak jelas sehingga kerusakan tidak bisa diverifikasi."></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Laporan (Admin) --}}
    <div id="modal-edit-laporan" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Edit Laporan</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui rincian informasi atau foto bukti laporan.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('laporan.update', $report) }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="edit-lap-judul" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Kerusakan <span class="text-rose-500">*</span>
                        </label>
                        <input id="edit-lap-judul" type="text" name="judul" required value="{{ $report->judul }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
                    </div>
                    <x-lokasi-picker :lokasis="$lokasis" :selected-lokasi-id="old('id_lokasi', $report->id_lokasi)" :ruangan="old('ruangan', $report->ruangan)" prefix="edit-adm" />
                    <div>
                        <label for="edit-lap-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Detail Deskripsi <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea id="edit-lap-deskripsi" name="deskripsi" rows="3"
                                  placeholder="Tambahkan detail kondisi kerusakan bila perlu..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand">{{ $report->deskripsi }}</textarea>
                    </div>
                    <div>
                        <label for="edit-lap-foto" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Ganti Foto <span class="text-slate-400 font-normal">(Opsional, JPG/PNG maks 2MB)</span>
                        </label>
                        <div class="p-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/80">
                            <input id="edit-lap-foto" type="file" name="foto" accept="image/*"
                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand file:text-white file:font-semibold file:cursor-pointer cursor-pointer" />
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endpush
