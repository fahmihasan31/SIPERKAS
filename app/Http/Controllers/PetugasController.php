<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $petugasId = Auth::id();

        $statusCounts = Laporan::where('id_petugas', $petugasId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tasks = Laporan::with(['lokasi', 'pelapor'])
            ->where('id_petugas', $petugasId)
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = Riwayat::with(['laporan', 'user'])
            ->whereHas('laporan', fn ($q) => $q->where('id_petugas', $petugasId))
            ->latest()
            ->take(4)
            ->get();

        return view('petugas.dashboard', [
            'role' => 'petugas',
            'sidebarBadges' => $this->sidebarBadges(),
            'statusCounts' => $statusCounts,
            'tasks' => $tasks,
            'recentActivities' => $recentActivities,
        ]);
    }

    public function tugasIndex(Request $request)
    {
        $petugasId = Auth::id();
        $activeStatus = in_array($request->query('status'), ['diterima', 'progress', 'selesai'], true)
            ? $request->query('status')
            : 'all';

        $tasks = Laporan::with(['lokasi', 'pelapor'])
            ->where('id_petugas', $petugasId)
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

        return view('petugas.tugas.index', [
            'role' => 'petugas',
            'sidebarBadges' => $this->sidebarBadges(),
            'activeStatus' => $activeStatus,
            'tasks' => $tasks,
        ]);
    }

    public function tugasShow(Laporan $laporan)
    {
        abort_unless($laporan->id_petugas === Auth::id(), 403, 'Tugas ini tidak ditugaskan kepada Anda.');

        $laporan->load(['pelapor', 'lokasi', 'petugas', 'riwayat.user']);

        return view('petugas.tugas.show', [
            'role' => 'petugas',
            'sidebarBadges' => $this->sidebarBadges(),
            'report' => $laporan,
        ]);
    }

    public function profil()
    {
        $viewName = view()->exists('petugas.profil') ? 'petugas.profil' : 'petugas.profile';

        return view($viewName, [
            'role' => 'petugas',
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

        return redirect()->route('petugas.profil')->with('success', 'Profil petugas berhasil diperbarui.');
    }

    private function sidebarBadges(): array
    {
        $active = Laporan::where('id_petugas', Auth::id())
            ->whereIn('status', ['diterima', 'progress'])
            ->count();

        return ['tugas' => $active];
    }
}
