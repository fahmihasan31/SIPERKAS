<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — SIPERKAS</title>
    <script>
        (function(){var t=localStorage.getItem('siperkas_theme');document.documentElement.setAttribute('data-theme',(t==='dark'||t==='slate')?'dark':'light');})();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased flex items-center justify-center p-4" data-theme="light">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 shadow-sm p-7 text-center">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-rose-600">Error 403</p>
        <h1 class="mt-1 text-xl font-extrabold text-slate-900">Akses Tidak Diizinkan</h1>
        <p class="mt-2 text-xs sm:text-sm text-slate-500 leading-relaxed">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau data ini.' }}
        </p>
        @php
            $backUrl = auth()->check()
                ? match (auth()->user()->role) {
                    'admin' => route('admin.dashboard'),
                    'petugas' => route('petugas.dashboard'),
                    default => route('mahasiswa.dashboard'),
                }
                : route('login');
        @endphp
        <a href="{{ $backUrl }}" class="mt-6 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-brand hover-bg-brand text-white text-xs font-semibold shadow-xs transition">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
