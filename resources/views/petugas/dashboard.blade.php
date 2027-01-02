@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas Lapangan')
@section('page_subtitle', 'Ringkasan penugasan perbaikan fasilitas kampus')

@section('content')
    @php
        $myTasks = collect($tasks);
        $cDiterima = $myTasks->where('status', 'diterima')->count();
        $cProgress = $myTasks->where('status', 'progress')->count();
        $cSelesai  = $myTasks->where('status', 'selesai')->count();
    @endphp

    {{-- 3 KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tugas Baru (Diterima)</span>
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cDiterima }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Siap mulai dikerjakan</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Sedang Progress</span>
                <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cProgress }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Dalam proses perbaikan</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tugas Selesai</span>
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cSelesai }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Perbaikan tuntas</div>
        </div>
    </div>

    {{-- Assigned Tasks List --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900">Daftar Penugasan untuk {{ $currentUser['nama'] }}</h3>
            <a href="{{ route('petugas.tugas.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($tasks as $t)
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50 transition">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$t['status']" />
                            <span class="text-xs font-semibold text-slate-400">{{ $t['kategori'] }}</span>
                        </div>
                        <h4 class="font-bold text-sm text-slate-900 mt-1.5">{{ $t['judul'] }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $t['lokasi'] }} &bull; Dilaporkan {{ $t['created_at'] }}</p>
                    </div>
                    <a href="{{ route('petugas.tugas.show', $t['id']) }}"
                       class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shrink-0 text-center transition">
                        Update Penanganan
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Belum ada tugas yang ditugaskan.</div>
            @endforelse
        </div>
    </div>
@endsection
