<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SIPERKAS') — Sistem Pelaporan Kerusakan Fasilitas Kampus</title>
    <script>
        (function(){var t=localStorage.getItem('siperkas_theme');document.documentElement.setAttribute('data-theme',(t==='dark'||t==='slate')?'dark':'light');})();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased" data-theme="light">
    @php
        $authUser = auth()->user();
        $role = $authUser?->role ?? ($role ?? 'mahasiswa');
        $user = $authUser
            ? [
                'nama' => $authUser->nama,
                'email' => $authUser->email,
                'nim' => $authUser->nim,
                'alamat' => $authUser->alamat,
                'role' => $authUser->role,
            ]
            : ($currentUser ?? ['nama' => 'Pengguna', 'email' => '', 'nim' => null, 'role' => $role]);

        $initials = collect(explode(' ', $user['nama'] ?: 'US'))
            ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->implode('');

        $profilRoute = \Illuminate\Support\Facades\Route::has($role . '.profil')
            ? route($role . '.profil')
            : '#';
    @endphp

    <div class="min-h-screen flex relative">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

        {{-- Reusable Role Sidebar Component --}}
        <x-sidebar :role="$role" :user="$user" :badges="$sidebarBadges ?? []" />

        {{-- Main Workspace --}}
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50/70">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-sidebar-open aria-label="Buka menu" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="truncate">
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                        <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Sistem Pelaporan Kerusakan Fasilitas Kampus')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    @yield('topbar_actions')

                    {{-- Theme Toggle (Terang / Gelap) --}}
                    <x-theme-toggle />

                    {{-- Avatar Dropdown (Profil & Logout) --}}
                    <div class="relative" id="avatar-dropdown">
                        <button type="button" id="avatar-dropdown-btn" aria-haspopup="true" aria-expanded="false"
                                class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-brand text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ $initials }}
                            </div>
                            <div class="hidden sm:block text-left max-w-[130px]">
                                <div class="text-xs font-semibold text-slate-900 truncate leading-tight">{{ $user['nama'] }}</div>
                                <div class="text-[10px] text-slate-500 capitalize leading-tight">{{ $role }}</div>
                            </div>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="avatar-dropdown-menu"
                             class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white border border-slate-200 shadow-xl py-1.5 z-40 fade-in">
                            <div class="px-3.5 py-2.5 border-b border-slate-100">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $user['nama'] }}</div>
                                <div class="text-[11px] text-slate-500 truncate">
                                    {{ !empty($user['nim']) ? 'NIM ' . $user['nim'] : $user['email'] }}
                                </div>
                                <span class="mt-1 inline-block px-2 py-0.5 rounded-full bg-brand-soft text-brand text-[10px] font-semibold capitalize">
                                    {{ $role }}
                                </span>
                            </div>

                            <div class="p-1.5 space-y-0.5">
                                <a href="{{ $profilRoute }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 transition {{ request()->routeIs('*.profil') ? 'bg-slate-100 font-semibold text-brand' : '' }}">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Profil</span>
                                </a>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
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
                <span class="font-medium text-slate-500 capitalize">Portal {{ $role }}</span>
            </footer>
        </div>
    </div>

    {{-- Unified Delete Confirmation Modal (Real DELETE Form + Demo Fallback) --}}
    <div id="delete-modal" data-modal class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-200 p-5 fade-in">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-base text-slate-900">Konfirmasi Hapus Data</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Anda yakin ingin menghapus <strong id="delete-modal-title" class="text-slate-800"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" data-close-modal class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                <form id="global-delete-form" method="POST" action="#" class="hidden">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Ya, Hapus</button>
                </form>
                <button type="button" id="confirm-delete-btn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">Ya, Hapus</button>
            </div>
        </div>
    </div>

    @stack('modals')

    {{-- Flash Toast Data & Container --}}
    <x-flash-toast />
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100vw-2.5rem)] pointer-events-none"></div>
</body>
</html>
