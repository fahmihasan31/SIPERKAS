<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIPERKAS — Portal Pelaporan Kerusakan Fasilitas Kampus</title>
    <script>
        (function(){var t=localStorage.getItem('siperkas_theme');document.documentElement.setAttribute('data-theme',(t==='dark'||t==='slate')?'dark':'light');})();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased" data-theme="light">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-brand text-white flex items-center justify-center shadow-xs">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-sm tracking-tight text-slate-900 block leading-none">SIPERKAS</span>
                    <span class="text-[11px] text-slate-500">Kampus Terpadu &bull; Layanan Sarpras</span>
                </div>
            </a>

            <div class="flex items-center gap-2">
                <x-theme-toggle />

                @auth
                    @php
                        $dashRoute = match (auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'petugas' => route('petugas.dashboard'),
                            default => route('mahasiswa.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-brand hover-bg-brand shadow-xs transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-brand hover-bg-brand shadow-xs transition">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-soft border border-slate-200 text-xs font-semibold text-brand">
                <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                Portal Mahasiswa &mdash; SIPERKAS
            </span>

            <h1 class="mt-5 text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                Laporkan Kerusakan Fasilitas Kampus Lebih <span class="text-brand">Cepat &amp; Terpantau</span>
            </h1>

            <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Kirim laporan lengkap dengan nama kerusakan, foto, dan lokasi. Pantau setiap tahapan dari <strong>Verifikasi</strong>, <strong>Diterima</strong>, <strong>Progress</strong>, hingga <strong>Selesai</strong> secara transparan.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @auth
                    <a href="{{ $dashRoute }}" class="px-6 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-sm font-semibold shadow-xs transition">
                        Buka Dashboard Saya &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-sm font-semibold shadow-xs transition">
                        Daftar Akun Mahasiswa
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 text-sm font-semibold transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>

        {{-- 3 Feature Cards for Mahasiswa --}}
        <div class="mt-14 grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-bold text-base text-slate-900">Buat Laporan Mudah</h2>
                <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                    Pilih gedung dan lantai, isi nama ruangan, unggah foto bukti, dan tambahkan detail deskripsi dalam satu form.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-bold text-base text-slate-900">Kelola Laporan Saya</h2>
                <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                    Filter laporan berdasarkan 5 status, serta edit atau hapus laporan selama masih berstatus <strong>Verifikasi</strong>.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-bold text-base text-slate-900">Riwayat Transparan</h2>
                <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                    Pantau nama petugas yang menangani, catatan perbaikan, foto bukti, hingga alasan penolakan jika ada.
                </p>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-5 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} SIPERKAS &mdash; Sistem Pelaporan Kerusakan Fasilitas Kampus.
    </footer>

    <x-flash-toast />
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100vw-2.5rem)] pointer-events-none"></div>
</body>
</html>
