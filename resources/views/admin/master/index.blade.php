@extends('layouts.app')

@section('title', 'Data Master & Akun')
@section('page_title', 'Kelola Kategori, Lokasi & Akun')
@section('page_subtitle', 'Data yang sudah dipakai laporan tidak dapat dihapus')

@section('content')
    @php
        $allReports = collect($reports);
        $petugasUsers = collect($users)->where('role', 'petugas');
        $mhsUsers = collect($users)->where('role', 'mahasiswa');
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        {{-- Tabs Header --}}
        <div class="px-4 pt-3 border-b border-slate-200 flex gap-2 overflow-x-auto">
            <button type="button" data-tab-trigger="kategori" class="px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition border-brand text-brand cursor-pointer">
                Kategori <span class="ml-1 px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ count($kategoris) }}</span>
            </button>
            <button type="button" data-tab-trigger="lokasi" class="px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                Lokasi <span class="ml-1 px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ count($lokasis) }}</span>
            </button>
            <button type="button" data-tab-trigger="petugas" class="px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                Petugas <span class="ml-1 px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ $petugasUsers->count() }}</span>
            </button>
            <button type="button" data-tab-trigger="mahasiswa" class="px-3.5 py-2.5 text-xs sm:text-sm font-semibold border-b-2 whitespace-nowrap transition border-transparent text-slate-500 hover:text-slate-800 cursor-pointer">
                Mahasiswa <span class="ml-1 px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px]">{{ $mhsUsers->count() }}</span>
            </button>
        </div>

        <div class="p-4 sm:p-5">
            {{-- Tab 1: Kategori --}}
            <div data-tab-panel="kategori">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <p class="text-xs text-slate-500">Kategori yang sudah dipakai laporan tidak dapat dihapus.</p>
                    <button type="button" data-open-modal="modal-add-kategori" class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold cursor-pointer">
                        + Tambah Kategori
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4">ID</th>
                                <th class="py-2.5 px-4">Nama Kategori</th>
                                <th class="py-2.5 px-4">Dipakai</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kategoris as $k)
                                @php $used = $allReports->where('id_kategori', $k['id'])->count(); @endphp
                                <tr>
                                    <td class="py-3 px-4 text-slate-400">#{{ $k['id'] }}</td>
                                    <td class="py-3 px-4 font-semibold text-slate-900">{{ $k['nama'] }}</td>
                                    <td class="py-3 px-4 text-xs text-slate-600">{{ $used }} laporan</td>
                                    <td class="py-3 px-4 text-right">
                                        @if ($used > 0)
                                            <button type="button" disabled title="Sudah dipakai di laporan"
                                                    class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-400 cursor-not-allowed">
                                                Hapus
                                            </button>
                                        @else
                                            <button type="button" data-demo-action="Kategori dihapus (simulasi)." data-demo-type="danger"
                                                    class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 cursor-pointer">
                                                Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 2: Lokasi --}}
            <div data-tab-panel="lokasi" class="hidden">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-3">
                    <p class="text-xs text-slate-500">Daftar lokasi (Gedung, Lantai, Ruangan) yang dipilih mahasiswa saat melapor.</p>
                    <button type="button" data-open-modal="modal-add-lokasi" class="px-3 py-1.5 rounded-lg bg-brand hover-bg-brand text-white text-xs font-semibold cursor-pointer">
                        + Tambah Lokasi
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4">Gedung</th>
                                <th class="py-2.5 px-4">Lantai</th>
                                <th class="py-2.5 px-4">Ruangan</th>
                                <th class="py-2.5 px-4 text-right">Dipakai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lokasis as $l)
                                @php $used = $allReports->where('id_lokasi', $l['id'])->count(); @endphp
                                <tr>
                                    <td class="py-3 px-4 font-semibold text-slate-900">{{ $l['gedung'] }}</td>
                                    <td class="py-3 px-4 text-slate-600">Lantai {{ $l['lantai'] }}</td>
                                    <td class="py-3 px-4 text-slate-800">{{ $l['ruangan'] }}</td>
                                    <td class="py-3 px-4 text-right text-xs text-slate-500">{{ $used }} laporan</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 3: Petugas --}}
            <div data-tab-panel="petugas" class="hidden">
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
                                <th class="py-2.5 px-4">Nama &amp; Email</th>
                                <th class="py-2.5 px-4">Alamat</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($petugasUsers as $u)
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-900">{{ $u['nama'] }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $u['email'] }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-xs text-slate-600">{{ $u['alamat'] }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <button type="button" data-demo-action="Status akun {{ $u['nama'] }} diperbarui (simulasi)."
                                                class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                            Nonaktifkan
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 4: Mahasiswa --}}
            <div data-tab-panel="mahasiswa" class="hidden">
                <p class="text-xs text-slate-500 mb-3">Mahasiswa mendaftar mandiri dengan NIM unik dan alamat wajib.</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                                <th class="py-2.5 px-4">Nama &amp; Email</th>
                                <th class="py-2.5 px-4">NIM</th>
                                <th class="py-2.5 px-4">Alamat</th>
                                <th class="py-2.5 px-4">Status</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($mhsUsers as $u)
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-900">{{ $u['nama'] }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $u['email'] }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ $u['nim'] }}</td>
                                    <td class="py-3 px-4 text-xs text-slate-600">{{ $u['alamat'] }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <button type="button" data-demo-action="Status akun {{ $u['nama'] }} diperbarui (simulasi)."
                                                class="px-2.5 py-1 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                                            Nonaktifkan
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <div id="modal-add-kategori" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full border border-slate-200 p-5 fade-in">
            <h4 class="font-bold text-base text-slate-900">Tambah Kategori Kerusakan</h4>
            <form action="#" method="POST" data-demo-form data-demo-message="Kategori baru ditambahkan (simulasi)." class="mt-3">
                @csrf
                <input type="text" name="nama" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Contoh: Jaringan / Wi-Fi" />
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand text-white text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-add-lokasi" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full border border-slate-200 p-5 fade-in">
            <h4 class="font-bold text-base text-slate-900">Tambah Lokasi Baru</h4>
            <form action="#" method="POST" data-demo-form data-demo-message="Lokasi baru ditambahkan (simulasi)." class="mt-3 space-y-2.5">
                @csrf
                <input type="text" name="gedung" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Gedung (misal: Gedung D)" />
                <input type="text" name="lantai" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Lantai (misal: 2)" />
                <input type="text" name="ruangan" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Ruangan (misal: Ruang Seminar)" />
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand text-white text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-add-petugas" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full border border-slate-200 p-5 fade-in">
            <h4 class="font-bold text-base text-slate-900">Tambah Akun Petugas</h4>
            <form action="#" method="POST" data-demo-form data-demo-message="Akun petugas baru dibuat (simulasi)." class="mt-3 space-y-2.5">
                @csrf
                <input type="text" name="nama" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Nama Lengkap" />
                <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Email Petugas" />
                <input type="text" name="alamat" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Alamat Wajib" />
                <input type="password" name="password" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm ring-brand" placeholder="Password Awal" />
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand text-white text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endpush
