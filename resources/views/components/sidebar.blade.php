@props([
    'role' => 'mahasiswa',
    'user' => ['nama' => 'Budi Prasetyo', 'email' => 'budi@student.kampus.ac.id', 'nim' => '2021101001'],
    'badges' => [],
])

@php
    $roleLabel = match ($role) {
        'admin' => 'Admin',
        'petugas' => 'Petugas',
        default => 'Mahasiswa',
    };

    $initials = collect(explode(' ', $user['nama'] ?? 'US'))
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');

    $navItems = match ($role) {
        'admin' => [
            [
                'label' => 'Dashboard',
                'route' => route('admin.dashboard'),
                'active' => request()->routeIs('admin.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Kelola Laporan',
                'route' => route('admin.laporan.index'),
                'active' => request()->routeIs('admin.laporan.*'),
                'icon' => 'clipboard',
                'badge' => $badges['laporan'] ?? null,
                'badgeClass' => 'bg-amber-100 text-amber-800',
            ],
            [
                'label' => 'Data Master & Akun',
                'route' => route('admin.master.index'),
                'active' => request()->routeIs('admin.master.*'),
                'icon' => 'database',
            ],
            [
                'label' => 'Profil Admin',
                'route' => route('admin.profil'),
                'active' => request()->routeIs('admin.profil'),
                'icon' => 'user',
            ],
        ],
        'petugas' => [
            [
                'label' => 'Dashboard',
                'route' => route('petugas.dashboard'),
                'active' => request()->routeIs('petugas.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Tugas Saya',
                'route' => route('petugas.tugas.index'),
                'active' => request()->routeIs('petugas.tugas.*'),
                'icon' => 'wrench',
                'badge' => $badges['tugas'] ?? null,
                'badgeClass' => 'bg-indigo-100 text-indigo-700',
            ],
            [
                'label' => 'Profil Petugas',
                'route' => route('petugas.profil'),
                'active' => request()->routeIs('petugas.profil'),
                'icon' => 'user',
            ],
        ],
        default => [
            [
                'label' => 'Dashboard',
                'route' => route('mahasiswa.dashboard'),
                'active' => request()->routeIs('mahasiswa.dashboard'),
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Buat Laporan',
                'route' => route('mahasiswa.laporan.create'),
                'active' => request()->routeIs('mahasiswa.laporan.create'),
                'icon' => 'plus',
            ],
            [
                'label' => 'Laporan Saya',
                'route' => route('mahasiswa.laporan.index'),
                'active' => request()->routeIs('mahasiswa.laporan.index') || request()->routeIs('mahasiswa.laporan.show') || request()->routeIs('mahasiswa.laporan.edit'),
                'icon' => 'file',
                'badge' => $badges['laporan'] ?? null,
                'badgeClass' => 'bg-slate-200 text-slate-700',
            ],
            [
                'label' => 'Profil Saya',
                'route' => route('mahasiswa.profil'),
                'active' => request()->routeIs('mahasiswa.profil'),
                'icon' => 'user',
            ],
        ],
    };
@endphp

<aside id="mobile-sidebar" class="app-sidebar fixed inset-y-0 left-0 z-40 w-64 shrink-0 border-r flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 ease-out">
    <div>
        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b" style="border-color: var(--sidebar-border)">
            <a href="{{ route($role . '.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-brand text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <div class="font-extrabold text-sm tracking-tight app-sidebar-title">SIPERKAS</div>
                    <div class="text-[11px] opacity-75">Portal {{ $roleLabel }}</div>
                </div>
            </a>

            <button type="button" data-sidebar-close class="lg:hidden p-1 rounded-lg opacity-70 hover:opacity-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="p-3 space-y-1">
            <div class="px-3 pt-2 pb-1 text-[10px] font-semibold uppercase tracking-wider opacity-60">Menu Utama</div>
            @foreach ($navItems as $item)
                <a href="{{ $item['route'] }}" class="app-nav-item w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm {{ $item['active'] ? 'active' : '' }}">
                    <span class="flex items-center gap-2.5">
                        @if ($item['icon'] === 'dashboard')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        @elseif ($item['icon'] === 'plus')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @elseif ($item['icon'] === 'file')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        @elseif ($item['icon'] === 'clipboard')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        @elseif ($item['icon'] === 'database')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                            </svg>
                        @elseif ($item['icon'] === 'wrench')
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if (!empty($item['badge']))
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $item['badgeClass'] ?? 'bg-slate-200 text-slate-700' }}">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- User Profile Footer --}}
    <div class="p-3 border-t" style="border-color: var(--sidebar-border)">
        <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl" style="background-color: var(--sidebar-hover)">
            <div class="w-9 h-9 rounded-full bg-brand text-white flex items-center justify-center font-bold text-xs shrink-0">
                {{ $initials }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-xs font-semibold truncate app-sidebar-title">{{ $user['nama'] }}</div>
                <div class="text-[11px] truncate opacity-75">
                    {{ !empty($user['nim']) ? 'NIM ' . $user['nim'] : $user['email'] }}
                </div>
            </div>
        </div>
        <a href="{{ route('login') }}" class="mt-2 w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-500 hover:bg-rose-500/10 transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Keluar</span>
        </a>
    </div>
</aside>
