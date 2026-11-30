<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\DeveloperRating;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeveloperRatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = $request->user();

        abort_unless(
            $user && $project->client_id === $user->id,
            403,
            'Anda tidak memiliki akses untuk memberikan rating.'
        );

        abort_unless(
            $project->status === 'closed',
            403,
            'Rating hanya dapat diberikan setelah proyek selesai.'
        );

        $winningBid = Bid::where('project_id', $project->id)
            ->where('is_winner', true)
            ->first();

        abort_unless(
            $winningBid,
            403,
            'Developer pemenang belum ditemukan.'
        );

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        // Simpan rating.
        DeveloperRating::create([
            'project_id' => $project->id,
            'client_id' => $user->id,
            'developer_id' => $winningBid->developer_id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
        ]);

        return back()->with('success', 'Rating developer berhasil dikirim.');
    }
}
