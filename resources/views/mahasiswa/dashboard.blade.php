@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')
@section('page_subtitle', 'Sistem Pelaporan Kerusakan Fasilitas Kampus')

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
        $statusCards = [
            'verifikasi' => ['label' => 'Verifikasi', 'dot' => 'bg-amber-500', 'desc' => 'Menunggu diperiksa admin'],
            'diterima'   => ['label' => 'Diterima',   'dot' => 'bg-sky-500',   'desc' => 'Valid, menunggu dikerjakan'],
            'progress'   => ['label' => 'Progress',   'dot' => 'bg-indigo-500','desc' => 'Sedang dikerjakan petugas'],
            'selesai'    => ['label' => 'Selesai',    'dot' => 'bg-emerald-500','desc' => 'Perbaikan tuntas'],
            'ditolak'    => ['label' => 'Ditolak',    'dot' => 'bg-rose-500',  'desc' => 'Tidak diproses (ada alasan)'],
        ];
    @endphp

    {{-- Welcome Banner --}}
    <div class="bg-brand-soft border border-slate-200/80 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Halo, {{ auth()->user()->nama }} 👋</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pantau perkembangan laporan kerusakan fasilitas kampus Anda di sini.</p>
        </div>
        <a href="{{ route('mahasiswa.laporan.create') }}"
           class="px-4 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 shadow-xs shrink-0 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Buat Laporan Kerusakan</span>
        </a>
    </div>

    {{-- 5 Status Stat Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
        @foreach ($statusCards as $key => $meta)
            <a href="{{ route('mahasiswa.laporan.index', ['status' => $key]) }}"
               class="bg-white rounded-xl p-3.5 border border-slate-200 shadow-xs hover:border-slate-300 transition block">
                <div class="flex items-center justify-between mb-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $meta['dot'] }}"></span>
                    <span class="text-[11px] font-medium text-slate-500">{{ $meta['label'] }}</span>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ (int) ($statusCounts[$key] ?? 0) }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5 truncate">{{ $meta['desc'] }}</div>
            </a>
        @endforeach
    </div>

    {{-- Recent Reports Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900">Laporan Terbaru Saya</h3>
            <a href="{{ route('mahasiswa.laporan.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Nama Kerusakan &amp; Lokasi</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Petugas</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($reports as $r)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $r->judul }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $r->lokasi_label }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <x-status-badge :status="$r->status" />
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                @if ($r->petugas)
                                    {{ $r->petugas->nama }}
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('mahasiswa.laporan.show', $r) }}"
                                   class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition inline-block">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-xs text-slate-400">
                                Anda belum membuat laporan. <a href="{{ route('mahasiswa.laporan.create') }}" class="text-brand font-semibold hover:underline">Buat laporan pertama</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
