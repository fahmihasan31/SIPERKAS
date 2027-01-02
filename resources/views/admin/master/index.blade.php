@extends('layouts.app')

@section('title', 'Data Master & Akun')
@section('page_title', 'Kelola Lokasi & Akun')
@section('page_subtitle', 'Kelola daftar gedung/lantai serta akun petugas dan mahasiswa')

@section('content')
    @if ($errors->any())
        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>{{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Tabs Header --}}
        <div class="px-4 pt-3 border-b border-slate-200 flex gap-2 overflow-x-auto">
            @php
                $tabs = [
                    'lokasi'    => ['label' => 'Lokasi',    'count' => $tabCounts['lokasi'] ?? 0],
                    'petugas'   => ['label' => 'Petugas',   'count' => $tabCounts['petugas'] ?? 0],
                    'mahasiswa' => ['label' => 'Mahasiswa', 'count' => $tabCounts['mahasiswa'] ?? 0],
                ];
                $activePaginator = match ($activeTab) {
                    'petugas' => $petugasUsers,
                    'mahasiswa' => $mhsUsers,
                    default => $lokasis,
                };
            @endphp
            @foreach ($tabs as $key => $info)
                <a href="{{ route('admin.master.index', ['tab' => $key]) }}"
                   class="px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition {{ $activeTab === $key ? 'border-brand text-brand' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                    {{ $info['label'] }}
                    <span class="ml-1 px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ $info['count'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="p-4 sm:p-5">
            {{-- Server-side Search & Filter Bar --}}
            <form method="GET" action="{{ route('admin.master.index') }}" class="mb-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="hidden" name="tab" value="{{ $activeTab }}" />
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari data {{ $activeTab }}..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm ring-brand" />
                </div>
                @if (in_array($activeTab, ['petugas', 'mahasiswa'], true))
                    <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm ring-brand">
                        <option value="all">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                @endif
                <div class="flex items-center gap-1.5">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition cursor-pointer">Cari</button>
                    @if (request()->filled('q') || (request()->filled('status') && request('status') !== 'all'))
                        <a href="{{ route('admin.master.index', ['tab' => $activeTab]) }}" class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-600">Reset</a>
                    @endif
                </div>
            </form>
            {{-- Tab 1: Lokasi / Gedung --}}
            @if ($activeTab === 'lokasi')
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <p class="text-xs text-slate-500">Daftar lokasi (Gedung dan Lantai) yang dipilih saat melapor; nama ruangan diisi manual oleh pelapor.</p>
                    <button type="button" data-open-modal="modal-add-lokasi" class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold cursor-pointer">
                        + Tambah Lokasi
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4 w-14 text-center">No</th>
                                <th class="py-2.5 px-4">Gedung</th>
                                <th class="py-2.5 px-4">Lantai</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($lokasis as $l)
                                <tr>
                                    <td class="py-3 px-4 text-center font-medium text-slate-500">{{ ($lokasis->firstItem() ?? 1) + $loop->index }}</td>
                                    <td class="py-3 px-4 font-semibold text-slate-900">{{ $l->gedung }}</td>
                                    <td class="py-3 px-4 text-slate-600">
                                        @if ($l->lantai_label === '-')
                                            <span class="text-slate-400 italic">-</span>
                                        @else
                                            {{ $l->lantai_label }}
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    onclick="openEditLokasi('{{ route('lokasi.update', $l) }}', @js($l->gedung), @js($l->lantai))"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                                Edit
                                            </button>
                                            @if ($l->laporan_count > 0)
                                                <button type="button" disabled title="Sudah digunakan pada laporan"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed">
                                                    Hapus
                                                </button>
                                            @else
                                                <button type="button"
                                                        data-confirm-delete
                                                        data-delete-url="{{ route('lokasi.destroy', $l) }}"
                                                        data-delete-title="Lokasi {{ $l->gedung }}{{ $l->lantai_label !== '-' ? ' - ' . $l->lantai_label : '' }}"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 cursor-pointer">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada lokasi (gedung &amp; lantai).</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Tab 3: Petugas --}}
            @if ($activeTab === 'petugas')
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <p class="text-xs text-slate-500">Akun petugas dibuatkan oleh Admin (alamat wajib, tanpa NIM).</p>
                    <button type="button" data-open-modal="modal-add-petugas" class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold cursor-pointer">
                        + Tambah Petugas
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4 w-14 text-center">No</th>
                                <th class="py-2.5 px-4">Nama &amp; Email</th>
                                <th class="py-2.5 px-4">Alamat</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($petugasUsers as $u)
                                @php $used = ($u->laporan_dibuat_count + $u->tugas_laporan_count + $u->riwayat_count) > 0; @endphp
                                <tr>
                                    <td class="py-3 px-4 text-center font-medium text-slate-500">{{ ($petugasUsers->firstItem() ?? 1) + $loop->index }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-900">{{ $u->nama }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $u->email }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-xs text-slate-600">{{ $u->alamat ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    onclick="openEditUser('{{ route('users.update', $u) }}', 'petugas', @js($u->nama), @js($u->email), '', @js($u->alamat ?? ''), {{ $u->is_active ? '1' : '0' }})"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                                Edit
                                            </button>
                                            <form action="{{ route('users.update', $u) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="nama" value="{{ $u->nama }}" />
                                                <input type="hidden" name="email" value="{{ $u->email }}" />
                                                <input type="hidden" name="role" value="petugas" />
                                                <input type="hidden" name="alamat" value="{{ $u->alamat }}" />
                                                <input type="hidden" name="is_active" value="{{ $u->is_active ? '0' : '1' }}" />
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            @if ($used)
                                                <button type="button" disabled title="Sudah punya tugas atau riwayat"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed">
                                                    Hapus
                                                </button>
                                            @else
                                                <button type="button"
                                                        data-confirm-delete
                                                        data-delete-url="{{ route('users.destroy', $u) }}"
                                                        data-delete-title="Akun Petugas {{ $u->nama }}"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 cursor-pointer">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada akun petugas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Tab 4: Mahasiswa --}}
            @if ($activeTab === 'mahasiswa')
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <p class="text-xs text-slate-500">Mahasiswa mendaftar mandiri atau dapat dikelola langsung oleh Admin.</p>
                    <button type="button" data-open-modal="modal-add-mahasiswa" class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold cursor-pointer">
                        + Tambah Mahasiswa
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4 w-14 text-center">No</th>
                                <th class="py-2.5 px-4">Nama &amp; Email</th>
                                <th class="py-2.5 px-4">NIM</th>
                                <th class="py-2.5 px-4">Alamat</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($mhsUsers as $u)
                                @php $used = ($u->laporan_dibuat_count + $u->tugas_laporan_count + $u->riwayat_count) > 0; @endphp
                                <tr>
                                    <td class="py-3 px-4 text-center font-medium text-slate-500">{{ ($mhsUsers->firstItem() ?? 1) + $loop->index }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-900">{{ $u->nama }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $u->email }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ $u->nim ?? '-' }}</td>
                                    <td class="py-3 px-4 text-xs text-slate-600">{{ $u->alamat ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    onclick="openEditUser('{{ route('users.update', $u) }}', 'mahasiswa', @js($u->nama), @js($u->email), @js($u->nim ?? ''), @js($u->alamat ?? ''), {{ $u->is_active ? '1' : '0' }})"
                                                    class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                                Edit
                                            </button>
                                            <form action="{{ route('users.update', $u) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="nama" value="{{ $u->nama }}" />
                                                <input type="hidden" name="email" value="{{ $u->email }}" />
                                                <input type="hidden" name="role" value="mahasiswa" />
                                                <input type="hidden" name="nim" value="{{ $u->nim }}" />
                                                <input type="hidden" name="alamat" value="{{ $u->alamat }}" />
                                                <input type="hidden" name="is_active" value="{{ $u->is_active ? '0' : '1' }}" />
                                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            @if ($used)
                                                <button type="button" disabled title="Sudah punya laporan atau riwayat"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed">
                                                    Hapus
                                                </button>
                                            @else
                                                <button type="button"
                                                        data-confirm-delete
                                                        data-delete-url="{{ route('users.destroy', $u) }}"
                                                        data-delete-title="Akun Mahasiswa {{ $u->nama }}"
                                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 cursor-pointer">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada akun mahasiswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            {{-- Server Pagination --}}
            @if (method_exists($activePaginator, 'hasPages') && $activePaginator->hasPages())
                <div class="mt-4 pt-3 border-t border-slate-100">
                    {{ $activePaginator->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('modals')
    {{-- Add Lokasi --}}
    <div id="modal-add-lokasi" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Tambah Lokasi Baru</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan daftar gedung dan lantai kampus (ruangan diisi manual saat melapor).</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('lokasi.store') }}" method="POST" class="flex flex-col min-h-0">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="add-lok-gedung" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Gedung <span class="text-rose-500">*</span>
                            </label>
                            <input id="add-lok-gedung" type="text" name="gedung" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Contoh: Gedung A" />
                        </div>
                        <div>
                            <label for="add-lok-lantai" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Lantai <span class="text-slate-400 font-normal">(Opsional, isi - jika tidak ada)</span>
                            </label>
                            <input id="add-lok-lantai" type="text" name="lantai"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Contoh: Lt 1, Lt G, Rooftop, atau kosongkan" />
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Lokasi --}}
    <div id="modal-edit-lokasi" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Edit Lokasi</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi gedung atau lantai.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-edit-lokasi" method="POST" class="flex flex-col min-h-0">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-lok-gedung" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Gedung <span class="text-rose-500">*</span>
                            </label>
                            <input id="edit-lok-gedung" type="text" name="gedung" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Contoh: Gedung A" />
                        </div>
                        <div>
                            <label for="edit-lok-lantai" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Lantai <span class="text-slate-400 font-normal">(Opsional, isi - jika tidak ada)</span>
                            </label>
                            <input id="edit-lok-lantai" type="text" name="lantai"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Contoh: Lt 1, Lt G, Rooftop, atau -" />
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Add Petugas --}}
    <div id="modal-add-petugas" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Tambah Akun Petugas</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Buat akun petugas teknisi lapangan baru.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" class="flex flex-col min-h-0">
                @csrf
                <input type="hidden" name="role" value="petugas" />
                <input type="hidden" name="is_active" value="1" />
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="add-ptg-nama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="add-ptg-nama" type="text" name="nama" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Nama petugas" />
                        </div>
                        <div>
                            <label for="add-ptg-email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Email <span class="text-rose-500">*</span>
                            </label>
                            <input id="add-ptg-email" type="email" name="email" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="petugas@kampus.ac.id" />
                        </div>
                    </div>
                    <div>
                        <label for="add-ptg-alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat <span class="text-rose-500">*</span>
                        </label>
                        <input id="add-ptg-alamat" type="text" name="alamat" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                               placeholder="Alamat domisili / unit kerja" />
                    </div>
                    <div>
                        <label for="add-ptg-password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Password Awal <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input id="add-ptg-password" type="password" name="password" required minlength="8"
                                   class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Minimal 8 karakter" />
                            <button type="button" data-toggle-password="add-ptg-password" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Petugas</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Add Mahasiswa --}}
    <div id="modal-add-mahasiswa" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 class="font-bold text-base text-slate-900">Tambah Akun Mahasiswa</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Tambahkan akun mahasiswa secara manual oleh Admin.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" class="flex flex-col min-h-0">
                @csrf
                <input type="hidden" name="role" value="mahasiswa" />
                <input type="hidden" name="is_active" value="1" />
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="add-mhs-nama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="add-mhs-nama" type="text" name="nama" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Nama mahasiswa" />
                        </div>
                        <div>
                            <label for="add-mhs-nim" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                NIM <span class="text-rose-500">*</span>
                            </label>
                            <input id="add-mhs-nim" type="text" name="nim" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono ring-brand"
                                   placeholder="Contoh: 108052500141" />
                        </div>
                    </div>
                    <div>
                        <label for="add-mhs-email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <input id="add-mhs-email" type="email" name="email" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                               placeholder="mahasiswa@student.kampus.ac.id" />
                    </div>
                    <div>
                        <label for="add-mhs-alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat <span class="text-rose-500">*</span>
                        </label>
                        <input id="add-mhs-alamat" type="text" name="alamat" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                               placeholder="Alamat domisili / kos" />
                    </div>
                    <div>
                        <label for="add-mhs-password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Password Awal <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input id="add-mhs-password" type="password" name="password" required minlength="8"
                                   class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Minimal 8 karakter" />
                            <button type="button" data-toggle-password="add-mhs-password" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Shared Edit User Modal (Petugas / Mahasiswa) --}}
    <div id="modal-edit-user" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full border border-slate-200 overflow-hidden fade-in flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h4 id="edit-user-title" class="font-bold text-base text-slate-900">Edit Akun</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui identitas, status aktif, atau reset password akun.</p>
                </div>
                <button type="button" data-close-modal aria-label="Tutup modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-edit-user" method="POST" class="flex flex-col min-h-0">
                @csrf
                @method('PUT')
                <input id="edit-user-role" type="hidden" name="role" value="petugas" />
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div id="edit-user-top-grid" class="grid grid-cols-1 gap-4">
                        <div>
                            <label for="edit-user-nama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="edit-user-nama" type="text" name="nama" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
                        </div>
                        <div id="edit-user-nim-wrap" class="hidden">
                            <label for="edit-user-nim" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                NIM <span class="text-rose-500">*</span>
                            </label>
                            <input id="edit-user-nim" type="text" name="nim"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono ring-brand" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit-user-email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Email <span class="text-rose-500">*</span>
                            </label>
                            <input id="edit-user-email" type="email" name="email" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
                        </div>
                        <div>
                            <label for="edit-user-active" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Status Akun <span class="text-rose-500">*</span>
                            </label>
                            <select id="edit-user-active" name="is_active"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white ring-brand">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="edit-user-alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Alamat <span class="text-rose-500">*</span>
                        </label>
                        <input id="edit-user-alamat" type="text" name="alamat" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand" />
                    </div>
                    <div>
                        <label for="edit-user-password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Reset Password <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <div class="relative">
                            <input id="edit-user-password" type="password" name="password" minlength="8"
                                   class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 text-sm ring-brand"
                                   placeholder="Kosongkan jika tidak ingin mengubah password" />
                            <button type="button" data-toggle-password="edit-user-password" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg data-eye-open class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg data-eye-closed class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditLokasi(url, gedung, lantai) {
            document.getElementById('form-edit-lokasi').action = url;
            document.getElementById('edit-lok-gedung').value = gedung;
            document.getElementById('edit-lok-lantai').value = lantai;
            const m = document.getElementById('modal-edit-lokasi');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function openEditUser(url, role, nama, email, nim, alamat, isActive) {
            document.getElementById('form-edit-user').action = url;
            document.getElementById('edit-user-title').textContent = role === 'mahasiswa' ? 'Edit Akun Mahasiswa' : 'Edit Akun Petugas';
            document.getElementById('edit-user-role').value = role;
            document.getElementById('edit-user-nama').value = nama;
            document.getElementById('edit-user-email').value = email;
            document.getElementById('edit-user-alamat').value = alamat;
            document.getElementById('edit-user-active').value = isActive;
            const pwdInput = document.getElementById('edit-user-password');
            if (pwdInput) pwdInput.value = '';
            const topGrid = document.getElementById('edit-user-top-grid');
            const nimWrap = document.getElementById('edit-user-nim-wrap');
            const nimInput = document.getElementById('edit-user-nim');
            if (role === 'mahasiswa') {
                topGrid?.classList.add('sm:grid-cols-2');
                nimWrap.classList.remove('hidden');
                nimInput.required = true;
                nimInput.value = nim;
            } else {
                topGrid?.classList.remove('sm:grid-cols-2');
                nimWrap.classList.add('hidden');
                nimInput.required = false;
                nimInput.value = '';
            }
            const m = document.getElementById('modal-edit-user');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
    </script>
@endpush
