@extends('layouts.app')

@section('title', 'Detail Laporan #' . $report->id)
@section('page_title', 'Detail Laporan')
@section('page_subtitle', 'Isi laporan, status terkini, nama petugas, dan riwayat penanganan')

@section('content')
    @php
        $canModify = $report->status === 'verifikasi';
        $rejectedEntry = $report->riwayat->firstWhere('status', 'ditolak');
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('mahasiswa.laporan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400">ID Laporan #{{ $report->id }}</span>
            @if ($canModify)
                <a href="{{ route('mahasiswa.laporan.edit', $report) }}"
                   class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-xs font-semibold transition">
                    Edit
                </a>
                <button type="button"
                        data-confirm-delete
                        data-delete-url="{{ route('laporan.destroy', $report) }}"
                        data-delete-title="{{ $report->judul }}"
                        class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold transition cursor-pointer">
                    Hapus
                </button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left: Main Info + Photo + Rejection Reason --}}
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
                    <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-2.5 text-xs text-rose-800">
                            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <div class="font-bold">Alasan Penolakan:</div>
                                <p class="mt-0.5">{{ $rejectedEntry->catatan }}</p>
                            </div>
                        </div>
                        <a href="{{ route('mahasiswa.laporan.create') }}"
                           class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shrink-0 text-center transition">
                            Buat Laporan Baru
                        </a>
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
        </div>

        {{-- Right: Timeline Component --}}
        <div class="lg:col-span-5">
            <x-timeline :riwayat="$report->riwayat" />
        </div>
    </div>
@endsection
