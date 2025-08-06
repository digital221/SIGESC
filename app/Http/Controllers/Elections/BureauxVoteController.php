<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\BureauVote;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\Electeur;
use App\Models\Elections\ElectoralAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BureauxVoteController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.bureaux.view']);
    }

    /**
     * Liste des bureaux de vote
     */
    public function index(Request $request)
    {
        $query = BureauVote::with(['scrutin', 'electeurs', 'agents', 'incidents'])
                          ->when($request->scrutin_id, function($q, $scrutinId) {
                              return $q->where('scrutin_id', $scrutinId);
                          })
                          ->when($request->pays, function($q, $pays) {
                              return $q->where('pays', $pays);
                          })
                          ->when($request->status, function($q, $status) {
                              return $q->where('status', $status);
                          })
                          ->when($request->search, function($q, $search) {
                              return $q->where(function($query) use ($search) {
                                  $query->where('nom', 'like', "%{$search}%")
                                        ->orWhere('adresse', 'like', "%{$search}%")
                                        ->orWhere('ville', 'like', "%{$search}%");
                              });
                          });

        $bureaux = $query->orderBy('nom')->paginate(15);
        
        $scrutins = ElectionScrutin::active()->get();
        
        $stats = [
            'total_bureaux' => BureauVote::count(),
            'bureaux_actifs' => BureauVote::actifs()->count(),
            'bureaux_ouverts' => BureauVote::where('status', 'ouvert')->count(),
            'bureaux_fermes' => BureauVote::where('status', 'ferme')->count(),
            'capacite_totale' => BureauVote::sum('capacite_max'),
            'electeurs_inscrits' => BureauVote::sum('electeurs_inscrits'),
            'votes_enregistres' => BureauVote::sum('total_votes_cast'),
            'par_pays' => BureauVote::selectRaw('pays, COUNT(*) as count')
                                   ->groupBy('pays')
                                   ->pluck('count', 'pays')
        ];

        return view('content.elections.bureaux.index', compact('bureaux', 'scrutins', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create(Request $request)
    {
        $this->authorize('elections.bureaux.create');
        
        $scrutins = ElectionScrutin::active()->get();
        $scrutinId = $request->get('scrutin_id');
        
        $scrutin = $scrutinId ? ElectionScrutin::findOrFail($scrutinId) : null;

        return view('content.elections.bureaux.create', compact('scrutins', 'scrutin'));
    }

    /**
     * Enregistrement d'un nouveau bureau
     */
    public function store(Request $request)
    {
        $this->authorize('elections.bureaux.create');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'nom' => 'required|string|max:255',
            'code_bureau' => 'required|string|max:20|unique:bureaux_vote,code_bureau',
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:100',
            'code_postal' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'capacite_max' => 'required|integer|min:1|max:2000',
            'heure_ouverture' => 'required|date_format:H:i',
            'heure_fermeture' => 'required|date_format:H:i|after:heure_ouverture',
            'contact_responsable' => 'nullable|string|max:255',
            'telephone_bureau' => 'nullable|string|max:20',
            'email_bureau' => 'nullable|email|max:255',
            'equipements' => 'nullable|array',
            'accessibilite' => 'nullable|array',
            'instructions_acces' => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['created_by'] = auth()->id();
            $data['status'] = BureauVote::STATUS_PREPARATION;
            $data['electeurs_inscrits'] = 0;
            $data['total_votes_cast'] = 0;
            $data['is_active'] = true;

            $bureau = BureauVote::create($data);

            // Notification UltraMsg aux superviseurs
            $scrutin = ElectionScrutin::find($request->scrutin_id);
            $message = "🏢 NOUVEAU BUREAU DE VOTE\n\n" .
                      "Un nouveau bureau a été créé:\n\n" .
                      "📍 Nom: {$bureau->nom}\n" .
                      "🏛️ Code: {$bureau->code_bureau}\n" .
                      "📍 Lieu: {$bureau->adresse_complete}\n" .
                      "👥 Capacité: {$bureau->capacite_max} électeurs\n\n" .
                      "🗳️ Scrutin: {$scrutin->title}\n\n" .
                      "Le bureau est en préparation.";

            // Envoyer aux superviseurs du système
            $superviseurs = \App\Models\User::role('supervisor')->get();
            foreach ($superviseurs as $superviseur) {
                if ($superviseur->phone) {
                    app('ultramsg')->sendMessage($superviseur->phone, $message);
                }
            }

            // Log d'activité
            activity()
                ->performedOn($bureau)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'bureau_created',
                    'scrutin' => $scrutin->title,
                    'code_bureau' => $bureau->code_bureau
                ])
                ->log('Nouveau bureau de vote créé');

            DB::commit();

            return redirect()->route('elections.bureaux.show', $bureau)
                           ->with('success', 'Bureau de vote créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    /**
     * Affichage d'un bureau
     */
    public function show(BureauVote $bureau)
    {
        $bureau->load(['scrutin', 'electeurs', 'agents', 'incidents', 'votes']);
        
        // Statistiques du bureau
        $stats = [
            'electeurs_inscrits' => $bureau->electeurs()->count(),
            'electeurs_ayant_vote' => $bureau->electeurs()->ayantVote()->count(),
            'taux_participation' => $bureau->getTauxParticipation(),
            'capacite_restante' => $bureau->capacite_restante,
            'votes_par_heure' => $bureau->getVotesParHeure(),
            'incidents_ouverts' => $bureau->incidents()->ouverts()->count(),
            'agents_assignes' => $bureau->agents()->count()
        ];

        return view('content.elections.bureaux.show', compact('bureau', 'stats'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(BureauVote $bureau)
    {
        $this->authorize('elections.bureaux.edit');
        
        $scrutins = ElectionScrutin::active()->get();
        
        return view('content.elections.bureaux.edit', compact('bureau', 'scrutins'));
    }

    /**
     * Mise à jour d'un bureau
     */
    public function update(Request $request, BureauVote $bureau)
    {
        $this->authorize('elections.bureaux.edit');

        $request->validate([
            'nom' => 'required|string|max:255',
            'code_bureau' => 'required|string|max:20|unique:bureaux_vote,code_bureau,' . $bureau->id,
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:100',
            'code_postal' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'capacite_max' => 'required|integer|min:1|max:2000',
            'heure_ouverture' => 'required|date_format:H:i',
            'heure_fermeture' => 'required|date_format:H:i|after:heure_ouverture',
            'contact_responsable' => 'nullable|string|max:255',
            'telephone_bureau' => 'nullable|string|max:20',
            'email_bureau' => 'nullable|email|max:255',
            'equipements' => 'nullable|array',
            'accessibilite' => 'nullable|array',
            'instructions_acces' => 'nullable|string|max:1000'
        ]);

        try {
            $bureau->update($request->all());

            // Log d'activité
            activity()
                ->performedOn($bureau)
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'bureau_updated'])
                ->log('Bureau de vote mis à jour');

            return redirect()->route('elections.bureaux.show', $bureau)
                           ->with('success', 'Bureau mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Ouverture d'un bureau
     */
    public function ouvrir(BureauVote $bureau)
    {
        $this->authorize('elections.bureaux.manage');

        try {
            $bureau->ouvrir(auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Bureau ouvert avec succès.',
                'status' => $bureau->status_display,
                'heure_ouverture' => $bureau->heure_ouverture_effective?->format('H:i')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fermeture d'un bureau
     */
    public function fermer(BureauVote $bureau)
    {
        $this->authorize('elections.bureaux.manage');

        try {
            $bureau->fermer(auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Bureau fermé avec succès.',
                'status' => $bureau->status_display,
                'heure_fermeture' => $bureau->heure_fermeture_effective?->format('H:i'),
                'total_votes' => $bureau->total_votes_cast
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assignation d'agents à un bureau
     */
    public function assignerAgents(Request $request, BureauVote $bureau)
    {
        $this->authorize('elections.bureaux.manage');

        $request->validate([
            'agent_ids' => 'required|array',
            'agent_ids.*' => 'exists:electoral_agents,id'
        ]);

        try {
            DB::beginTransaction();

            $agents = ElectoralAgent::whereIn('id', $request->agent_ids)->get();
            
            foreach ($agents as $agent) {
                $agent->update(['bureau_id' => $bureau->id]);
            }

            // Notification UltraMsg aux agents
            foreach ($agents as $agent) {
                if ($agent->user->phone) {
                    app('ultramsg')->sendMessage(
                        $agent->user->phone,
                        "📍 ASSIGNATION BUREAU\n\n" .
                        "Bonjour {$agent->user->name},\n\n" .
                        "Vous avez été assigné(e) au bureau:\n\n" .
                        "🏢 {$bureau->nom}\n" .
                        "📍 {$bureau->adresse_complete}\n" .
                        "👤 Rôle: {$agent->role_display}\n\n" .
                        "🗳️ Scrutin: {$bureau->scrutin->title}\n" .
                        "📅 Date: {$bureau->scrutin->election_date->format('d/m/Y')}\n\n" .
                        "Présentez-vous 30 minutes avant l'ouverture."
                    );
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($agents) . ' agent(s) assigné(s) avec succès.',
                'agents_count' => $bureau->agents()->count()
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
     * Carte interactive des bureaux
     */
    public function carte(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = BureauVote::with(['scrutin', 'electeurs'])
                          ->whereNotNull('latitude')
                          ->whereNotNull('longitude');
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $bureaux = $query->get()->map(function($bureau) {
            return [
                'id' => $bureau->id,
                'nom' => $bureau->nom,
                'code' => $bureau->code_bureau,
                'latitude' => $bureau->latitude,
                'longitude' => $bureau->longitude,
                'adresse' => $bureau->adresse_complete,
                'status' => $bureau->status,
                'status_display' => $bureau->status_display,
                'status_color' => $bureau->status_color,
                'electeurs_inscrits' => $bureau->electeurs_inscrits,
                'capacite_max' => $bureau->capacite_max,
                'taux_occupation' => $bureau->taux_occupation,
                'votes_cast' => $bureau->total_votes_cast,
                'taux_participation' => $bureau->getTauxParticipation(),
                'incidents_ouverts' => $bureau->incidents()->ouverts()->count(),
                'url' => route('elections.bureaux.show', $bureau->id)
            ];
        });

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.bureaux.carte', compact('bureaux', 'scrutins'));
    }

    /**
     * Dashboard des bureaux
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = BureauVote::with(['scrutin', 'electeurs', 'votes', 'incidents']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $bureaux = $query->get();

        // KPIs
        $stats = [
            'total_bureaux' => $bureaux->count(),
            'bureaux_ouverts' => $bureaux->where('status', 'ouvert')->count(),
            'bureaux_fermes' => $bureaux->where('status', 'ferme')->count(),
            'capacite_totale' => $bureaux->sum('capacite_max'),
            'electeurs_inscrits' => $bureaux->sum('electeurs_inscrits'),
            'votes_enregistres' => $bureaux->sum('total_votes_cast'),
            'taux_participation_global' => 0,
            'incidents_actifs' => $bureaux->sum(function($bureau) {
                return $bureau->incidents()->ouverts()->count();
            })
        ];

        if ($stats['electeurs_inscrits'] > 0) {
            $stats['taux_participation_global'] = round(($stats['votes_enregistres'] / $stats['electeurs_inscrits']) * 100, 2);
        }

        // Données pour graphiques
        $graphiques = [
            'repartition_statuts' => $bureaux->groupBy('status')->map->count(),
            'participation_par_bureau' => $bureaux->map(function($bureau) {
                return [
                    'nom' => $bureau->nom,
                    'taux' => $bureau->getTauxParticipation()
                ];
            })->sortByDesc('taux')->take(10),
            'capacite_vs_inscrits' => $bureaux->map(function($bureau) {
                return [
                    'nom' => $bureau->nom,
                    'capacite' => $bureau->capacite_max,
                    'inscrits' => $bureau->electeurs_inscrits,
                    'taux_occupation' => $bureau->taux_occupation
                ];
            }),
            'votes_par_heure' => $this->getVotesParHeure($scrutinId),
            'incidents_par_type' => $this->getIncidentsParType($scrutinId)
        ];

        // Bureaux avec alertes
        $alertes = $bureaux->filter(function($bureau) {
            return $bureau->incidents()->ouverts()->count() > 0 ||
                   $bureau->getTauxParticipation() < 30 ||
                   $bureau->taux_occupation > 90;
        })->take(5);

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.bureaux.dashboard', compact(
            'stats', 
            'graphiques', 
            'alertes', 
            'scrutins'
        ));
    }

    /**
     * Export des bureaux
     */
    public function export(Request $request)
    {
        $this->authorize('elections.bureaux.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');

        $query = BureauVote::with(['scrutin', 'electeurs']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $bureaux = $query->get();

        $filename = 'bureaux_vote_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($bureaux, $filename);
            case 'csv':
                return $this->exportCSV($bureaux, $filename);
            default:
                return $this->exportExcel($bureaux, $filename);
        }
    }

    /**
     * Statistiques temps réel
     */
    public function statistiquesTempsReel(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = BureauVote::with(['electeurs', 'votes', 'incidents']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $bureaux = $query->get();

        $data = [
            'timestamp' => now()->toISOString(),
            'bureaux_ouverts' => $bureaux->where('status', 'ouvert')->count(),
            'votes_total' => $bureaux->sum('total_votes_cast'),
            'votes_derniere_heure' => $bureaux->sum(function($bureau) {
                return $bureau->votes()->where('created_at', '>=', now()->subHour())->count();
            }),
            'taux_participation' => $bureaux->avg(function($bureau) {
                return $bureau->getTauxParticipation();
            }),
            'incidents_actifs' => $bureaux->sum(function($bureau) {
                return $bureau->incidents()->ouverts()->count();
            }),
            'bureaux_details' => $bureaux->map(function($bureau) {
                return [
                    'id' => $bureau->id,
                    'nom' => $bureau->nom,
                    'status' => $bureau->status,
                    'votes' => $bureau->total_votes_cast,
                    'participation' => $bureau->getTauxParticipation(),
                    'incidents' => $bureau->incidents()->ouverts()->count()
                ];
            })
        ];

        return response()->json($data);
    }

    // Méthodes privées pour les données graphiques
    private function getVotesParHeure($scrutinId)
    {
        $query = \App\Models\Elections\Vote::selectRaw('HOUR(heure_vote) as heure, COUNT(*) as count')
                                          ->whereDate('date_vote', today())
                                          ->groupBy('heure')
                                          ->orderBy('heure');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'heure');
    }

    private function getIncidentsParType($scrutinId)
    {
        $query = \App\Models\Elections\IncidentElectoral::selectRaw('type_incident, COUNT(*) as count')
                                                       ->groupBy('type_incident');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'type_incident');
    }

    // Méthodes d'export
    private function exportPDF($bureaux, $filename)
    {
        // Implémentation export PDF
    }

    private function exportCSV($bureaux, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($bureaux) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'Code Bureau', 'Nom', 'Adresse', 'Ville', 'Pays', 
                'Capacité Max', 'Électeurs Inscrits', 'Votes Cast', 
                'Taux Participation', 'Statut', 'Responsable'
            ]);

            // Données
            foreach ($bureaux as $bureau) {
                fputcsv($file, $bureau->getDataForExport());
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($bureaux, $filename)
    {
        // Implémentation export Excel
    }
}
