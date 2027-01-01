@extends('layouts.app')

@section('title', 'Kelola Laporan')
@section('page_title', 'Kelola Semua Laporan')
@section('page_subtitle', 'Filter status, kategori, dan cari judul laporan kerusakan kampus')

@section('content')
    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs mb-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-5 relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" id="laporan-search" placeholder="Cari judul laporan atau lokasi..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm ring-brand" />
        </div>
        <div class="sm:col-span-3">
            <select id="laporan-status-filter" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white ring-brand">
                <option value="all">Semua Status</option>
                <option value="verifikasi">Verifikasi</option>
                <option value="diterima">Diterima</option>
                <option value="ditolak">Ditolak</option>
                <option value="progress">Progress</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <div class="sm:col-span-4">
            <select id="laporan-category-filter" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white ring-brand">
                <option value="all">Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k['nama'] }}">{{ $k['nama'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Judul &amp; Lokasi</th>
                        <th class="py-3 px-4 font-semibold">Kategori</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Petugas</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @foreach ($reports as $r)
                        <tr data-filter-item
                            data-status="{{ $r['status'] }}"
                            data-category="{{ $r['kategori'] }}"
                            data-search="{{ $r['judul'] }} {{ $r['lokasi'] }} {{ $r['pelapor'] }}"
                            class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $r['judul'] }}</div>
                                <div class="text-[11px] text-slate-500">{{ $r['lokasi'] }} &bull; {{ $r['created_at'] }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium">{{ $r['kategori'] }}</span>
                            </td>
                            <td class="py-3.5 px-4"><x-status-badge :status="$r['status']" /></td>
                            <td class="py-3.5 px-4 text-xs">
                                @if ($r['petugas'])
                                    {{ $r['petugas'] }}
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.laporan.show', $r['id']) }}"
                                   class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition inline-block">
                                    Detail / Proses
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="laporan-empty-filter" class="hidden py-10 text-center text-xs text-slate-400">
            Tidak ada laporan yang cocok dengan filter.
        </div>
    </div>
@endsection
