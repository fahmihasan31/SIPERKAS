@extends('layouts.app')

@section('title', 'Detail Laporan Admin #' . $report['id'])
@section('page_title', 'Detail & Verifikasi Laporan')
@section('page_subtitle', 'Periksa laporan, terima atau tolak, serta tugaskan petugas lapangan')

@section('content')
    @php
        $rejectedEntry = collect($report['riwayat'])->firstWhere('status', 'ditolak');
    @endphp

    <div class="mb-4 flex items-center justify-between gap-2">
        <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali ke Daftar</span>
        </a>
        <span class="text-xs text-slate-400">ID Laporan #{{ $report['id'] }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left: Report Info + Admin Action Panel --}}
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <x-status-badge :status="$report['status']" />
                    <span class="text-xs text-slate-400">{{ $report['created_at'] }}</span>
                </div>

                <h2 class="text-lg font-extrabold text-slate-900">{{ $report['judul'] }}</h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $report['deskripsi'] }}</p>

                <div class="mt-4">
                    <x-photo-thumb :report="$report" height="h-56" />
                </div>

                @if ($rejectedEntry)
                    <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800">
                        <div class="font-bold">Alasan Penolakan:</div>
                        <p class="mt-0.5">{{ $rejectedEntry['catatan'] }}</p>
                    </div>
                @endif

                <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 text-xs">
                    <div><span class="text-slate-400 block">Lokasi</span><strong class="text-slate-800">{{ $report['lokasi'] }}</strong></div>
                    <div><span class="text-slate-400 block">Kategori</span><strong class="text-slate-800">{{ $report['kategori'] }}</strong></div>
                    <div><span class="text-slate-400 block">Pelapor</span><strong class="text-slate-800">{{ $report['pelapor'] }} ({{ $report['pelapor_nim'] }})</strong></div>
                    <div><span class="text-slate-400 block">Petugas</span><strong class="text-slate-800">{{ $report['petugas'] ?? 'Belum ditugaskan' }}</strong></div>
                </div>
            </div>

            {{-- Conditional Admin Actions (Sesuai Aturan PDF) --}}
            @if ($report['status'] === 'verifikasi')
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-1">Tindakan Verifikasi Admin</h3>
                    <p class="text-xs text-amber-800 mb-3">Periksa foto dan deskripsi laporan sebelum menerima atau menolak.</p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-demo-action="Laporan diterima! Silakan tugaskan petugas."
                                class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer">
                            <span>Terima Laporan</span>
                        </button>
                        <button type="button" data-open-modal="reject-modal"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer">
                            <span>Tolak (Wajib Alasan)</span>
                        </button>
                    </div>
                </div>
            @elseif (in_array($report['status'], ['diterima', 'progress']))
                <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold text-sky-900 uppercase tracking-wider mb-1">
                        {{ $report['petugas'] ? 'Ganti Petugas Lapangan' : 'Tugaskan Petugas' }}
                    </h3>
                    <p class="text-xs text-sky-800 mb-3">Penugasan boleh dilakukan atau diganti selama status belum <strong>Selesai</strong>.</p>
                    <form action="#" method="POST" data-demo-form data-demo-message="Penugasan petugas berhasil disimpan!"
                          class="flex flex-col sm:flex-row gap-2">
                        @csrf
                        <select name="id_petugas" required class="flex-1 px-3 py-2 rounded-xl border border-sky-300 bg-white text-xs font-semibold text-slate-800">
                            <option value="">-- Pilih Petugas --</option>
                            @foreach ($petugasList as $p)
                                <option value="{{ $p['id'] }}" {{ ($report['id_petugas'] ?? null) === $p['id'] ? 'selected' : '' }}>
                                    {{ $p['nama'] }} ({{ $p['alamat'] }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shrink-0 transition cursor-pointer">
                            Simpan Penugasan
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Right: Timeline --}}
        <div class="lg:col-span-5">
            <x-timeline :riwayat="$report['riwayat']" />
        </div>
    </div>
@endsection

@push('modals')
    <div id="reject-modal" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden border border-slate-200 p-5 fade-in">
            <h4 class="font-bold text-base text-slate-900">Tolak Laporan #{{ $report['id'] }}</h4>
            <p class="text-xs text-slate-500 mt-1">Alasan penolakan wajib diisi agar mahasiswa mengetahui perbaikannya.</p>
            <form action="#" method="POST" data-demo-form data-demo-message="Laporan ditolak dan alasan telah dicatat" class="mt-3">
                @csrf
                <textarea name="alasan" rows="3" required
                          class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand"
                          placeholder="Contoh: Foto tidak jelas sehingga kerusakan tidak bisa diverifikasi."></textarea>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
@endpush
