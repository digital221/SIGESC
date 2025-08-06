<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\VotingResult;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\BureauVote;
use App\Models\Elections\Candidat;
use App\Models\Elections\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultatsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.resultats.view']);
    }

    /**
     * Tableau de bord des résultats
     */
    public function index(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = VotingResult::with(['scrutin', 'bureau', 'candidat'])
                            ->when($scrutinId, function($q, $id) {
                                return $q->where('scrutin_id', $id);
                            });

        $resultats = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $scrutins = ElectionScrutin::with(['candidats', 'bureaux'])->get();
        
        // Statistiques globales
        $stats = $this->getStatistiquesGlobales($scrutinId);
        
        // Résultats par candidat
        $resultatsCandidats = $this->getResultatsParCandidat($scrutinId);
        
        // Résultats par bureau
        $resultatsBureaux = $this->getResultatsParBureau($scrutinId);

        return view('content.elections.resultats.index', compact(
            'resultats',
            'scrutins', 
            'stats',
            'resultatsCandidats',
            'resultatsBureaux'
        ));
    }

    /**
     * Résultats détaillés d'un scrutin
     */
    public function scrutin(ElectionScrutin $scrutin)
    {
        $scrutin->load(['candidats', 'bureaux', 'votes']);
        
        // Vérifier que les résultats sont publiés ou que l'utilisateur a les permissions
        if (!$scrutin->resultats_publies && !auth()->user()->can('elections.resultats.preview')) {
            abort(403, 'Les résultats ne sont pas encore publiés.');
        }

        // Résultats consolidés
        $resultatsConsolides = $this->calculerResultatsConsolides($scrutin);
        
        // Résultats par bureau
        $resultatsBureaux = $this->getResultatsDetaillésParBureau($scrutin);
        
        // Analyse statistique
        $analyses = $this->genererAnalyses($scrutin);
        
        // Graphiques
        $graphiques = $this->prepareGraphiques($scrutin);

        return view('content.elections.resultats.scrutin', compact(
            'scrutin',
            'resultatsConsolides',
            'resultatsBureaux',
            'analyses',
            'graphiques'
        ));
    }

    /**
     * Résultats temps réel (mode TV)
     */
    public function tempsReel(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        $mode = $request->get('mode', 'standard'); // standard, tv, mobile
        
        if (!$scrutinId) {
            $scrutin = ElectionScrutin::active()->first();
        } else {
            $scrutin = ElectionScrutin::findOrFail($scrutinId);
        }

        if (!$scrutin) {
            return redirect()->route('elections.index')
                           ->with('error', 'Aucun scrutin actif trouvé.');
        }

        // Données temps réel
        $donneesTempsReel = $this->getDonneesTempsReel($scrutin);
        
        // Sélectionner la vue selon le mode
        $vue = match($mode) {
            'tv' => 'content.elections.resultats.temps-reel-tv',
            'mobile' => 'content.elections.resultats.temps-reel-mobile',
            default => 'content.elections.resultats.temps-reel'
        };

        return view($vue, compact('scrutin', 'donneesTempsReel', 'mode'));
    }

    /**
     * API pour les données temps réel
     */
    public function apiTempsReel(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        $scrutin = ElectionScrutin::findOrFail($scrutinId);
        
        $donnees = $this->getDonneesTempsReel($scrutin);
        
        return response()->json([
            'success' => true,
            'timestamp' => now()->toISOString(),
            'scrutin' => [
                'id' => $scrutin->id,
                'title' => $scrutin->title,
                'status' => $scrutin->status,
                'election_date' => $scrutin->election_date->format('Y-m-d'),
                'resultats_publies' => $scrutin->resultats_publies
            ],
            'donnees' => $donnees
        ]);
    }

    /**
     * Consolidation des résultats
     */
    public function consolider(Request $request)
    {
        $this->authorize('elections.resultats.manage');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id'
        ]);

        try {
            DB::beginTransaction();

            $scrutin = ElectionScrutin::findOrFail($request->scrutin_id);
            
            // Vérifier que tous les bureaux sont fermés
            $bureauxOuverts = $scrutin->bureaux()->where('status', '!=', BureauVote::STATUS_FERME)->count();
            if ($bureauxOuverts > 0) {
                throw new \Exception("Tous les bureaux doivent être fermés avant la consolidation. {$bureauxOuverts} bureau(x) encore ouvert(s).");
            }

            // Consolider les résultats
            $resultatsConsolides = $this->effectuerConsolidation($scrutin);
            
            // Marquer le scrutin comme consolidé
            $scrutin->update([
                'status' => ElectionScrutin::STATUS_CONSOLIDE,
                'date_consolidation' => now(),
                'consolide_par' => auth()->id()
            ]);

            // Notifications UltraMsg
            $this->envoyerNotificationsConsolidation($scrutin, $resultatsConsolides);

            // Log d'activité
            activity()
                ->performedOn($scrutin)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'resultats_consolides',
                    'total_votes' => $resultatsConsolides['total_votes'],
                    'candidats_count' => count($resultatsConsolides['candidats'])
                ])
                ->log('Résultats consolidés');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Résultats consolidés avec succès.',
                'resultats' => $resultatsConsolides
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la consolidation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Publication des résultats
     */
    public function publier(Request $request)
    {
        $this->authorize('elections.resultats.publish');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id'
        ]);

        try {
            $scrutin = ElectionScrutin::findOrFail($request->scrutin_id);
            
            if ($scrutin->status !== ElectionScrutin::STATUS_CONSOLIDE) {
                throw new \Exception('Les résultats doivent être consolidés avant publication.');
            }

            $scrutin->update([
                'resultats_publies' => true,
                'date_publication' => now(),
                'publie_par' => auth()->id()
            ]);

            // Notifications de publication
            $this->envoyerNotificationsPublication($scrutin);

            return response()->json([
                'success' => true,
                'message' => 'Résultats publiés avec succès.',
                'url_public' => route('elections.resultats.public', $scrutin->id)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Résultats publics (sans authentification)
     */
    public function public(ElectionScrutin $scrutin)
    {
        if (!$scrutin->resultats_publies) {
            abort(404, 'Résultats non disponibles.');
        }

        $resultatsConsolides = $this->calculerResultatsConsolides($scrutin);
        $graphiques = $this->prepareGraphiques($scrutin);

        return view('content.elections.resultats.public', compact(
            'scrutin',
            'resultatsConsolides',
            'graphiques'
        ));
    }

    /**
     * Export des résultats
     */
    public function export(Request $request)
    {
        $this->authorize('elections.resultats.export');

        $scrutinId = $request->get('scrutin_id');
        $format = $request->get('format', 'pdf');
        $type = $request->get('type', 'complet'); // complet, resume, par_bureau

        $scrutin = ElectionScrutin::findOrFail($scrutinId);
        $resultats = $this->calculerResultatsConsolides($scrutin);

        $filename = "resultats_{$scrutin->slug}_" . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'excel':
                return $this->exportExcel($scrutin, $resultats, $type, $filename);
            case 'csv':
                return $this->exportCSV($scrutin, $resultats, $type, $filename);
            case 'json':
                return $this->exportJSON($scrutin, $resultats, $filename);
            default:
                return $this->exportPDF($scrutin, $resultats, $type, $filename);
        }
    }

    /**
     * Comparaison de scrutins
     */
    public function comparaison(Request $request)
    {
        $scrutinIds = $request->get('scrutin_ids', []);
        
        if (count($scrutinIds) < 2) {
            return back()->with('error', 'Sélectionnez au moins 2 scrutins pour la comparaison.');
        }

        $scrutins = ElectionScrutin::whereIn('id', $scrutinIds)
                                  ->with(['candidats', 'bureaux'])
                                  ->get();

        $comparaisons = [];
        foreach ($scrutins as $scrutin) {
            $comparaisons[$scrutin->id] = $this->calculerResultatsConsolides($scrutin);
        }

        return view('content.elections.resultats.comparaison', compact('scrutins', 'comparaisons'));
    }

    /**
     * Simulation de résultats
     */
    public function simulation(Request $request)
    {
        $this->authorize('elections.resultats.simulate');

        $scrutinId = $request->get('scrutin_id');
        $scenarios = $request->get('scenarios', []);

        $scrutin = ElectionScrutin::findOrFail($scrutinId);
        
        $simulations = [];
        foreach ($scenarios as $scenario) {
            $simulations[] = $this->simulerScenario($scrutin, $scenario);
        }

        return view('content.elections.resultats.simulation', compact('scrutin', 'simulations'));
    }

    // Méthodes privées pour les calculs

    private function getStatistiquesGlobales($scrutinId = null)
    {
        $query = Vote::valid();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return [
            'total_votes' => $query->count(),
            'votes_aujourd_hui' => $query->clone()->today()->count(),
            'votes_derniere_heure' => $query->clone()->where('created_at', '>=', now()->subHour())->count(),
            'bureaux_actifs' => BureauVote::where('status', BureauVote::STATUS_OUVERT)->count(),
            'bureaux_fermes' => BureauVote::where('status', BureauVote::STATUS_FERME)->count(),
            'taux_participation_global' => $this->calculerTauxParticipationGlobal($scrutinId)
        ];
    }

    private function getResultatsParCandidat($scrutinId = null)
    {
        $query = Vote::valid()
                    ->join('candidats', 'votes.candidat_id', '=', 'candidats.id')
                    ->selectRaw('
                        candidats.id,
                        candidats.nom,
                        candidats.prenom,
                        candidats.numero_bulletin,
                        candidats.parti_politique,
                        COUNT(*) as total_votes,
                        ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM votes WHERE is_valid = 1' . 
                        ($scrutinId ? " AND scrutin_id = {$scrutinId}" : '') . ')), 2) as pourcentage
                    ')
                    ->groupBy('candidats.id', 'candidats.nom', 'candidats.prenom', 'candidats.numero_bulletin', 'candidats.parti_politique');

        if ($scrutinId) {
            $query->where('votes.scrutin_id', $scrutinId);
        }

        return $query->orderBy('total_votes', 'desc')->get();
    }

    private function getResultatsParBureau($scrutinId = null)
    {
        $query = Vote::valid()
                    ->join('bureaux_vote', 'votes.bureau_id', '=', 'bureaux_vote.id')
                    ->selectRaw('
                        bureaux_vote.id,
                        bureaux_vote.nom,
                        bureaux_vote.ville,
                        bureaux_vote.pays,
                        COUNT(*) as total_votes,
                        bureaux_vote.electeurs_inscrits,
                        ROUND((COUNT(*) * 100.0 / bureaux_vote.electeurs_inscrits), 2) as taux_participation
                    ')
                    ->groupBy('bureaux_vote.id', 'bureaux_vote.nom', 'bureaux_vote.ville', 'bureaux_vote.pays', 'bureaux_vote.electeurs_inscrits');

        if ($scrutinId) {
            $query->where('votes.scrutin_id', $scrutinId);
        }

        return $query->orderBy('total_votes', 'desc')->get();
    }

    private function calculerResultatsConsolides(ElectionScrutin $scrutin)
    {
        $totalVotes = Vote::valid()->where('scrutin_id', $scrutin->id)->count();
        $totalElecteurs = $scrutin->bureaux()->sum('electeurs_inscrits');
        
        $candidats = $scrutin->candidats()
                            ->withCount(['votes as total_votes' => function($query) {
                                $query->where('is_valid', true);
                            }])
                            ->orderBy('total_votes', 'desc')
                            ->get()
                            ->map(function($candidat) use ($totalVotes) {
                                $candidat->pourcentage = $totalVotes > 0 ? 
                                    round(($candidat->total_votes / $totalVotes) * 100, 2) : 0;
                                return $candidat;
                            });

        return [
            'total_votes' => $totalVotes,
            'total_electeurs' => $totalElecteurs,
            'taux_participation' => $totalElecteurs > 0 ? round(($totalVotes / $totalElecteurs) * 100, 2) : 0,
            'candidats' => $candidats,
            'vainqueur' => $candidats->first(),
            'votes_blancs' => 0, // À implémenter si nécessaire
            'votes_nuls' => Vote::where('scrutin_id', $scrutin->id)->where('is_valid', false)->count()
        ];
    }

    private function getDonneesTempsReel(ElectionScrutin $scrutin)
    {
        $resultats = $this->calculerResultatsConsolides($scrutin);
        
        return [
            'resultats_consolides' => $resultats,
            'evolution_votes' => $this->getEvolutionVotes($scrutin),
            'bureaux_status' => $this->getBureauxStatus($scrutin),
            'derniere_mise_a_jour' => now()->format('d/m/Y H:i:s')
        ];
    }

    private function effectuerConsolidation(ElectionScrutin $scrutin)
    {
        // Recalculer tous les résultats
        $resultats = $this->calculerResultatsConsolides($scrutin);
        
        // Sauvegarder dans la table voting_results
        VotingResult::where('scrutin_id', $scrutin->id)->delete();
        
        foreach ($resultats['candidats'] as $candidat) {
            VotingResult::create([
                'scrutin_id' => $scrutin->id,
                'candidat_id' => $candidat->id,
                'total_votes' => $candidat->total_votes,
                'pourcentage' => $candidat->pourcentage,
                'rang' => $candidat->total_votes > 0 ? 
                    VotingResult::where('scrutin_id', $scrutin->id)
                                ->where('total_votes', '>', $candidat->total_votes)
                                ->count() + 1 : null,
                'is_winner' => $candidat->id === $resultats['vainqueur']?->id,
                'created_by' => auth()->id()
            ]);
        }
        
        return $resultats;
    }

    private function envoyerNotificationsConsolidation(ElectionScrutin $scrutin, array $resultats)
    {
        $message = "📊 RÉSULTATS CONSOLIDÉS\n\n" .
                  "Scrutin: {$scrutin->title}\n" .
                  "📅 Date: {$scrutin->election_date->format('d/m/Y')}\n\n" .
                  "🗳️ Total votes: " . number_format($resultats['total_votes']) . "\n" .
                  "👥 Participation: {$resultats['taux_participation']}%\n\n" .
                  "🏆 Vainqueur: {$resultats['vainqueur']?->nom_complet}\n" .
                  "📊 Score: {$resultats['vainqueur']?->pourcentage}%\n\n" .
                  "Les résultats sont maintenant consolidés.";

        // Envoyer aux superviseurs
        $superviseurs = \App\Models\User::role(['admin', 'supervisor'])->get();
        foreach ($superviseurs as $superviseur) {
            if ($superviseur->phone) {
                app('ultramsg')->sendMessage($superviseur->phone, $message);
            }
        }
    }

    private function envoyerNotificationsPublication(ElectionScrutin $scrutin)
    {
        $message = "🎉 RÉSULTATS PUBLIÉS\n\n" .
                  "Les résultats du scrutin sont maintenant publics:\n\n" .
                  "🗳️ {$scrutin->title}\n" .
                  "📅 {$scrutin->election_date->format('d/m/Y')}\n\n" .
                  "Consultez les résultats sur le portail public.";

        // Notification générale (peut être étendue)
        $users = \App\Models\User::whereNotNull('phone')->get();
        foreach ($users as $user) {
            app('ultramsg')->sendMessage($user->phone, $message);
        }
    }

    // Méthodes d'export
    private function exportPDF($scrutin, $resultats, $type, $filename)
    {
        // Implémentation export PDF
    }

    private function exportExcel($scrutin, $resultats, $type, $filename)
    {
        // Implémentation export Excel
    }

    private function exportCSV($scrutin, $resultats, $type, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($resultats) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Candidat', 'Parti', 'Votes', 'Pourcentage', 'Rang']);

            foreach ($resultats['candidats'] as $candidat) {
                fputcsv($file, [
                    $candidat->nom_complet,
                    $candidat->parti_politique,
                    $candidat->total_votes,
                    $candidat->pourcentage . '%',
                    $candidat->rang ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportJSON($scrutin, $resultats, $filename)
    {
        return response()->json($resultats)
                        ->header('Content-Disposition', 'attachment; filename="' . $filename . '.json"');
    }
}
