<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Archive;
use App\Models\Elections\Election;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArchiveController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_archives']);
    }

    public function index()
    {
        $archives = Archive::with(['election', 'archivedBy'])
            ->latest()
            ->paginate(15);

        return view('content.elections.archives.index', compact('archives'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'election_id' => 'required|exists:elections,id',
            'archive_type' => 'required|in:complete,partial,documents_only',
            'notes' => 'nullable|string',
        ]);

        $validated['archived_by'] = auth()->id();
        $validated['archived_at'] = now();

        $archive = Archive::create($validated);

        // Marquer l'élection comme archivée
        Election::find($validated['election_id'])->update(['status' => 'archived']);

        return response()->json([
            'success' => true,
            'message' => 'Élection archivée avec succès.'
        ]);
    }

    public function show(Archive $archive)
    {
        $archive->load(['election', 'archivedBy']);
        return view('content.elections.archives.show', compact('archive'));
    }

    public function restore(Archive $archive): JsonResponse
    {
        // Restaurer l'élection
        $archive->election->update(['status' => 'completed']);
        $archive->delete();

        return response()->json([
            'success' => true,
            'message' => 'Élection restaurée avec succès.'
        ]);
    }

    public function export(Archive $archive)
    {
        // Logique d'export de l'archive
        return response()->json([
            'success' => true,
            'download_url' => '/storage/archives/election_' . $archive->election_id . '.zip'
        ]);
    }
}
