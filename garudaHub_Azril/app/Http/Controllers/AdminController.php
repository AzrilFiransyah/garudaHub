<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Pastikan hanya user dengan peran admin yang dapat mengakses.
     */
    private function ensureAdmin(Request $request): User
    {
        $user = $request->user();
        $user->loadMissing('role');

        abort_if($user->role?->nama_role !== 'admin', 403, 'Anda tidak berhak mengakses halaman ini.');

        return $user;
    }

    /**
     * Tampilkan halaman panel admin (Kelola User dan Kelola Proyek).
     */
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $users = User::with('role')->orderBy('id')->get();
        $roles = Role::orderBy('id')->get();
        $projects = Project::with(['client', 'kategori'])
            ->withCount('bids')
            ->latest('id')
            ->get();

        return view('admin.index', compact('users', 'roles', 'projects'));
    }

    /**
     * Ubah peran user lain.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $admin = $this->ensureAdmin($request);

        if ($user->id === $admin->id) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        if ($user->isPrimaryAdmin()) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'Admin utama tidak dapat diubah perannya.');
        }

        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user->update([
            'role_id' => $validated['role_id'],
        ]);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Peran user diubah.');
    }

    /**
     * Hapus user lain beserta seluruh proyek dan penawarannya.
     */
    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        $admin = $this->ensureAdmin($request);

        if ($user->id === $admin->id) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isPrimaryAdmin()) {
            return redirect()
                ->route('admin.index')
                ->with('error', 'Admin utama tidak dapat dihapus.');
        }

        DB::transaction(function () use ($user) {
            $projectIds = $user->projects()->pluck('id');

            if ($projectIds->isNotEmpty()) {
                Bid::whereIn('project_id', $projectIds)->delete();
                $user->projects()->delete();
            }

            $user->bids()->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Hapus proyek beserta seluruh penawarannya.
     */
    public function destroyProject(Request $request, Project $project): RedirectResponse
    {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($project) {
            $project->bids()->delete();
            $project->delete();
        });

        return redirect()
            ->route('admin.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
