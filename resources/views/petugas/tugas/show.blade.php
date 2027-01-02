@extends('layouts.app')

@section('title', 'Detail Tugas #' . $report->id)
@section('page_title', 'Detail Tugas Penanganan')
@section('page_subtitle', 'Lihat detail kerusakan dan perbarui progres perbaikan')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>{{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="mb-4 flex items-center justify-between gap-2">
        <a href="{{ route('petugas.tugas.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar Tugas</span>
        </a>
        <span class="text-xs text-slate-400">ID Laporan #{{ $report->id }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left: Info + Update Progres Form --}}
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

            {{-- Form Update Progres Petugas (Aktif saat status diterima / progress) --}}
            @if (in_array($report->status, ['diterima', 'progress'], true))
                <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold text-indigo-900 uppercase tracking-wider mb-2">Perbarui Progres Perbaikan</h3>
                    <form action="{{ route('laporan.update', $report) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-indigo-900 mb-1">Ubah Status Ke *</label>
                                <select name="status" required class="w-full px-3 py-2 rounded-xl border border-indigo-200 bg-white text-xs font-semibold">
                                    <option value="progress" {{ $report->status === 'diterima' ? 'selected' : '' }}>Progress</option>
                                    <option value="selesai" {{ $report->status === 'progress' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-indigo-900 mb-1">Foto Bukti (Opsional, maks 2MB)</label>
                                <input type="file" name="foto_bukti" accept="image/jpeg,image/png"
                                       class="w-full px-2.5 py-1.5 rounded-xl border border-indigo-200 bg-white text-xs file:mr-2 file:py-0.5 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-100 file:text-indigo-700" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-indigo-900 mb-1">Catatan Penanganan *</label>
                            <textarea name="catatan" rows="2" required
                                      placeholder="Tuliskan tindakan perbaikan yang dilakukan..."
                                      class="w-full px-3 py-2 rounded-xl border border-indigo-200 bg-white text-xs ring-brand">{{ old('catatan') }}</textarea>
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition cursor-pointer">
                            Simpan &amp; Catat ke Riwayat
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
