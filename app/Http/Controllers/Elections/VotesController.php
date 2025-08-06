<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Vote;
use App\Models\Elections\Electeur;
use App\Models\Elections\Candidat;
use App\Models\Elections\BureauVote;
use App\Models\Elections\ElectionScrutin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.votes.view']);
    }

    /**
     * Interface de vote temps réel
     */
    public function interface(Request $request)
    {
        $this->authorize('elections.votes.cast');

        $bureauId = $request->get('bureau_id');
        $scrutinId = $request->get('scrutin_id');

        // Vérifier que l'agent est assigné à ce bureau
        $agent = auth()->user()->electoralAgent()
                              ->where('bureau_id', $bureauId)
                              ->where('scrutin_id', $scrutinId)
                              ->first();

        if (!$agent) {
            return redirect()->route('elections.index')
                           ->with('error', 'Vous n\'êtes pas autorisé à gérer ce bureau de vote.');
        }

        $bureau = BureauVote::with(['scrutin', 'electeurs', 'candidats'])->findOrFail($bureauId);
        $scrutin = $bureau->scrutin;
        $candidats = $scrutin->candidats()->active()->orderBy('numero_bulletin')->get();

        // Statistiques temps réel du bureau
        $stats = [
            'electeurs_inscrits' => $bureau->electeurs()->valides()->count(),
            'votes_enregistres' => $bureau->total_votes_cast,
            'taux_participation' => $bureau->getTauxParticipation(),
            'votes_derniere_heure' => $bureau->votes()->where('created_at', '>=', now()->subHour())->count(),
            'electeurs_en_attente' => $bureau->electeurs()->valides()->nonVotants()->count()
        ];

        return view('content.elections.votes.interface', compact(
            'bureau', 
            'scrutin', 
            'candidats', 
            'agent', 
            'stats'
        ));
    }

    /**
     * Vérification d'un électeur
     */
    public function verifierElecteur(Request $request)
    {
        $this->authorize('elections.votes.cast');

        $request->validate([
            'numero_electeur' => 'required|string',
            'bureau_id' => 'required|exists:bureaux_vote,id'
        ]);

        try {
            $electeur = Electeur::where('numero_electeur', $request->numero_electeur)
                               ->where('bureau_id', $request->bureau_id)
                               ->with(['scrutin', 'bureau'])
                               ->first();

            if (!$electeur) {
                return response()->json([
                    'success' => false,
                    'message' => 'Électeur non trouvé ou non assigné à ce bureau.'
                ]);
            }

            if ($electeur->status !== Electeur::STATUS_VALIDE) {
                return response()->json([
                    'success' => false,
                    'message' => 'Électeur non validé. Statut: ' . $electeur->status_display
                ]);
            }

            if ($electeur->a_vote) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet électeur a déjà voté le ' . $electeur->date_vote->format('d/m/Y à H:i')
                ]);
            }

            return response()->json([
                'success' => true,
                'electeur' => [
                    'id' => $electeur->id,
                    'numero_electeur' => $electeur->numero_electeur,
                    'nom_complet' => $electeur->nom_complet,
                    'age' => $electeur->age,
                    'sexe' => $electeur->sexe_display,
                    'adresse' => $electeur->adresse_complete,
                    'bureau' => $electeur->bureau->nom,
                    'peut_voter' => true
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la vérification: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Enregistrement d'un vote
     */
    public function enregistrerVote(Request $request)
    {
        $this->authorize('elections.votes.cast');

        $request->validate([
            'electeur_id' => 'required|exists:electeurs,id',
            'candidat_id' => 'required|exists:candidats,id',
            'bureau_id' => 'required|exists:bureaux_vote,id',
            'scrutin_id' => 'required|exists:election_scrutins,id'
        ]);

        try {
            DB::beginTransaction();

            // Vérifications de sécurité
            $electeur = Electeur::findOrFail($request->electeur_id);
            $candidat = Candidat::findOrFail($request->candidat_id);
            $bureau = BureauVote::findOrFail($request->bureau_id);

            // Vérifier que l'électeur peut voter
            if ($electeur->a_vote) {
                throw new \Exception('Cet électeur a déjà voté.');
            }

            if ($electeur->status !== Electeur::STATUS_VALIDE) {
                throw new \Exception('Électeur non validé.');
            }

            if ($electeur->bureau_id !== $request->bureau_id) {
                throw new \Exception('Électeur non assigné à ce bureau.');
            }

            // Vérifier que le candidat est actif pour ce scrutin
            if ($candidat->scrutin_id !== $request->scrutin_id || !$candidat->is_active) {
                throw new \Exception('Candidat non valide pour ce scrutin.');
            }

            // Vérifier que le bureau est ouvert
            if ($bureau->status !== BureauVote::STATUS_OUVERT) {
                throw new \Exception('Le bureau de vote n\'est pas ouvert.');
            }

            // Enregistrer le vote
            $vote = Vote::enregistrerVote(
                $request->electeur_id,
                $request->candidat_id,
                $request->bureau_id,
                $request->scrutin_id,
                auth()->id(),
                [
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'timestamp' => now()
                ]
            );

            // Marquer l'électeur comme ayant voté
            $electeur->update([
                'a_vote' => true,
                'date_vote' => now()->toDateString(),
                'heure_vote' => now()->toTimeString()
            ]);

            // Notification UltraMsg de confirmation (sans révéler le choix)
            if ($electeur->telephone) {
                app('ultramsg')->sendMessage(
                    $electeur->telephone,
                    "✅ VOTE ENREGISTRÉ\n\n" .
                    "Bonjour {$electeur->prenom},\n\n" .
                    "Votre vote a été enregistré avec succès.\n\n" .
                    "📍 Bureau: {$bureau->nom}\n" .
                    "🗳️ Scrutin: {$bureau->scrutin->title}\n" .
                    "📅 Date: " . now()->format('d/m/Y à H:i') . "\n\n" .
                    "Merci pour votre participation démocratique!"
                );
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Vote enregistré avec succès.',
                'vote_id' => $vote->id,
                'hash_vote' => substr($vote->hash_vote, 0, 8) . '...',
                'stats_bureau' => [
                    'votes_total' => $bureau->fresh()->total_votes_cast,
                    'taux_participation' => $bureau->getTauxParticipation()
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Liste des votes (pour audit)
     */
    public function index(Request $request)
    {
        $this->authorize('elections.votes.audit');

        $query = Vote::with(['electeur', 'candidat', 'bureau', 'scrutin', 'agent'])
                    ->when($request->scrutin_id, function($q, $scrutinId) {
                        return $q->where('scrutin_id', $scrutinId);
                    })
                    ->when($request->bureau_id, function($q, $bureauId) {
                        return $q->where('bureau_id', $bureauId);
                    })
                    ->when($request->candidat_id, function($q, $candidatId) {
                        return $q->where('candidat_id', $candidatId);
                    })
                    ->when($request->date_vote, function($q, $dateVote) {
                        return $q->whereDate('date_vote', $dateVote);
                    });

        $votes = $query->orderBy('created_at', 'desc')->paginate(50);
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        $stats = Vote::getStatistiquesVotes($request->scrutin_id);

        return view('content.elections.votes.index', compact('votes', 'scrutins', 'bureaux', 'stats'));
    }

    /**
     * Détails d'un vote (pour audit)
     */
    public function show(Vote $vote)
    {
        $this->authorize('elections.votes.audit');

        $vote->load(['electeur', 'candidat', 'bureau', 'scrutin', 'agent']);
        
        // Vérification d'intégrité
        $integrite = Vote::verifierIntegriteVote($vote->id);
        
        return view('content.elections.votes.show', compact('vote', 'integrite'));
    }

    /**
     * Invalidation d'un vote
     */
    public function invalider(Request $request, Vote $vote)
    {
        $this->authorize('elections.votes.manage');

        $request->validate([
            'motif' => 'required|string|max:1000'
        ]);

        try {
            $vote->invalider($request->motif, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Vote invalidé avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restauration d'un vote
     */
    public function restaurer(Vote $vote)
    {
        $this->authorize('elections.votes.manage');

        try {
            $vote->restaurer(auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Vote restauré avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques temps réel des votes
     */
    public function statistiquesTempsReel(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        $bureauId = $request->get('bureau_id');

        $query = Vote::valid();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }
        
        if ($bureauId) {
            $query->where('bureau_id', $bureauId);
        }

        $stats = [
            'timestamp' => now()->toISOString(),
            'votes_total' => $query->count(),
            'votes_derniere_heure' => $query->clone()->where('created_at', '>=', now()->subHour())->count(),
            'votes_aujourd_hui' => $query->clone()->today()->count(),
            'rythme_vote_minute' => $query->clone()->where('created_at', '>=', now()->subMinutes(5))->count(),
            'evolution_horaire' => Vote::getEvolutionVotes($scrutinId, '24h'),
            'repartition_candidats' => $query->clone()
                                           ->join('candidats', 'votes.candidat_id', '=', 'candidats.id')
                                           ->selectRaw('candidats.nom, candidats.prenom, candidats.numero_bulletin, COUNT(*) as votes')
                                           ->groupBy('candidats.id', 'candidats.nom', 'candidats.prenom', 'candidats.numero_bulletin')
                                           ->orderBy('votes', 'desc')
                                           ->get(),
            'repartition_bureaux' => $query->clone()
                                          ->join('bureaux_vote', 'votes.bureau_id', '=', 'bureaux_vote.id')
                                          ->selectRaw('bureaux_vote.nom, COUNT(*) as votes')
                                          ->groupBy('bureaux_vote.id', 'bureaux_vote.nom')
                                          ->orderBy('votes', 'desc')
                                          ->get()
        ];

        return response()->json($stats);
    }

    /**
     * Détection d'anomalies
     */
    public function detecterAnomalies(Request $request)
    {
        $this->authorize('elections.votes.audit');

        $scrutinId = $request->get('scrutin_id');
        
        $anomalies = Vote::detecterAnomalies($scrutinId);

        return response()->json([
            'success' => true,
            'anomalies' => $anomalies,
            'total_anomalies' => count($anomalies)
        ]);
    }

    /**
     * Export des votes
     */
    public function export(Request $request)
    {
        $this->authorize('elections.votes.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');
        $bureauId = $request->get('bureau_id');

        $query = Vote::with(['electeur', 'candidat', 'bureau', 'agent']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }
        
        if ($bureauId) {
            $query->where('bureau_id', $bureauId);
        }

        $votes = $query->get();

        $filename = 'votes_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($votes, $filename);
            case 'csv':
                return $this->exportCSV($votes, $filename);
            default:
                return $this->exportExcel($votes, $filename);
        }
    }

    /**
     * Dashboard des votes
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = Vote::with(['candidat', 'bureau', 'scrutin']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        // KPIs
        $stats = Vote::getStatistiquesVotes($scrutinId);
        
        // Évolution des votes
        $evolution = Vote::getEvolutionVotes($scrutinId, '24h');
        
        // Top candidats
        $topCandidats = $query->clone()
                             ->join('candidats', 'votes.candidat_id', '=', 'candidats.id')
                             ->selectRaw('candidats.id, candidats.nom, candidats.prenom, candidats.numero_bulletin, COUNT(*) as votes')
                             ->groupBy('candidats.id', 'candidats.nom', 'candidats.prenom', 'candidats.numero_bulletin')
                             ->orderBy('votes', 'desc')
                             ->limit(10)
                             ->get();

        // Bureaux les plus actifs
        $bureauxActifs = $query->clone()
                              ->join('bureaux_vote', 'votes.bureau_id', '=', 'bureaux_vote.id')
                              ->selectRaw('bureaux_vote.id, bureaux_vote.nom, COUNT(*) as votes')
                              ->groupBy('bureaux_vote.id', 'bureaux_vote.nom')
                              ->orderBy('votes', 'desc')
                              ->limit(10)
                              ->get();

        // Détection d'anomalies
        $anomalies = Vote::detecterAnomalies($scrutinId);

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.votes.dashboard', compact(
            'stats',
            'evolution',
            'topCandidats',
            'bureauxActifs',
            'anomalies',
            'scrutins'
        ));
    }

    /**
     * Confirmation de vote (reçu pour l'électeur)
     */
    public function confirmation(Request $request)
    {
        $voteId = $request->get('vote_id');
        $hash = $request->get('hash');

        $vote = Vote::where('id', $voteId)
                   ->where('hash_vote', 'like', $hash . '%')
                   ->with(['electeur', 'bureau', 'scrutin'])
                   ->first();

        if (!$vote) {
            abort(404, 'Vote non trouvé ou hash invalide.');
        }

        return view('content.elections.votes.confirmation', compact('vote'));
    }

    // Méthodes d'export privées
    private function exportPDF($votes, $filename)
    {
        // Implémentation export PDF (sans révéler les choix individuels)
    }

    private function exportCSV($votes, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($votes) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV (données anonymisées)
            fputcsv($file, [
                'ID Vote', 'Date Heure', 'Bureau', 'Agent', 'Hash Vote', 'Valide'
            ]);

            // Données anonymisées
            foreach ($votes as $vote) {
                fputcsv($file, [
                    $vote->id,
                    $vote->date_heure_vote,
                    $vote->bureau->nom,
                    $vote->agent->name,
                    substr($vote->hash_vote, 0, 8) . '...',
                    $vote->is_valid ? 'Oui' : 'Non'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($votes, $filename)
    {
        // Implémentation export Excel
    }
}
