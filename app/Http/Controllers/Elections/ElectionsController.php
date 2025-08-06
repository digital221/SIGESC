<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\BureauVote;
use App\Models\Elections\Candidat;
use App\Models\Elections\Electeur;
use App\Models\Elections\IncidentElectoral;
use App\Models\Elections\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ElectionsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_elections']);
    }

    /**
     * Vue principale du module Élections
     */
    public function index(Request $request)
    {
        // Statistiques générales
        $stats = [
            'total_scrutins' => ElectionScrutin::count(),
            'scrutins_actifs' => ElectionScrutin::active()->count(),
            'total_electeurs' => Electeur::count(),
            'electeurs_valides' => Electeur::where('status', 'approved')->count(),
            'total_bureaux' => BureauVote::count(),
            'bureaux_actifs' => BureauVote::where('status', 'active')->count(),
            'total_candidats' => Candidat::active()->count(),
            'incidents_ouverts' => IncidentElectoral::where('status', 'open')->count(),
            'votes_aujourd_hui' => Vote::whereDate('created_at', today())->count()
        ];

        // Élections récentes avec leurs statistiques
        $elections = ElectionScrutin::with(['bureaux', 'candidats', 'electeurs'])
                                  ->latest()
                                  ->limit(5)
                                  ->get()
                                  ->map(function($scrutin) {
                                      return [
                                          'scrutin' => $scrutin,
                                          'progression' => $scrutin->getProgressionVote(),
                                          'participation' => $scrutin->getTauxParticipation(),
                                          'incidents' => $scrutin->incidents()->count()
                                      ];
                                  });

        // Incidents récents critiques
        $incidents_critiques = IncidentElectoral::with(['bureau', 'signaleur'])
                                               ->where('severity', 'critical')
                                               ->where('status', 'open')
                                               ->latest()
                                               ->limit(5)
                                               ->get();

        // Activité temps réel (dernières 24h)
        $activite_recente = [
            'nouveaux_electeurs' => Electeur::where('created_at', '>=', now()->subDay())->count(),
            'votes_enregistres' => Vote::where('created_at', '>=', now()->subDay())->count(),
            'incidents_signales' => IncidentElectoral::where('created_at', '>=', now()->subDay())->count(),
            'bureaux_actifs' => BureauVote::where('status', 'active')->count()
        ];

        // Données pour les graphiques
        $graphiques = [
            'evolution_inscriptions' => $this->getEvolutionInscriptions(),
            'repartition_bureaux' => $this->getRepartitionBureaux(),
            'incidents_par_type' => $this->getIncidentsParType(),
            'participation_par_heure' => $this->getParticipationParHeure()
        ];

        return view('content.elections.index', compact(
            'stats',
            'elections', 
            'incidents_critiques',
            'activite_recente',
            'graphiques'
        ));
    }

    /**
     * Afficher le formulaire de création d'un nouveau scrutin
     */
    public function create()
    {
        return view('content.elections.create');
    }

    /**
     * Enregistrer un nouveau scrutin
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:presidential,legislative,local,referendum',
            'election_date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $scrutin = ElectionScrutin::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'election_date' => $request->election_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'draft',
            'is_active' => false,
        ]);

        return redirect()->route('elections.index')
                        ->with('success', 'Scrutin créé avec succès.');
    }

    /**
     * Afficher un scrutin spécifique
     */
    public function show(ElectionScrutin $scrutin)
    {
        $scrutin->load(['candidats', 'bureaux', 'electeurs', 'incidents']);
        
        return view('content.elections.show', compact('scrutin'));
    }

    /**
     * Afficher le formulaire d'édition d'un scrutin
     */
    public function edit(ElectionScrutin $scrutin)
    {
        return view('content.elections.edit', compact('scrutin'));
    }

    /**
     * Mettre à jour un scrutin
     */
    public function update(Request $request, ElectionScrutin $scrutin)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:presidential,legislative,local,referendum',
            'election_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $scrutin->update([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'election_date' => $request->election_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('elections.index')
                        ->with('success', 'Scrutin mis à jour avec succès.');
    }

    /**
     * Supprimer un scrutin
     */
    public function destroy(ElectionScrutin $scrutin)
    {
        $scrutin->delete();
        
        return redirect()->route('elections.index')
                        ->with('success', 'Scrutin supprimé avec succès.');
    }

    /**
     * Dashboard avancé des élections
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        // Sélection du scrutin actif
        $scrutin_actuel = $scrutinId ? 
            ElectionScrutin::findOrFail($scrutinId) : 
            ElectionScrutin::active()->first();

        if (!$scrutin_actuel) {
            return redirect()->route('elections.create')
                           ->with('warning', 'Aucun scrutin actif. Créez d\'abord un scrutin.');
        }

        // KPIs du scrutin sélectionné
        $kpis = [
            'electeurs_inscrits' => $scrutin_actuel->electeurs()->valides()->count(),
            'bureaux_ouverts' => $scrutin_actuel->bureaux()->where('status', 'ouvert')->count(),
            'votes_enregistres' => $scrutin_actuel->votes()->count(),
            'taux_participation' => $scrutin_actuel->getTauxParticipation(),
            'candidats_actifs' => $scrutin_actuel->candidats()->active()->count(),
            'incidents_actifs' => $scrutin_actuel->incidents()->where('status', 'open')->count()
        ];

        // Résultats en temps réel
        $resultats_temps_reel = $scrutin_actuel->candidats()
                                              ->active()
                                              ->with('votes')
                                              ->get()
                                              ->map(function($candidat) {
                                                  $votes = $candidat->votes()->count();
                                                  return [
                                                      'candidat' => $candidat,
                                                      'votes' => $votes,
                                                      'pourcentage' => $candidat->scrutin->total_votes_cast > 0 ? 
                                                          round(($votes / $candidat->scrutin->total_votes_cast) * 100, 2) : 0
                                                  ];
                                              })
                                              ->sortByDesc('votes');

        // Carte des bureaux avec statuts
        $bureaux_carte = $scrutin_actuel->bureaux()
                                       ->with(['electeurs', 'incidents'])
                                       ->get()
                                       ->map(function($bureau) {
                                           return [
                                               'id' => $bureau->id,
                                               'nom' => $bureau->nom,
                                               'latitude' => $bureau->latitude,
                                               'longitude' => $bureau->longitude,
                                               'status' => $bureau->status,
                                               'electeurs_inscrits' => $bureau->electeurs()->count(),
                                               'votes_enregistres' => $bureau->votes()->count(),
                                               'incidents_ouverts' => $bureau->incidents()->where('status', 'open')->count(),
                                               'taux_participation' => $bureau->getTauxParticipation()
                                           ];
                                       });

        // Timeline des événements
        $timeline = collect()
            ->merge($scrutin_actuel->votes()->with(['electeur', 'bureau'])->latest()->limit(10)->get()->map(function($vote) {
                return [
                    'type' => 'vote',
                    'icon' => 'mdi-vote',
                    'color' => 'success',
                    'time' => $vote->created_at,
                    'title' => 'Vote enregistré',
                    'description' => "Bureau: {$vote->bureau->nom}",
                    'details' => "Électeur validé"
                ];
            }))
            ->merge($scrutin_actuel->incidents()->with(['bureau', 'signaleur'])->latest()->limit(5)->get()->map(function($incident) {
                return [
                    'type' => 'incident',
                    'icon' => 'mdi-alert',
                    'color' => $incident->gravite_color,
                    'time' => $incident->created_at,
                    'title' => $incident->titre,
                    'description' => "Bureau: {$incident->bureau->nom}",
                    'details' => "Gravité: {$incident->gravite_display}"
                ];
            }))
            ->sortByDesc('time')
            ->take(15);

        // Alertes système
        $alertes = $this->getAlertes($scrutin_actuel);

        return view('content.elections.dashboard', compact(
            'scrutin_actuel',
            'kpis',
            'resultats_temps_reel',
            'bureaux_carte',
            'timeline',
            'alertes'
        ));
    }

    /**
     * Activation d'un scrutin
     */
    public function activerScrutin(Request $request, ElectionScrutin $scrutin)
    {
        $this->authorize('elections.manage');

        try {
            DB::beginTransaction();

            // Désactiver les autres élections
            ElectionScrutin::where('id', '!=', $scrutin->id)
                          ->update(['is_active' => false]);

            // Activer le scrutin sélectionné
            $scrutin->update(['is_active' => true]);

            // Notification UltraMsg aux agents
            $message = "🗳️ SCRUTIN ACTIVÉ\n\n" .
                      "Le scrutin '{$scrutin->title}' est maintenant actif.\n\n" .
                      "📅 Date: {$scrutin->election_date->format('d/m/Y')}\n" .
                      "🏢 Bureaux: {$scrutin->bureaux()->count()}\n" .
                      "👥 Électeurs: {$scrutin->electeurs()->valides()->count()}\n\n" .
                      "Préparation des opérations de vote.";

            foreach ($scrutin->agents as $agent) {
                app('ultramsg')->sendMessage($agent->telephone, $message);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Scrutin activé avec succès',
                'redirect' => route('elections.dashboard', ['scrutin_id' => $scrutin->id])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'activation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ouverture des bureaux de vote
     */
    public function ouvrirBureaux(Request $request, ElectionScrutin $scrutin)
    {
        $this->authorize('elections.manage');

        $request->validate([
            'bureaux_ids' => 'required|array',
            'bureaux_ids.*' => 'exists:bureaux_vote,id'
        ]);

        try {
            DB::beginTransaction();

            $bureaux = BureauVote::whereIn('id', $request->bureaux_ids)
                                ->where('scrutin_id', $scrutin->id)
                                ->get();

            $ouverts = 0;
            foreach ($bureaux as $bureau) {
                if ($bureau->peutOuvrir()) {
                    $bureau->ouvrir(auth()->user());
                    $ouverts++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$ouverts} bureau(x) ouvert(s) avec succès",
                'bureaux_ouverts' => $ouverts
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ouverture: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fermeture des bureaux de vote
     */
    public function fermerBureaux(Request $request, ElectionScrutin $scrutin)
    {
        $this->authorize('elections.manage');

        $request->validate([
            'bureaux_ids' => 'required|array',
            'bureaux_ids.*' => 'exists:bureaux_vote,id'
        ]);

        try {
            DB::beginTransaction();

            $bureaux = BureauVote::whereIn('id', $request->bureaux_ids)
                                ->where('scrutin_id', $scrutin->id)
                                ->get();

            $fermes = 0;
            foreach ($bureaux as $bureau) {
                $bureau->fermer(auth()->user());
                $fermes++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$fermes} bureau(x) fermé(s) avec succès",
                'bureaux_fermes' => $fermes
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la fermeture: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export des résultats
     */
    public function exportResultats(Request $request, ElectionScrutin $scrutin)
    {
        $this->authorize('elections.export');

        $format = $request->get('format', 'pdf');

        try {
            switch ($format) {
                case 'pdf':
                    return $this->exportResultatsPDF($scrutin);
                case 'excel':
                    return $this->exportResultatsExcel($scrutin);
                case 'csv':
                    return $this->exportResultatsCSV($scrutin);
                default:
                    throw new \Exception('Format non supporté');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'export: ' . $e->getMessage());
        }
    }

    /**
     * API pour les données temps réel
     */
    public function apiTempsReel(Request $request, ElectionScrutin $scrutin)
    {
        $type = $request->get('type', 'all');

        $data = [];

        if ($type === 'all' || $type === 'votes') {
            $data['votes'] = [
                'total' => $scrutin->votes()->count(),
                'derniere_heure' => $scrutin->votes()->where('created_at', '>=', now()->subHour())->count(),
                'par_bureau' => $scrutin->bureaux()->withCount('votes')->get()->pluck('votes_count', 'nom')
            ];
        }

        if ($type === 'all' || $type === 'incidents') {
            $data['incidents'] = [
                'total' => $scrutin->incidents()->count(),
                'ouverts' => $scrutin->incidents()->where('status', 'open')->count(),
                'critiques' => $scrutin->incidents()->where('severity', 'critical')->count()
            ];
        }

        if ($type === 'all' || $type === 'participation') {
            $data['participation'] = [
                'taux_global' => $scrutin->getTauxParticipation(),
                'par_bureau' => $scrutin->bureaux()->get()->map(function($bureau) {
                    return [
                        'nom' => $bureau->nom,
                        'taux' => $bureau->getTauxParticipation()
                    ];
                })
            ];
        }

        return response()->json($data);
    }

    // Méthodes privées pour les données graphiques
    private function getEvolutionInscriptions()
    {
        return Electeur::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                      ->where('created_at', '>=', now()->subDays(30))
                      ->groupBy('date')
                      ->orderBy('date')
                      ->get()
                      ->pluck('count', 'date');
    }

    private function getRepartitionBureaux()
    {
        return BureauVote::selectRaw('country, COUNT(*) as count')
                        ->groupBy('country')
                        ->pluck('count', 'country');
    }

    private function getIncidentsParType()
    {
        return IncidentElectoral::selectRaw('type, COUNT(*) as count')
                               ->groupBy('type')
                               ->pluck('count', 'type');
    }

    private function getParticipationParHeure()
    {
        return Vote::selectRaw('HOUR(created_at) as heure, COUNT(*) as count')
                  ->whereDate('created_at', today())
                  ->groupBy('heure')
                  ->orderBy('heure')
                  ->get()
                  ->pluck('count', 'heure');
    }

    private function getAlertes(ElectionScrutin $scrutin)
    {
        $alertes = [];

        // Incidents critiques non résolus
        $incidents_critiques = $scrutin->incidents()->where('severity', 'critical')->where('status', 'open')->count();
        if ($incidents_critiques > 0) {
            $alertes[] = [
                'type' => 'danger',
                'icon' => 'mdi-alert-circle',
                'title' => 'Incidents critiques',
                'message' => "{$incidents_critiques} incident(s) critique(s) nécessitent une attention immédiate",
                'action' => route('elections.incidents.index', ['gravite' => 'critique'])
            ];
        }

        // Bureaux avec faible participation
        $bureaux_faible_participation = $scrutin->bureaux()->get()->filter(function($bureau) {
            return $bureau->getTauxParticipation() < 30 && $bureau->status === 'ouvert';
        });

        if ($bureaux_faible_participation->count() > 0) {
            $alertes[] = [
                'type' => 'warning',
                'icon' => 'mdi-chart-line-variant',
                'title' => 'Faible participation',
                'message' => "{$bureaux_faible_participation->count()} bureau(x) avec moins de 30% de participation",
                'action' => route('elections.bureaux.index', ['participation' => 'faible'])
            ];
        }

        // Bureaux sans activité récente
        $bureaux_inactifs = $scrutin->bureaux()->whereDoesntHave('votes', function($query) {
            $query->where('created_at', '>=', now()->subHours(2));
        })->where('status', 'ouvert')->count();

        if ($bureaux_inactifs > 0) {
            $alertes[] = [
                'type' => 'info',
                'icon' => 'mdi-clock-alert',
                'title' => 'Bureaux inactifs',
                'message' => "{$bureaux_inactifs} bureau(x) sans activité depuis 2h",
                'action' => route('elections.bureaux.index', ['activite' => 'inactive'])
            ];
        }

        return $alertes;
    }

    /**
     * Mode TV/Kiosque - Affichage public des résultats
     */
    public function tvMode(ElectionScrutin $scrutin)
    {
        // Vérifier que les résultats sont publics
        if (!$scrutin->results_validated || $scrutin->status !== ElectionScrutin::STATUS_VALIDATED) {
            abort(404, 'Résultats non disponibles pour affichage public');
        }

        // Statistiques générales
        $stats = [
            'total_electeurs' => $scrutin->total_registered_voters ?? 0,
            'total_votes' => $scrutin->total_votes_cast ?? 0,
            'taux_participation' => $scrutin->participation_rate ?? 0,
            'bureaux_total' => BureauVote::count(),
            'bureaux_actifs' => BureauVote::where('status', 'active')->count()
        ];

        // Résultats par candidat avec pourcentages
        $resultats = $scrutin->candidats()->with(['votes' => function($query) use ($scrutin) {
            $query->where('scrutin_id', $scrutin->id);
        }])->get()->map(function($candidat) use ($scrutin) {
            $votes = $candidat->votes->sum('nombre_voix');
            $pourcentage = $scrutin->total_votes_cast > 0 ? round(($votes / $scrutin->total_votes_cast) * 100, 2) : 0;
            
            return [
                'id' => $candidat->id,
                'nom_complet' => $candidat->nom_complet,
                'numero_bulletin' => $candidat->numero_bulletin,
                'parti_politique' => $candidat->parti_politique,
                'couleur_representant' => $candidat->couleur_representant ?? '#007bff',
                'photo_candidat' => $candidat->photo_candidat ? asset('storage/' . $candidat->photo_candidat) : null,
                'logo_parti' => $candidat->logo_parti ? asset('storage/' . $candidat->logo_parti) : null,
                'votes' => $votes,
                'pourcentage' => $pourcentage
            ];
        })->sortByDesc('votes');

        // Résultats par zone géographique
        $resultats_zones = $scrutin->bureaux()->with(['votes.candidat'])->get()
            ->groupBy('country')
            ->map(function($bureaux, $country) {
                $total_votes_country = $bureaux->sum(function($bureau) {
                    return $bureau->votes->sum('nombre_voix');
                });
                
                $candidats_country = $bureaux->flatMap(function($bureau) {
                    return $bureau->votes;
                })->groupBy('candidat_id')->map(function($votes, $candidat_id) use ($total_votes_country) {
                    $candidat = $votes->first()->candidat;
                    $total_votes_candidat = $votes->sum('nombre_voix');
                    $pourcentage = $total_votes_country > 0 ? round(($total_votes_candidat / $total_votes_country) * 100, 2) : 0;
                    
                    return [
                        'candidat' => $candidat->nom_complet,
                        'votes' => $total_votes_candidat,
                        'pourcentage' => $pourcentage,
                        'couleur' => $candidat->couleur_representant ?? '#007bff'
                    ];
                })->sortByDesc('votes');
                
                return [
                    'country' => $country,
                    'total_votes' => $total_votes_country,
                    'candidats' => $candidats_country->values()
                ];
            });

        // Données pour graphiques temps réel
        $graphique_data = [
            'labels' => $resultats->pluck('nom_complet')->toArray(),
            'data' => $resultats->pluck('votes')->toArray(),
            'backgroundColor' => $resultats->pluck('couleur_representant')->toArray(),
            'pourcentages' => $resultats->pluck('pourcentage')->toArray()
        ];

        // Dernière mise à jour
        $derniere_maj = $scrutin->votes()->latest()->first()?->created_at ?? $scrutin->updated_at;

        return view('content.elections.tv-mode', compact(
            'scrutin',
            'stats', 
            'resultats',
            'resultats_zones',
            'graphique_data',
            'derniere_maj'
        ));
    }

    // Méthodes d'export (à implémenter selon les besoins)
    private function exportResultatsPDF(ElectionScrutin $scrutin)
    {
        // Implémentation export PDF
    }

    private function exportResultatsExcel(ElectionScrutin $scrutin)
    {
        // Implémentation export Excel
    }

    private function exportResultatsCSV(ElectionScrutin $scrutin)
    {
        // Implémentation export CSV
    }
}
