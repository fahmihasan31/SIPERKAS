<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SIPERKAS') — Sistem Pelaporan Kerusakan Fasilitas Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased" data-theme="academic">
    @php
        $role =$role ?? 'mahasiswa';
        $user =$currentUser ?? ['nama' => 'Budi Prasetyo', 'email' => 'budi@student.kampus.ac.id', 'nim' => '2021101001', 'role' => $role];
    @endphp

    <div class="min-h-screen flex relative">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

        {{-- Reusable Role Sidebar Component --}}
        <x-sidebar
            :role="$role"
            :user="$user"
            :badges="$sidebarBadges ?? []"
        />

        {{-- Main Workspace --}}
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50/70">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-sidebar-open class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="truncate">
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Sistem Pelaporan Kerusakan Fasilitas Kampus')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    {{-- Optional Topbar Extra Controls --}}
                    @yield('topbar_actions')

                    {{-- Theme Switcher (Biru / Dark / Emerald) --}}
                    <div class="hidden md:inline-flex items-center gap-0.5 bg-slate-100 p-1 rounded-lg border border-slate-200">
                        <button type="button" data-theme-btn="academic" title="Biru Akademik" class="px-2 py-1 rounded-md text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span><span>Biru</span>
                        </button>
                        <button type="button" data-theme-btn="slate" title="Dark Sidebar Indigo" class="px-2 py-1 rounded-md text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span><span>Dark</span>
                        </button>
                        <button type="button" data-theme-btn="emerald" title="Emerald Kampus" class="px-2 py-1 rounded-md text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span><span>Emerald</span>
                        </button>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="p-4 sm:p-6 flex-1 max-w-7xl w-full mx-auto fade-in">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="px-4 sm:px-6 py-3.5 border-t border-slate-200/70 text-[11px] text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2 bg-white/60">
                <span>&copy; {{ date('Y') }} SIPERKAS &mdash; Sistem Pelaporan Kerusakan Fasilitas Kampus</span>
                <div class="flex items-center gap-3">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('mahasiswa.dashboard') ? route('mahasiswa.dashboard') : '#' }}" class="hover:text-slate-700 {{ $role === 'mahasiswa' ? 'font-semibold text-brand' : '' }}">Portal Mahasiswa</a>
                    <span>&bull;</span>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" class="hover:text-slate-700 {{ $role === 'admin' ? 'font-semibold text-brand' : '' }}">Portal Admin</a>
                    <span>&bull;</span>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('petugas.dashboard') ? route('petugas.dashboard') : '#' }}" class="hover:text-slate-700 {{ $role === 'petugas' ? 'font-semibold text-brand' : '' }}">Portal Petugas</a>
                </div>
            </footer>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal (Mahasiswa) --}}
    <div id="delete-modal" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200 p-5 fade-in">
            <h4 class="font-bold text-base text-slate-900">Hapus Laporan Kerusakan?</h4>
            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                Anda yakin ingin menghapus laporan <strong id="delete-modal-title" class="text-slate-800"></strong>? Data laporan dan riwayatnya akan terhapus permanen.
            </p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" data-close-modal class="px-3
