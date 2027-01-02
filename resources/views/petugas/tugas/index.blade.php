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

    {{-- Pill Filter --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap items-center gap-1.5"
             data-pill-filter-group="[data-petugas-card]"
             data-pill-counter="petugas-task-count"
             data-pill-empty="petugas-empty-state">
            @foreach ($filters as $key => $label)
                <button type="button" data-pill-status="{{ $key }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition cursor-pointer {{ $key === 'all' ? 'bg-brand text-white border-brand' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <span class="text-xs text-slate-500">Menampilkan <strong id="petugas-task-count">{{ count($tasks) }}</strong> tugas</span>
    </div>

    {{-- Card Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($tasks as $t)
            <div data-petugas-card data-status="{{ $t['status'] }}"
                 class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between">
                        <x-status-badge :status="$t['status']" />
                        <span class="text-[11px] text-slate-400">{{ $t['created_at'] }}</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mt-2.5">{{ $t['judul'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $t['deskripsi'] }}</p>
                    <div class="mt-2.5 text-[11px] font-medium text-slate-600 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $t['lokasi'] }}</span>
                    </div>
                </div>
                <a href="{{ route('petugas.tugas.show', $t['id']) }}"
                   class="w-full py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold text-center transition block">
                    Buka Detail &amp; Perbarui Status
                </a>
            </div>
        @endforeach

        <div id="petugas-empty-state" class="hidden col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
            Tidak ada tugas pada filter status ini.
        </div>
    </div>
@endsection
