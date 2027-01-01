<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SIPERKAS') — Sistem Pelaporan Kerusakan Fasilitas Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen antialiased flex flex-col justify-center p-4 sm:p-6" data-theme="academic">
    <div class="max-w-5xl w-full mx-auto">
        {{-- Top Utility Bar (Back to Home + Theme Switcher) --}}
        <div class="flex items-center justify-between mb-4 px-1">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="inline-flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-slate-400 pl-2 pr-1 hidden sm:inline">Tema:</span>
                <button type="button" data-theme-btn="academic" class="px-2 py-1 rounded-lg text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span><span>Biru</span>
                </button>
                <button type="button" data-theme-btn="slate" class="px-2 py-1 rounded-lg text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span><span>Dark</span>
                </button>
                <button type="button" data-theme-btn="emerald" class="px-2 py-1 rounded-lg text-[11px] font-medium flex items-center gap-1 transition cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span><span>Emerald</span>
                </button>
            </div>
        </div>

        {{-- Split-Screen Card (Sesuai Prototipe UI) --}}
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-900/5 overflow-hidden border border-slate-200 grid grid-cols-1 lg:grid-cols-12 min-h-[560px] fade-in">
            {{-- Left Branding Panel --}}
            <div class="lg:col-span-5 bg-brand-dark text-white p-8 sm:p-10 flex flex-col justify-center relative overflow-hidden">
                <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-16 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-medium mb-6">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Kampus Terpadu &bull; Layanan Sarpras</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        SIPERKAS
                    </h1>
                    <p class="mt-3 text-sm text-white/80 leading-relaxed max-w-sm">
                        Sistem Pelaporan Kerusakan Fasilitas Kampus yang terstruktur, transparan, dan mudah dipantau secara real-time.
                    </p>

                    <div class="mt-8 pt-6 border-t border-white/10 space-y-2.5 text-xs text-white/75">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            <span>Alur jelas: Verifikasi &rarr; Diterima &rarr; Progress &rarr; Selesai</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>3 Peran terintegrasi: Mahasiswa, Admin, &amp; Petugas</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Form Panel --}}
            <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
                <div class="max-w-md w-full mx-auto">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    {{-- Toast Container --}}
    <div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 pointer-events-none"></div>
</body>
</html>
