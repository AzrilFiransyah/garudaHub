<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dasbor sesuai peran user (Proyek Saya untuk klien, Penawaran Saya untuk developer).
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $user->loadMissing('role');
        $roleName = $user->role?->nama_role;

        if ($roleName === 'admin') {
            return redirect()->route('admin.index');
        }

        if ($roleName === 'client') {
            $projects = $user->projects()
                ->with('kategori')
                ->withCount('bids')
                ->latest('id')
                ->get();

            return view('dashboard.index', [
                'role' => 'client',
                'projects' => $projects,
            ]);
        }

        $bids = $user->bids()
            ->with(['project.client', 'project.kategori'])
            ->latest('id')
            ->get();

        return view('dashboard.index', [
            'role' => 'developer',
            'bids' => $bids,
        ]);
    }
}
