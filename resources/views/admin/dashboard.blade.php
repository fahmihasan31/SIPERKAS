@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin SIPERKAS')
@section('page_subtitle', 'Ringkasan laporan, status verifikasi, penugasan petugas, dan kinerja petugas')

@section('content')

    {{-- 4 Priority Alert KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Total Laporan</span>
                <span class="p-2 rounded-xl bg-brand-soft text-brand">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ $total }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Semua status tercatat</div>
        </div>

        <div class="bg-amber-50/70 rounded-2xl p-4 border border-amber-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-amber-800">Perlu Diverifikasi</span>
                <span class="p-2 rounded-xl bg-amber-100 text-amber-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-amber-900 mt-2">{{ $perluVerifikasi }}</div>
            <a href="{{ route('admin.laporan.index', ['status' => 'verifikasi']) }}" class="text-[11px] font-semibold text-amber-700 hover:underline mt-0.5 inline-block">Periksa sekarang &rarr;</a>
        </div>

        <div class="bg-sky-50/70 rounded-2xl p-4 border border-sky-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-sky-800">Perlu Ditugaskan</span>
                <span class="p-2 rounded-xl bg-sky-100 text-sky-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-sky-900 mt-2">{{ $perluDitugaskan }}</div>
            <a href="{{ route('admin.laporan.index', ['belum_ditugaskan' => 1]) }}" class="text-[11px] font-semibold text-sky-700 hover:underline mt-0.5 inline-block">Pilih petugas &rarr;</a>
        </div>

        <div class="bg-emerald-50/70 rounded-2xl p-4 border border-emerald-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-emerald-800">Selesai Diperbaiki</span>
                <span class="p-2 rounded-xl bg-emerald-100 text-emerald-700">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-900 mt-2">{{ $countSelesai }}</div>
            <div class="text-[11px] text-emerald-700 mt-0.5">{{ $countProgress }} sedang dalam Progress</div>
        </div>
    </div>

    {{-- Ringkasan per Status & Tabel Beban Kerja Petugas --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <x-status-bars
            :status-counts="$statusCounts"
            title="Ringkasan per Status"
            subtitle="Jumlah laporan pada tiap tahapan"
            filter-route="admin.laporan.index"
        />

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-bold text-sm text-slate-900 truncate">Beban Kerja Petugas</h3>
                        <p class="text-[11px] text-slate-500 truncate">Jumlah laporan yang dikerjakan tiap petugas</p>
                    </div>
                </div>
                <a href="{{ route('admin.master.index', ['tab' => 'petugas']) }}" class="text-xs font-semibold text-brand hover:underline shrink-0">
                    Kelola &rarr;
                </a>
            </div>

            <div class="overflow-x-auto flex-1 flex flex-col">
                @if ($petugasStats->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                        <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-2.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-700">Belum ada petugas terdaftar</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan akun petugas agar laporan bisa segera ditugaskan.</p>
                        <a href="{{ route('admin.master.index', ['tab' => 'petugas']) }}"
                           class="mt-3 px-3.5 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold transition">
                            + Tambah Petugas
                        </a>
                    </div>
                @else
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4 w-12 text-center font-semibold">No</th>
                                <th class="py-2.5 px-4 font-semibold">Nama Petugas</th>
                                <th class="py-2.5 px-5 text-right font-semibold">Dikerjakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                            @foreach ($petugasStats as $p)
                                @php
                                    $initials = collect(explode(' ', trim($p->nama)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 px-4 text-center text-xs font-medium text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-brand-soft text-brand text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ $initials ?: 'PT' }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-semibold text-slate-900 truncate">{{ $p->nama }}</div>
                                                <div class="text-[11px] text-slate-500 truncate">
                                                    @if (!$p->is_active)
                                                        <span class="text-rose-500 font-medium">Nonaktif</span>
                                                    @else
                                                        {{ $p->tugas_progress }} progress &middot; {{ $p->tugas_selesai }} selesai
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-1 rounded-lg text-xs font-bold tabular-nums {{ $p->total_tugas > 0 ? 'bg-brand-soft text-brand' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $p->total_tugas }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Latest Reports --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900">Laporan Masuk Terbaru</h3>
            <a href="{{ route('admin.laporan.index') }}" class="text-xs font-semibold text-brand hover:underline">Kelola Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="py-3 px-4 w-14 text-center font-semibold">No</th>
                        <th class="py-3 px-4 font-semibold">Laporan</th>
                        <th class="py-3 px-4 font-semibold">Pelapor</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Petugas</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($latestReports as $r)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-center font-medium text-slate-500">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-900">{{ $r->judul }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ $r->lokasi_label }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $r->pelapor?->nama ?? '-' }}</td>
                            <td class="py-3 px-4"><x-status-badge :status="$r->status" /></td>
                            <td class="py-3 px-4 text-xs">
                                @if ($r->petugas)
                                    <span class="font-medium text-slate-800">{{ $r->petugas->nama }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[11px]">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.laporan.show', $r) }}"
                                   class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold transition inline-block">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-xs text-slate-400">Belum ada laporan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
