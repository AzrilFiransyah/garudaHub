<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    /**
     * Simpan penawaran (bid) baru dari developer pada proyek yang terbuka.
     */
    public function store(Request $request, Project $project): RedirectResponse
    {
        $user = $request->user();
        $user->loadMissing('role');

        abort_if($user->role?->nama_role !== 'developer', 403, 'Hanya developer yang dapat mengajukan penawaran.');

        if ($project->status !== 'open' || $project->batas_lelang?->lt(today())) {
            return redirect()
                ->route('projects.show', $project)
                ->with('error', 'Lelang sudah ditutup; penawaran tidak dapat diajukan.');
        }

        $alreadyBid = $project->bids()
            ->where('developer_id', $user->id)
            ->exists();

        if ($alreadyBid) {
            return redirect()
                ->route('projects.show', $project)
                ->with('error', 'Anda sudah mengajukan penawaran pada proyek ini.');
        }

        $validated = $request->validate([
            'harga' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1', 'max:3650'],
            'proposal' => ['required', 'string', 'max:5000'],
        ]);

        $project->bids()->create([
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'proposal' => $validated['proposal'],
            'is_winner' => false,
            'developer_id' => $user->id,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Penawaran berhasil diajukan.');
    }

    /**
     * Pilih satu penawaran sebagai pemenang dan tutup lelang proyek.
     */
    public function pickWinner(Request $request, Project $project, Bid $bid): RedirectResponse
    {
        $user = $request->user();

        abort_if($user->id !== $project->client_id, 403, 'Hanya klien pemilik proyek yang dapat memilih pemenang.');
        abort_if($bid->project_id !== $project->id, 404);

        if ($project->status !== 'open') {
            return redirect()
                ->route('projects.show', $project)
                ->with('error', 'Lelang proyek ini sudah ditutup.');
        }

        DB::transaction(function () use ($project, $bid) {
            $bid->update(['is_winner' => true]);
            $project->update(['status' => 'closed']);
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Pemenang berhasil dipilih dan lelang ditutup.');
    }
}
