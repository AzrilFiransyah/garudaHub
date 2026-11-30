<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\DeveloperRating;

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
     * Tampilkan form untuk memasang proyek baru (khusus klien).
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('role');
        abort_if($user->role?->nama_role !== 'client', 403, 'Hanya klien yang dapat memasang proyek.');

        $kategories = Kategori::orderBy('jenis_proyek')->get();

        return view('projects.create', compact('kategories'));
    }

    /**
     * Simpan proyek baru ke database menggunakan Eloquent (khusus klien).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->loadMissing('role');
        abort_if($user->role?->nama_role !== 'client', 403, 'Hanya klien yang dapat memasang proyek.');

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kategori_id' => ['required', 'exists:kategories,id'],
            'budget_min' => ['required', 'integer', 'min:0'],
            'budget_max' => ['required', 'integer', 'gte:budget_min'],
            'batas_lelang' => ['required', 'date', 'after_or_equal:today'],
        ]);

        Project::create([
            ...$validated,
            'status' => 'open',
            'client_id' => $user->id,
        ]);

        return redirect()
            ->route('dashboard')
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

    // Cari bid yang menjadi pemenang.
    $winningBid = $project->bids->firstWhere('is_winner', true);

    $averageRating = 0;
    $totalRatings = 0;
    $existingRating = null;
    $developerReviews = collect();

    if ($winningBid) {
        // Ambil rata-rata rating developer.
        $ratingQuery = DeveloperRating::where(
            'developer_id',
            $winningBid->developer_id
        );

        $averageRating = (float) $ratingQuery->avg('rating');

        // Ambil jumlah seluruh rating developer.
        $totalRatings = (clone $ratingQuery)->count();

        // Ambil maksimal 10 ulasan terbaru.
        $developerReviews = DeveloperRating::with('client')
            ->where('developer_id', $winningBid->developer_id)
            ->latest()
            ->take(10)
            ->get();

        // Ambil rating client untuk proyek ini.
        if ($user && $user->id === $project->client_id) {
            $existingRating = DeveloperRating::where('project_id', $project->id)
                ->where('client_id', $user->id)
                ->first();
        }
    }

    return view('projects.show', compact(
        'project',
        'hasBid',
        'winningBid',
        'averageRating',
        'totalRatings',
        'existingRating',
        'developerReviews'
    ));
}

}
