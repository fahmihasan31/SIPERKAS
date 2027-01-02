@extends('layouts.app')

@section('title', 'Tugas Saya')
@section('page_title', 'Daftar Tugas Penanganan')
@section('page_subtitle', 'Laporan kerusakan fasilitas yang ditugaskan kepada Anda')

@section('content')
    @php
        $filters = [
            'all'      => 'Semua Tugas',
            'diterima' => 'Diterima',
            'progress' => 'Progress',
            'selesai'  => 'Selesai',
        ];
    @endphp

    {{-- Server-side Pill Filter + Search --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($filters as $key => $label)
                <a href="{{ route('petugas.tugas.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => request('q')])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition {{ $activeStatus === $key ? 'bg-brand text-white border-brand' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('petugas.tugas.index') }}" class="flex items-center gap-2">
            @if ($activeStatus !== 'all')
                <input type="hidden" name="status" value="{{ $activeStatus }}" />
            @endif
            <div class="relative flex-1 sm:w-56">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari tugas..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs ring-brand" />
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">Cari</button>
            @if (request()->filled('q') || $activeStatus !== 'all')
                <a href="{{ route('petugas.tugas.index') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600">Reset</a>
            @endif
        </form>
    </div>

    {{-- Card Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($tasks as $t)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between">
                        <x-status-badge :status="$t->status" />
                        <span class="text-[11px] text-slate-400">{{ $t->created_at?->format('d M Y, H:i') }}</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mt-2.5">{{ $t->judul }}</h3>
                    @if ($t->deskripsi)
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $t->deskripsi }}</p>
                    @endif
                    <div class="mt-2.5 text-[11px] font-medium text-slate-600 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 bg-slate-100 px-2 py-0.5 rounded-md">
                            <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $t->lokasi_label }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('petugas.tugas.show', $t) }}"
                   class="w-full py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold text-center transition block">
                    Buka Detail &amp; Perbarui Status
                </a>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center">
                <p class="text-sm font-semibold text-slate-700">Tidak ada tugas ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Belum ada tugas pada filter status atau kata kunci ini.</p>
            </div>
        @endforelse
    </div>

    @if ($tasks->hasPages())
        <div class="mt-5">
            {{ $tasks->links() }}
        </div>
    @endif
@endsection
