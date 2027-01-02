@extends('layouts.app')

@section('title', 'Kelola Laporan')
@section('page_title', 'Kelola Semua Laporan')
@section('page_subtitle', 'Filter status, cari laporan, atau buat laporan baru')

@section('topbar_actions')
    <button type="button" data-open-modal="modal-create-laporan"
            class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold flex items-center gap-1.5 shadow-xs transition cursor-pointer">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        <span class="hidden sm:inline">Tambah Laporan</span>
    </button>
@endsection

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>{{ $err }}</p>
            @endforeach
        </div>
    @endif

    {{-- Server-side Filter Bar --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}"
          class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs mb-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-6 relative">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kerusakan, lokasi, pelapor..."
                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm ring-brand" />
        </div>
        <div class="sm:col-span-4">
            <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white ring-brand">
                <option value="all">Semua Status</option>
                @foreach (['verifikasi' => 'Verifikasi', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'progress' => 'Progress', 'selesai' => 'Selesai'] as $val => $lbl)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2 flex gap-1.5">
            <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold transition cursor-pointer">Filter</button>
            @if (request()->hasAny(['q', 'status', 'belum_ditugaskan']))
                <a href="{{ route('admin.laporan.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600 flex items-center">Reset</a>
            @endif
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="py-3 px-4 w-14 text-center font-semibold">No</th>
                        <th class="py-3 px-4 font-semibold">Nama Kerusakan &amp; Lokasi</th>
                        <th class="py-3 px-4 font-semibold">Pelapor</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Petugas</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse ($reports as $r)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 text-center font-medium text-slate-500">{{ ($reports->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $r->judul }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ $r->lokasi_label }}
                                    &bull; {{ $r->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <div>{{ $r->pelapor?->nama ?? '-' }}</div>
                                @if ($r->pelapor?->nim)
                                    <div class="text-[11px] text-slate-400 font-mono">{{ $r->pelapor->nim }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4"><x-status-badge :status="$r->status" /></td>
                            <td class="py-3.5 px-4 text-xs">
                                @if ($r->petugas)
                                    <span class="font-medium text-slate-800">{{ $r->petugas->nama }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.laporan.show', $r) }}"
                                       class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                                        Detail / Proses
                                    </a>
                                    <button type="button"
                                            data-confirm-delete
                                            data-delete-url="{{ route('laporan.destroy', $r) }}"
                                            data-delete-title="{{ $r->judul }}"
                                            title="Hapus Laporan"
                                            class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center">
                                <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">Tidak ada laporan ditemukan</p>
                                <p class="text-xs text-slate-400 mt-0.5">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
                                @if (request()->hasAny(['q', 'status', 'belum_ditugaskan']))
                                    <a href="{{ route('admin.laporan.index') }}" class="mt-3 inline-block px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 transition">Reset Filter</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection

@push('modals')
    <div id="modal-create-laporan" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Buat Laporan Baru (Admin)</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Laporan yang dibuat admin langsung berstatus <strong>Diterima</strong>.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label for="create-lap-judul" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Kerusakan <span class="text-rose-500">*</span>
                        </label>
                        <input id="create-lap-judul" type="text" name="judul" required value="{{ old('judul') }}"
                               placeholder="Contoh: Proyektor Ruang 201 tidak menyala"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
                    </div>
                    <div>
                        <label for="create-lap-petugas" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tugaskan Petugas <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <select id="create-lap-petugas" name="id_petugas"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                            <option value="">-- Belum ditugaskan --</option>
                            @foreach ($petugasList as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-lokasi-picker :lokasis="$lokasis" :selected-lokasi-id="old('id_lokasi')" :ruangan="old('ruangan', '')" prefix="create-adm" />
                    <div>
                        <label for="create-lap-foto" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Foto Kerusakan <span class="text-rose-500">*</span>
                            <span class="text-slate-400 font-normal">(JPG/PNG maks 2MB)</span>
                        </label>
                        <div class="p-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/80">
                            <input id="create-lap-foto" type="file" name="foto" accept="image/*" required
                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand file:text-white file:font-semibold file:cursor-pointer cursor-pointer" />
                        </div>
                    </div>
                    <div>
                        <label for="create-lap-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Detail Deskripsi <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <textarea id="create-lap-deskripsi" name="deskripsi" rows="3"
                                  placeholder="Tambahkan detail kondisi kerusakan bila perlu..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
@endpush
