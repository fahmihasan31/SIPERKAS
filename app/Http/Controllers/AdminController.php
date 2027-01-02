<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $statusCounts = Laporan::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $statusCounts->sum();
        $perluVerifikasi = (int) ($statusCounts['verifikasi'] ?? 0);
        $perluDitugaskan = Laporan::where('status', 'diterima')->whereNull('id_petugas')->count();
        $countProgress = (int) ($statusCounts['progress'] ?? 0);
        $countSelesai = (int) ($statusCounts['selesai'] ?? 0);

        $petugasStats = User::where('role', 'petugas')
            ->withCount([
                'tugasLaporan as total_tugas',
                'tugasLaporan as tugas_progress' => fn ($q) => $q->where('status', 'progress'),
                'tugasLaporan as tugas_selesai' => fn ($q) => $q->where('status', 'selesai'),
            ])
            ->orderByDesc('total_tugas')
            ->orderBy('nama')
            ->get();

        $latestReports = Laporan::with(['pelapor', 'lokasi', 'petugas'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'role' => 'admin',
            'sidebarBadges' => $this->sidebarBadges(),
            'total' => $total,
            'perluVerifikasi' => $perluVerifikasi,
            'perluDitugaskan' => $perluDitugaskan,
            'countProgress' => $countProgress,
            'countSelesai' => $countSelesai,
            'statusCounts' => $statusCounts,
            'petugasStats' => $petugasStats,
            'latestReports' => $latestReports,
        ]);
    }

    public function laporanIndex(Request $request)
    {
        $reports = Laporan::with(['pelapor', 'lokasi', 'petugas'])
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('belum_ditugaskan'), fn ($q) => $q->where('status', 'diterima')->whereNull('id_petugas'))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('judul', 'like', $term)
                        ->orWhere('ruangan', 'like', $term)
                        ->orWhereHas('lokasi', fn ($l) => $l->where('gedung', 'like', $term)->orWhere('lantai', 'like', $term))
                        ->orWhereHas('pelapor', fn ($u) => $u->where('nama', 'like', $term)->orWhere('nim', 'like', $term));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $lokasis = Lokasi::orderBy('gedung')->orderBy('lantai')->get();
        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();

        return view('admin.laporan.index', [
            'role' => 'admin',
            'sidebarBadges' => $this->sidebarBadges(),
            'reports' => $reports,
            'lokasis' => $lokasis,
            'petugasList' => $petugasList,
        ]);
    }

    public function laporanShow(Laporan $laporan)
    {
        $laporan->load(['pelapor', 'lokasi', 'petugas', 'riwayat.user']);

        $petugasList = User::where('role', 'petugas')->where('is_active', true)->orderBy('nama')->get();
        $lokasis = Lokasi::orderBy('gedung')->orderBy('lantai')->get();

        return view('admin.laporan.show', [
            'role' => 'admin',
            'sidebarBadges' => $this->sidebarBadges(),
            'report' => $laporan,
            'petugasList' => $petugasList,
            'lokasis' => $lokasis,
        ]);
    }

    public function masterIndex(Request $request)
    {
        $activeTab = in_array($request->query('tab'), ['lokasi', 'petugas', 'mahasiswa'], true)
            ? $request->query('tab')
            : 'lokasi';

        $q = trim((string) $request->query('q', ''));
        $statusFilter = $request->query('status', 'all');

        $tabCounts = [
            'lokasi' => Lokasi::count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
        ];

        $lokasis = $activeTab === 'lokasi'
            ? Lokasi::withCount('laporan')
                ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                    $sub->where('gedung', 'like', "%{$q}%")
                        ->orWhere('lantai', 'like', "%{$q}%");
                }))
                ->orderBy('gedung')
                ->orderBy('lantai')
                ->paginate(10)
                ->withQueryString()
            : collect();

        $petugasUsers = $activeTab === 'petugas'
            ? User::where('role', 'petugas')
                ->withCount(['laporanDibuat', 'tugasLaporan', 'riwayat'])
                ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                }))
                ->when($statusFilter === 'active', fn ($query) => $query->where('is_active', true))
                ->when($statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
                ->orderBy('nama')
                ->paginate(10)
                ->withQueryString()
            : collect();

        $mhsUsers = $activeTab === 'mahasiswa'
            ? User::where('role', 'mahasiswa')
                ->withCount(['laporanDibuat', 'tugasLaporan', 'riwayat'])
                ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('nim', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                }))
                ->when($statusFilter === 'active', fn ($query) => $query->where('is_active', true))
                ->when($statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
                ->orderBy('nama')
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('admin.master.index', [
            'role' => 'admin',
            'sidebarBadges' => $this->sidebarBadges(),
            'activeTab' => $activeTab,
            'tabCounts' => $tabCounts,
            'lokasis' => $lokasis,
            'petugasUsers' => $petugasUsers,
            'mhsUsers' => $mhsUsers,
        ]);
    }

    public function profil()
    {
        return view('admin.profil', [
            'role' => 'admin',
            'sidebarBadges' => $this->sidebarBadges(),
            'currentUser' => Auth::user(),
        ]);
    }

    public function updateProfil(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profil admin berhasil diperbarui.');
    }

    private function sidebarBadges(): array
    {
        $pending = Laporan::where('status', 'verifikasi')->count()
            + Laporan::where('status', 'diterima')->whereNull('id_petugas')->count();

        return ['laporan' => $pending];
    }
}
