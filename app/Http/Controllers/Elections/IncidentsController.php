<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\IncidentElectoral;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\BureauVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncidentsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.incidents.view']);
    }

    /**
     * Liste des incidents
     */
    public function index(Request $request)
    {
        $query = IncidentElectoral::with(['scrutin', 'bureau', 'rapportePar', 'assigneA'])
                                 ->when($request->scrutin_id, function($q, $scrutinId) {
                                     return $q->where('scrutin_id', $scrutinId);
                                 })
                                 ->when($request->bureau_id, function($q, $bureauId) {
                                     return $q->where('bureau_id', $bureauId);
                                 })
                                 ->when($request->type_incident, function($q, $type) {
                                     return $q->where('type_incident', $type);
                                 })
                                 ->when($request->niveau_gravite, function($q, $niveau) {
                                     return $q->where('niveau_gravite', $niveau);
                                 })
                                 ->when($request->status, function($q, $status) {
                                     return $q->where('status', $status);
                                 })
                                 ->when($request->search, function($q, $search) {
                                     return $q->where(function($query) use ($search) {
                                         $query->where('titre', 'like', "%{$search}%")
                                               ->orWhere('description', 'like', "%{$search}%")
                                               ->orWhere('numero_incident', 'like', "%{$search}%");
                                     });
                                 });

        $incidents = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        // Statistiques
        $stats = [
            'total_incidents' => IncidentElectoral::count(),
            'incidents_ouverts' => IncidentElectoral::ouverts()->count(),
            'incidents_critiques' => IncidentElectoral::where('niveau_gravite', 'critique')->count(),
            'incidents_resolus_aujourd_hui' => IncidentElectoral::where('status', 'resolu')
                                                               ->whereDate('date_resolution', today())
                                                               ->count(),
            'temps_resolution_moyen' => IncidentElectoral::getTempsResolutionMoyen(),
            'par_type' => IncidentElectoral::selectRaw('type_incident, COUNT(*) as count')
                                          ->groupBy('type_incident')
                                          ->pluck('count', 'type_incident'),
            'par_gravite' => IncidentElectoral::selectRaw('niveau_gravite, COUNT(*) as count')
                                             ->groupBy('niveau_gravite')
                                             ->pluck('count', 'niveau_gravite')
        ];

        return view('content.elections.incidents.index', compact(
            'incidents', 
            'scrutins', 
            'bureaux', 
            'stats'
        ));
    }

    /**
     * Formulaire de création d'incident
     */
    public function create(Request $request)
    {
        $this->authorize('elections.incidents.create');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        $scrutinId = $request->get('scrutin_id');
        $bureauId = $request->get('bureau_id');
        
        $scrutin = $scrutinId ? ElectionScrutin::find($scrutinId) : null;
        $bureau = $bureauId ? BureauVote::find($bureauId) : null;

        return view('content.elections.incidents.create', compact(
            'scrutins', 
            'bureaux', 
            'scrutin', 
            'bureau'
        ));
    }

    /**
     * Enregistrement d'un nouvel incident
     */
    public function store(Request $request)
    {
        $this->authorize('elections.incidents.create');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'bureau_id' => 'nullable|exists:bureaux_vote,id',
            'type_incident' => 'required|in:' . implode(',', IncidentElectoral::getTypesIncidents()),
            'niveau_gravite' => 'required|in:' . implode(',', IncidentElectoral::getNiveauxGravite()),
            'titre' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'lieu_incident' => 'nullable|string|max:500',
            'temoins' => 'nullable|string|max:1000',
            'actions_immediates' => 'nullable|string|max:1000',
            'pieces_jointes.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx',
            'assigne_a' => 'nullable|exists:users,id'
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['numero_incident'] = IncidentElectoral::genererNumeroIncident();
            $data['rapporte_par'] = auth()->id();
            $data['status'] = IncidentElectoral::STATUS_OUVERT;
            $data['date_incident'] = now();

            // Gestion des pièces jointes
            if ($request->hasFile('pieces_jointes')) {
                $fichiers = [];
                foreach ($request->file('pieces_jointes') as $fichier) {
                    $path = $fichier->store('incidents/' . date('Y/m'), 'public');
                    $fichiers[] = [
                        'nom_original' => $fichier->getClientOriginalName(),
                        'nom_fichier' => basename($path),
                        'chemin' => $path,
                        'taille' => $fichier->getSize(),
                        'type_mime' => $fichier->getMimeType()
                    ];
                }
                $data['pieces_jointes'] = $fichiers;
            }

            $incident = IncidentElectoral::create($data);

            // Notification UltraMsg immédiate selon la gravité
            $this->envoyerNotificationIncident($incident, 'nouveau');

            // Assignation automatique si critique
            if ($incident->niveau_gravite === 'critique' && !$incident->assigne_a) {
                $superviseur = \App\Models\User::role('supervisor')->first();
                if ($superviseur) {
                    $incident->update(['assigne_a' => $superviseur->id]);
                }
            }

            // Log d'activité
            activity()
                ->performedOn($incident)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'incident_created',
                    'type' => $incident->type_incident,
                    'gravite' => $incident->niveau_gravite
                ])
                ->log('Nouvel incident électoral signalé');

            DB::commit();

            return redirect()->route('elections.incidents.show', $incident)
                           ->with('success', 'Incident signalé avec succès. Numéro: ' . $incident->numero_incident);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors du signalement: ' . $e->getMessage());
        }
    }

    /**
     * Affichage d'un incident
     */
    public function show(IncidentElectoral $incident)
    {
        $incident->load([
            'scrutin', 
            'bureau', 
            'rapportePar', 
            'assigneA', 
            'resolePar',
            'commentaires.auteur'
        ]);
        
        // Historique des actions
        $historique = activity()
            ->performedOn($incident)
            ->with('causer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('content.elections.incidents.show', compact('incident', 'historique'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.edit');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        $users = \App\Models\User::whereHas('roles', function($q) {
            $q->whereIn('name', ['admin', 'supervisor', 'employee']);
        })->get();

        return view('content.elections.incidents.edit', compact(
            'incident', 
            'scrutins', 
            'bureaux', 
            'users'
        ));
    }

    /**
     * Mise à jour d'un incident
     */
    public function update(Request $request, IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.edit');

        $request->validate([
            'type_incident' => 'required|in:' . implode(',', IncidentElectoral::getTypesIncidents()),
            'niveau_gravite' => 'required|in:' . implode(',', IncidentElectoral::getNiveauxGravite()),
            'titre' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'lieu_incident' => 'nullable|string|max:500',
            'temoins' => 'nullable|string|max:1000',
            'actions_immediates' => 'nullable|string|max:1000',
            'assigne_a' => 'nullable|exists:users,id',
            'pieces_jointes.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx'
        ]);

        try {
            $data = $request->except(['pieces_jointes']);
            
            // Gestion des nouvelles pièces jointes
            if ($request->hasFile('pieces_jointes')) {
                $fichiers = $incident->pieces_jointes ?? [];
                foreach ($request->file('pieces_jointes') as $fichier) {
                    $path = $fichier->store('incidents/' . date('Y/m'), 'public');
                    $fichiers[] = [
                        'nom_original' => $fichier->getClientOriginalName(),
                        'nom_fichier' => basename($path),
                        'chemin' => $path,
                        'taille' => $fichier->getSize(),
                        'type_mime' => $fichier->getMimeType()
                    ];
                }
                $data['pieces_jointes'] = $fichiers;
            }

            $incident->update($data);

            // Notification si changement d'assignation
            if ($request->assigne_a && $request->assigne_a != $incident->getOriginal('assigne_a')) {
                $this->envoyerNotificationIncident($incident, 'assigne');
            }

            return redirect()->route('elections.incidents.show', $incident)
                           ->with('success', 'Incident mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Assignation d'un incident
     */
    public function assigner(Request $request, IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.assign');

        $request->validate([
            'assigne_a' => 'required|exists:users,id',
            'commentaire' => 'nullable|string|max:500'
        ]);

        try {
            $incident->update([
                'assigne_a' => $request->assigne_a,
                'status' => IncidentElectoral::STATUS_EN_COURS
            ]);

            // Ajouter un commentaire si fourni
            if ($request->commentaire) {
                $incident->commentaires()->create([
                    'contenu' => $request->commentaire,
                    'auteur_id' => auth()->id(),
                    'type' => 'assignation'
                ]);
            }

            // Notification à la personne assignée
            $this->envoyerNotificationIncident($incident, 'assigne');

            return response()->json([
                'success' => true,
                'message' => 'Incident assigné avec succès.',
                'assigne_a' => $incident->assigneA->name
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Résolution d'un incident
     */
    public function resoudre(Request $request, IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.resolve');

        $request->validate([
            'solution' => 'required|string|max:2000',
            'actions_correctives' => 'nullable|string|max:1000',
            'recommandations' => 'nullable|string|max:1000'
        ]);

        try {
            $incident->update([
                'status' => IncidentElectoral::STATUS_RESOLU,
                'solution' => $request->solution,
                'actions_correctives' => $request->actions_correctives,
                'recommandations' => $request->recommandations,
                'date_resolution' => now(),
                'resolu_par' => auth()->id()
            ]);

            // Notification de résolution
            $this->envoyerNotificationIncident($incident, 'resolu');

            return response()->json([
                'success' => true,
                'message' => 'Incident résolu avec succès.',
                'date_resolution' => $incident->date_resolution->format('d/m/Y H:i')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fermeture d'un incident
     */
    public function fermer(Request $request, IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.close');

        $request->validate([
            'commentaire_fermeture' => 'nullable|string|max:500'
        ]);

        try {
            $incident->update([
                'status' => IncidentElectoral::STATUS_FERME,
                'commentaire_fermeture' => $request->commentaire_fermeture,
                'date_fermeture' => now(),
                'ferme_par' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Incident fermé avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Réouverture d'un incident
     */
    public function rouvrir(Request $request, IncidentElectoral $incident)
    {
        $this->authorize('elections.incidents.reopen');

        $request->validate([
            'motif_reouverture' => 'required|string|max:500'
        ]);

        try {
            $incident->update([
                'status' => IncidentElectoral::STATUS_OUVERT,
                'motif_reouverture' => $request->motif_reouverture,
                'date_fermeture' => null,
                'ferme_par' => null
            ]);

            // Notification de réouverture
            $this->envoyerNotificationIncident($incident, 'rouvert');

            return response()->json([
                'success' => true,
                'message' => 'Incident rouvert avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ajout de commentaire
     */
    public function ajouterCommentaire(Request $request, IncidentElectoral $incident)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000'
        ]);

        try {
            $commentaire = $incident->commentaires()->create([
                'contenu' => $request->contenu,
                'auteur_id' => auth()->id(),
                'type' => 'commentaire'
            ]);

            $commentaire->load('auteur');

            return response()->json([
                'success' => true,
                'message' => 'Commentaire ajouté avec succès.',
                'commentaire' => [
                    'id' => $commentaire->id,
                    'contenu' => $commentaire->contenu,
                    'auteur' => $commentaire->auteur->name,
                    'date' => $commentaire->created_at->format('d/m/Y H:i')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard des incidents
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = IncidentElectoral::with(['scrutin', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        // KPIs
        $stats = [
            'total_incidents' => $query->clone()->count(),
            'incidents_ouverts' => $query->clone()->ouverts()->count(),
            'incidents_critiques' => $query->clone()->where('niveau_gravite', 'critique')->count(),
            'incidents_resolus_aujourd_hui' => $query->clone()->where('status', 'resolu')
                                                    ->whereDate('date_resolution', today())
                                                    ->count(),
            'temps_resolution_moyen' => IncidentElectoral::getTempsResolutionMoyen($scrutinId),
            'taux_resolution' => IncidentElectoral::getTauxResolution($scrutinId)
        ];

        // Graphiques
        $graphiques = [
            'evolution_incidents' => $this->getEvolutionIncidents($scrutinId),
            'repartition_types' => $query->clone()->selectRaw('type_incident, COUNT(*) as count')
                                         ->groupBy('type_incident')
                                         ->pluck('count', 'type_incident'),
            'repartition_gravite' => $query->clone()->selectRaw('niveau_gravite, COUNT(*) as count')
                                           ->groupBy('niveau_gravite')
                                           ->pluck('count', 'niveau_gravite'),
            'incidents_par_bureau' => $query->clone()->join('bureaux_vote', 'incident_electorals.bureau_id', '=', 'bureaux_vote.id')
                                            ->selectRaw('bureaux_vote.nom, COUNT(*) as count')
                                            ->groupBy('bureaux_vote.nom')
                                            ->orderBy('count', 'desc')
                                            ->limit(10)
                                            ->pluck('count', 'nom')
        ];

        // Incidents urgents
        $incidentsUrgents = $query->clone()->where('niveau_gravite', 'critique')
                                          ->ouverts()
                                          ->orderBy('created_at', 'desc')
                                          ->limit(5)
                                          ->get();

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.incidents.dashboard', compact(
            'stats',
            'graphiques',
            'incidentsUrgents',
            'scrutins'
        ));
    }

    /**
     * Export des incidents
     */
    public function export(Request $request)
    {
        $this->authorize('elections.incidents.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');
        $status = $request->get('status');

        $query = IncidentElectoral::with(['scrutin', 'bureau', 'rapportePar', 'assigneA']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }

        $incidents = $query->get();

        $filename = 'incidents_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($incidents, $filename);
            case 'csv':
                return $this->exportCSV($incidents, $filename);
            default:
                return $this->exportExcel($incidents, $filename);
        }
    }

    /**
     * Statistiques temps réel
     */
    public function statistiquesTempsReel(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = IncidentElectoral::query();
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $data = [
            'timestamp' => now()->toISOString(),
            'incidents_ouverts' => $query->clone()->ouverts()->count(),
            'incidents_critiques' => $query->clone()->where('niveau_gravite', 'critique')->count(),
            'nouveaux_incidents_heure' => $query->clone()->where('created_at', '>=', now()->subHour())->count(),
            'incidents_resolus_aujourd_hui' => $query->clone()->where('status', 'resolu')
                                                    ->whereDate('date_resolution', today())
                                                    ->count(),
            'repartition_status' => $query->clone()->selectRaw('status, COUNT(*) as count')
                                          ->groupBy('status')
                                          ->pluck('count', 'status'),
            'incidents_par_type' => $query->clone()->selectRaw('type_incident, COUNT(*) as count')
                                          ->groupBy('type_incident')
                                          ->pluck('count', 'type_incident')
        ];

        return response()->json($data);
    }

    // Méthodes privées

    private function envoyerNotificationIncident(IncidentElectoral $incident, string $action)
    {
        $messages = [
            'nouveau' => "🚨 NOUVEL INCIDENT\n\n" .
                        "N°: {$incident->numero_incident}\n" .
                        "Type: {$incident->type_incident_display}\n" .
                        "Gravité: {$incident->niveau_gravite_display}\n" .
                        "Bureau: {$incident->bureau?->nom}\n\n" .
                        "Description: {$incident->titre}\n\n" .
                        "Signalé par: {$incident->rapportePar->name}",
            
            'assigne' => "👤 INCIDENT ASSIGNÉ\n\n" .
                        "N°: {$incident->numero_incident}\n" .
                        "Assigné à: {$incident->assigneA->name}\n" .
                        "Gravité: {$incident->niveau_gravite_display}\n\n" .
                        "Merci de traiter rapidement cet incident.",
            
            'resolu' => "✅ INCIDENT RÉSOLU\n\n" .
                       "N°: {$incident->numero_incident}\n" .
                       "Résolu par: {$incident->resolePar->name}\n" .
                       "Temps de résolution: {$incident->temps_resolution_humain}\n\n" .
                       "Solution: {$incident->solution}",
            
            'rouvert' => "🔄 INCIDENT ROUVERT\n\n" .
                        "N°: {$incident->numero_incident}\n" .
                        "Motif: {$incident->motif_reouverture}\n\n" .
                        "Une nouvelle intervention est nécessaire."
        ];

        $message = $messages[$action] ?? '';
        
        if (!$message) return;

        // Destinataires selon l'action et la gravité
        $destinataires = [];
        
        switch ($action) {
            case 'nouveau':
                if ($incident->niveau_gravite === 'critique') {
                    $destinataires = \App\Models\User::role(['admin', 'supervisor'])->get();
                } else {
                    $destinataires = \App\Models\User::role('supervisor')->get();
                }
                break;
                
            case 'assigne':
                if ($incident->assigneA) {
                    $destinataires = [$incident->assigneA];
                }
                break;
                
            case 'resolu':
                $destinataires = [\App\Models\User::role('admin')->first(), $incident->rapportePar];
                break;
                
            case 'rouvert':
                if ($incident->assigneA) {
                    $destinataires = [$incident->assigneA];
                }
                break;
        }

        foreach ($destinataires as $user) {
            if ($user && $user->phone) {
                app('ultramsg')->sendMessage($user->phone, $message);
            }
        }
    }

    private function getEvolutionIncidents($scrutinId = null)
    {
        $query = IncidentElectoral::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                 ->where('created_at', '>=', now()->subDays(30))
                                 ->groupBy('date')
                                 ->orderBy('date');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'date');
    }

    // Méthodes d'export
    private function exportPDF($incidents, $filename)
    {
        // Implémentation export PDF
    }

    private function exportCSV($incidents, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($incidents) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Numéro', 'Date', 'Type', 'Gravité', 'Titre', 'Bureau', 
                'Statut', 'Signalé par', 'Assigné à', 'Date résolution'
            ]);

            foreach ($incidents as $incident) {
                fputcsv($file, [
                    $incident->numero_incident,
                    $incident->created_at->format('d/m/Y H:i'),
                    $incident->type_incident_display,
                    $incident->niveau_gravite_display,
                    $incident->titre,
                    $incident->bureau?->nom,
                    $incident->status_display,
                    $incident->rapportePar->name,
                    $incident->assigneA?->name,
                    $incident->date_resolution?->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($incidents, $filename)
    {
        // Implémentation export Excel
    }
}
