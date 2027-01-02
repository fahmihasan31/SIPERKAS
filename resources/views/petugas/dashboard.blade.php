@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas Lapangan')
@section('page_subtitle', 'Ringkasan penugasan perbaikan fasilitas kampus')

@section('content')
    @php
        $cDiterima = (int) ($statusCounts['diterima'] ?? 0);
        $cProgress = (int) ($statusCounts['progress'] ?? 0);
        $cSelesai  = (int) ($statusCounts['selesai'] ?? 0);
    @endphp

    {{-- 3 KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <a href="{{ route('petugas.tugas.index', ['status' => 'diterima']) }}"
           class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs hover:border-slate-300 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tugas Baru (Diterima)</span>
                <span class="w-3 h-3 rounded-full bg-sky-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cDiterima }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Siap mulai dikerjakan</div>
        </a>

        <a href="{{ route('petugas.tugas.index', ['status' => 'progress']) }}"
           class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs hover:border-slate-300 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Sedang Progress</span>
                <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cProgress }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Dalam proses perbaikan</div>
        </a>

        <a href="{{ route('petugas.tugas.index', ['status' => 'selesai']) }}"
           class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs hover:border-slate-300 transition block">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Tugas Selesai</span>
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $cSelesai }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Perbaikan tuntas</div>
        </a>
    </div>

    {{-- Ringkasan per Status & Aktivitas Penanganan Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <x-status-bars
            :status-counts="$statusCounts"
            :statuses="['diterima', 'progress', 'selesai']"
            title="Ringkasan per Status"
            subtitle="Jumlah tugas pada tiap tahapan"
            filter-route="petugas.tugas.index"
        />

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-bold text-sm text-slate-900 truncate">Aktivitas Penanganan Terbaru</h3>
                        <p class="text-[11px] text-slate-500 truncate">Riwayat pembaruan terbaru pada tugas Anda</p>
                    </div>
                </div>
                <a href="{{ route('petugas.tugas.index') }}" class="text-xs font-semibold text-brand hover:underline shrink-0">
                    Tugas Saya &rarr;
                </a>
            </div>

            <div class="flex-1 flex flex-col">
                @if ($recentActivities->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                        <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-2.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-700">Belum ada aktivitas penanganan</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 max-w-xs">
                            Penugasan baru serta catatan progres perbaikan Anda akan muncul di sini.
                        </p>
                    </div>
                @else
                    @php
                        $dotMap = [
                            'verifikasi' => 'bg-amber-500',
                            'diterima'   => 'bg-sky-500',
                            'progress'   => 'bg-indigo-500',
                            'selesai'    => 'bg-emerald-500',
                            'ditolak'    => 'bg-rose-500',
                        ];
                    @endphp
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentActivities as $act)
                            <a href="{{ $act->laporan ? route('petugas.tugas.show', $act->laporan) : route('petugas.tugas.index') }}"
                               class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-50 transition">
                                <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $dotMap[$act->status] ?? 'bg-slate-400' }}"></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-slate-900 truncate">
                                            {{ $act->laporan?->judul ?? 'Tugas #' . $act->id_laporan }}
                                        </span>
                                        <span class="text-[11px] text-slate-400 shrink-0 tabular-nums">
                                            {{ $act->created_at?->format('d M, H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $act->catatan }}</p>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">
                                        Oleh: {{ $act->user?->nama ?? 'Sistem' }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Assigned Tasks List --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900">Daftar Penugasan untuk {{ auth()->user()->nama }}</h3>
            <a href="{{ route('petugas.tugas.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($tasks as $t)
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50 transition">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$t->status" />
                        </div>
                        <h4 class="font-bold text-sm text-slate-900 mt-1.5">{{ $t->judul }}</h4>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $t->lokasi_label }}
                            &bull; Dilaporkan {{ $t->created_at?->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <a href="{{ route('petugas.tugas.show', $t) }}"
                       class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shrink-0 text-center transition">
                        Update Penanganan
                    </a>
                </div>
            @empty
                <div class="p-10 text-center text-xs text-slate-400">Belum ada tugas yang ditugaskan kepada Anda.</div>
            @endforelse
        </div>
    </div>
@endsection
