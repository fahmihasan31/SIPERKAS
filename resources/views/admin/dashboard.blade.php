@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin SIPERKAS')
@section('page_subtitle', 'Ringkasan laporan, status verifikasi, penugasan petugas, dan statistik kategori')

@section('content')
    @php
        $all = collect($reports);
        $total = $all->count();
        $perluVerifikasi = $all->where('status', 'verifikasi')->count();
        $perluDitugaskan = $all->where('status', 'diterima')->whereNull('petugas')->count();
        $countProgress = $all->where('status', 'progress')->count();
        $countSelesai = $all->where('status', 'selesai')->count();

        $statusMeta = [
            'verifikasi' => ['label' => 'Verifikasi', 'dot' => 'bg-amber-500'],
            'diterima'   => ['label' => 'Diterima',   'dot' => 'bg-sky-500'],
            'ditolak'    => ['label' => 'Ditolak',    'dot' => 'bg-rose-500'],
            'progress'   => ['label' => 'Progress',   'dot' => 'bg-indigo-500'],
            'selesai'    => ['label' => 'Selesai',    'dot' => 'bg-emerald-500'],
        ];

        $katStats = collect($kategoris)->map(fn ($k) => [
            'nama' => $k['nama'],
            'count' => $all->where('id_kategori', $k['id'])->count(),
        ]);
        $maxKat = max($katStats->max('count') ?? 1, 1);
    @endphp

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
            <a href="{{ route('admin.laporan.index') }}" class="text-[11px] font-semibold text-amber-700 hover:underline mt-0.5 inline-block">Periksa sekarang &rarr;</a>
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
            <a href="{{ route('admin.laporan.index') }}" class="text-[11px] font-semibold text-sky-700 hover:underline mt-0.5 inline-block">Pilih petugas &rarr;</a>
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

    {{-- Breakdown Bars (Status & Kategori) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <h3 class="font-bold text-sm text-slate-900 mb-3.5">Ringkasan per Status</h3>
            <div class="space-y-2.5">
                @foreach ($statusMeta as $k => $m)
                    @php
                        $cnt = $all->where('status', $k)->count();
                        $pct = $total ? round(($cnt / $total) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">{{ $m['label'] }}</span>
                            <span class="font-bold text-slate-900">{{ $cnt }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $m['dot'] }} rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <h3 class="font-bold text-sm text-slate-900 mb-3.5">Laporan per Kategori Kerusakan</h3>
            <div class="space-y-2.5">
                @foreach ($katStats as $k)
                    @php $pct = round(($k['count'] / $maxKat) * 100); @endphp
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">{{ $k['nama'] }}</span>
                            <span class="font-bold text-slate-900">{{ $k['count'] }} laporan</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-brand rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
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
                        <th class="py-3 px-4 font-semibold">Laporan</th>
                        <th class="py-3 px-4 font-semibold">Pelapor</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Petugas</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @foreach (array_slice($reports, 0, 5) as $r)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-900">{{ $r['judul'] }}</div>
                                <div class="text-[11px] text-slate-500">{{ $r['lokasi'] }}</div>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $r['pelapor'] }}</td>
                            <td class="py-3 px-4"><x-status-badge :status="$r['status']" /></td>
                            <td class="py-3 px-4 text-xs">
                                @if ($r['petugas'])
                                    <span class="font-medium text-slate-800">{{ $r['petugas'] }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[11px]">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.laporan.show', $r['id']) }}"
                                   class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold transition inline-block">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
