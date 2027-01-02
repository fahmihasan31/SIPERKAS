<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $statusCounts = Laporan::where('id_users', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $reports = Laporan::with(['lokasi', 'petugas'])
            ->where('id_users', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('mahasiswa.dashboard', [
            'role' => 'mahasiswa',
            'sidebarBadges' => $this->sidebarBadges(),
            'statusCounts' => $statusCounts,
            'reports' => $reports,
        ]);
    }

    public function laporanIndex(Request $request)
    {
        $userId = Auth::id();
        $activeStatus = in_array($request->query('status'), ['verifikasi', 'diterima', 'progress', 'selesai', 'ditolak'], true)
            ? $request->query('status')
            : 'all';

        $reports = Laporan::with(['lokasi', 'petugas'])
            ->where('id_users', $userId)
            ->when($activeStatus !== 'all', fn ($q) => $q->where('status', $activeStatus))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->q . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('judul', 'like', $term)
                        ->orWhere('deskripsi', 'like', $term)
                        ->orWhere('ruangan', 'like', $term)
                        ->orWhereHas('lokasi', fn ($l) => $l->where('gedung', 'like', $term)->orWhere('lantai', 'like', $term));
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('mahasiswa.laporan.index', [
            'role' => 'mahasiswa',
            'sidebarBadges' => $this->sidebarBadges(),
            'activeStatus' => $activeStatus,
            'reports' => $reports,
        ]);
    }

    public function laporanCreate()
    {
        $lokasis = Lokasi::orderBy('gedung')->orderBy('lantai')->get();

        return view('mahasiswa.laporan.create', [
            'role' => 'mahasiswa',
            'sidebarBadges' => $this->sidebarBadges(),
            'lokasis' => $lokasis,
        ]);
    }

    public function laporanShow(Laporan $laporan)
    {
        abort_unless($laporan->id_users === Auth::id(), 403, 'Anda tidak berhak melihat laporan ini.');

        $laporan->load(['pelapor', 'lokasi', 'petugas', 'riwayat.user']);

        return view('mahasiswa.laporan.show', [
            'role' => 'mahasiswa',
            'sidebarBadges' => $this->sidebarBadges(),
            'report' => $laporan,
        ]);
    }

    public function laporanEdit(Laporan $laporan)
    {
        abort_unless($laporan->id_users === Auth::id(), 403, 'Anda hanya dapat mengubah laporan Anda sendiri.');

        if ($laporan->status !== 'verifikasi') {
            return redirect()
                ->route('mahasiswa.laporan.show', $laporan)
                ->with('error', 'Laporan hanya dapat diedit saat status masih Verifikasi.');
        }

        $lokasis = Lokasi::orderBy('gedung')->orderBy('lantai')->get();

        return view('mahasiswa.laporan.edit', [
            'role' => 'mahasiswa',
            'sidebarBadges' => $this->sidebarBadges(),
            'report' => $laporan,
            'lokasis' => $lokasis,
        ]);
    }

    public function profil()
    {
        return view('mahasiswa.profil', [
            'role' => 'mahasiswa',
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
            'alamat' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('mahasiswa.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    private function sidebarBadges(): array
    {
        return ['laporan' => Laporan::where('id_users', Auth::id())->count()];
    }
}
