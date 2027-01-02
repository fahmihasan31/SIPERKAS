@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('page_title', 'Daftar Laporan Saya')
@section('page_subtitle', 'Pantau seluruh laporan kerusakan fasilitas yang Anda buat')

@section('topbar_actions')
    <a href="{{ route('mahasiswa.laporan.create') }}"
       class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span class="hidden sm:inline">Lapor Baru</span>
    </a>
@endsection

@section('content')
    @php
        $statuses = [
            'all'        => 'Semua',
            'verifikasi' => 'Verifikasi',
            'diterima'   => 'Diterima',
            'progress'   => 'Progress',
            'selesai'    => 'Selesai',
            'ditolak'    => 'Ditolak',
        ];
    @endphp

    {{-- Server-side Pill Filter + Search Bar --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($statuses as $key => $label)
                <a href="{{ route('mahasiswa.laporan.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => request('q')])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition border {{ $activeStatus === $key ? 'bg-brand text-white border-brand' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('mahasiswa.laporan.index') }}" class="flex items-center gap-2">
            @if ($activeStatus !== 'all')
                <input type="hidden" name="status" value="{{ $activeStatus }}" />
            @endif
            <div class="relative flex-1 sm:w-56">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari laporan..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs ring-brand" />
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">Cari</button>
            @if (request()->filled('q') || $activeStatus !== 'all')
                <a href="{{ route('mahasiswa.laporan.index') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600">Reset</a>
            @endif
        </form>
    </div>

    {{-- 2-Column Card Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($reports as $r)
            @php $canEdit = $r->status === 'verifikasi'; @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs hover:shadow-md transition flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <x-status-badge :status="$r->status" />
                        <span class="text-[11px] text-slate-400">{{ $r->created_at?->format('d M Y, H:i') }}</span>
                    </div>

                    <h3 class="font-bold text-slate-900 text-sm mt-2.5">{{ $r->judul }}</h3>
                    @if ($r->deskripsi)
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $r->deskripsi }}</p>
                    @endif

                    <div class="mt-3 flex flex-wrap gap-2 text-[11px] text-slate-600">
                        <span class="inline-flex items-center gap-1 bg-slate-100 px-2 py-1 rounded-md">
                            <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $r->lokasi_label }}
                        </span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-slate-500">
                        Petugas: <strong class="text-slate-700">{{ $r->petugas?->nama ?? 'Belum ditugaskan' }}</strong>
                    </span>

                    <div class="flex items-center gap-1.5">
                        @if ($canEdit)
                            <a href="{{ route('mahasiswa.laporan.edit', $r) }}" title="Edit (hanya saat Verifikasi)"
                               class="p-1.5 rounded-lg border border-amber-200 text-amber-600 hover:bg-amber-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <button type="button"
                                    data-confirm-delete
                                    data-delete-url="{{ route('laporan.destroy', $r) }}"
                                    data-delete-title="{{ $r->judul }}"
                                    title="Hapus (hanya saat Verifikasi)"
                                    class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        @endif

                        <a href="{{ route('mahasiswa.laporan.show', $r) }}"
                           class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                            Detail &amp; Riwayat
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada laporan pada filter ini</p>
                <p class="text-xs text-slate-400 mt-1">Buat laporan baru atau ubah filter pencarian Anda.</p>
                <a href="{{ route('mahasiswa.laporan.create') }}"
                   class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold transition">
                    + Buat Laporan Baru
                </a>
            </div>
        @endforelse
    </div>

    @if ($reports->hasPages())
        <div class="mt-5">
            {{ $reports->links() }}
        </div>
    @endif

    <p class="mt-4 text-[11px] text-slate-500 flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Sesuai aturan sistem: Mahasiswa hanya bisa mengedit atau menghapus laporan saat status masih <strong>Verifikasi</strong>.</span>
    </p>
@endsection
