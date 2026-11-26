<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Tampilkan daftar proyek beserta pencarian dan jumlah penawaran.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $projects = Project::query()
            ->with(['kategori', 'client'])
            ->withCount('bids')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($katQuery) use ($search) {
                            $katQuery->where('jenis_proyek', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->get();

        return view('projects.index', compact('projects', 'search'));
    }

    /**
     * Tampilkan form untuk memasang proyek baru.
     */
    public function create(): View
    {
        $kategories = Kategori::orderBy('jenis_proyek')->get();

        return view('projects.create', compact('kategories'));
    }

    /**
     * Simpan proyek baru ke database menggunakan Eloquent.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kategori_id' => ['required', 'exists:kategories,id'],
            'budget_min' => ['required', 'integer', 'min:0'],
            'budget_max' => ['required', 'integer', 'gte:budget_min'],
            'batas_lelang' => ['required', 'date', 'after_or_equal:today'],
        ]);

        // Gunakan user yang sedang login, atau fallback ke client dari seeder jika belum ada auth
        $clientId = $request->user()?->id
            ?? User::whereHas('role', fn ($q) => $q->where('nama_role', 'client'))->value('id')
            ?? User::value('id');

        abort_if($clientId === null, 422, 'Data client belum tersedia. Jalankan seeder terlebih dahulu.');

        Project::create([
            ...$validated,
            'status' => 'open',
            'client_id' => $clientId,
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil dipasang.');
    }

    /**
     * Tampilkan detail proyek beserta daftar penawarannya.
     */
    public function show(Request $request, Project $project): View
    {
        $project->load([
            'kategori',
            'client',
            'bids' => fn ($query) => $query
                ->with('developer')
                ->orderByDesc('is_winner')
                ->orderBy('harga')
                ->orderBy('id'),
        ]);

        $user = $request->user();
        $hasBid = $user
            ? $project->bids->contains('developer_id', $user->id)
            : false;

        return view('projects.show', compact('project', 'hasBid'));
    }
}
