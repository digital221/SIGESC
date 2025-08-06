<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Observer;
use App\Models\Elections\ElectionScrutin;
use App\Models\Elections\BureauVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ObserversController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.observers.view']);
    }

    /**
     * Liste des observateurs
     */
    public function index(Request $request)
    {
        $query = Observer::with(['scrutin', 'bureau', 'organisation'])
                        ->when($request->scrutin_id, function($q, $scrutinId) {
                            return $q->where('scrutin_id', $scrutinId);
                        })
                        ->when($request->bureau_id, function($q, $bureauId) {
                            return $q->where('bureau_id', $bureauId);
                        })
                        ->when($request->type_observateur, function($q, $type) {
                            return $q->where('type_observateur', $type);
                        })
                        ->when($request->status, function($q, $status) {
                            return $q->where('status', $status);
                        })
                        ->when($request->organisation, function($q, $org) {
                            return $q->where('organisation', 'like', "%{$org}%");
                        })
                        ->when($request->search, function($q, $search) {
                            return $q->where(function($query) use ($search) {
                                $query->where('nom', 'like', "%{$search}%")
                                      ->orWhere('prenom', 'like', "%{$search}%")
                                      ->orWhere('numero_accreditation', 'like', "%{$search}%")
                                      ->orWhere('organisation', 'like', "%{$search}%");
                            });
                        });

        $observers = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        // Statistiques
        $stats = [
            'total_observers' => Observer::count(),
            'observers_accredites' => Observer::where('status', 'accredite')->count(),
            'observers_actifs' => Observer::where('status', 'actif')->count(),
            'organisations_count' => Observer::distinct('organisation')->count(),
            'par_type' => Observer::selectRaw('type_observateur, COUNT(*) as count')
                                 ->groupBy('type_observateur')
                                 ->pluck('count', 'type_observateur'),
            'par_organisation' => Observer::selectRaw('organisation, COUNT(*) as count')
                                        ->groupBy('organisation')
                                        ->orderBy('count', 'desc')
                                        ->limit(10)
                                        ->pluck('count', 'organisation')
        ];

        return view('content.elections.observers.index', compact(
            'observers', 
            'scrutins', 
            'bureaux', 
            'stats'
        ));
    }

    /**
     * Formulaire de création d'observateur
     */
    public function create(Request $request)
    {
        $this->authorize('elections.observers.create');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();
        
        $scrutinId = $request->get('scrutin_id');
        $scrutin = $scrutinId ? ElectionScrutin::find($scrutinId) : null;

        return view('content.elections.observers.create', compact(
            'scrutins', 
            'bureaux', 
            'scrutin'
        ));
    }

    /**
     * Enregistrement d'un nouvel observateur
     */
    public function store(Request $request)
    {
        $this->authorize('elections.observers.create');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'bureau_id' => 'nullable|exists:bureaux_vote,id',
            'type_observateur' => 'required|in:' . implode(',', Observer::getTypesObservateurs()),
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F',
            'nationalite' => 'required|string|max:100',
            'numero_piece_identite' => 'required|string|max:50',
            'type_piece_identite' => 'required|in:carte_identite,passeport,permis_conduire',
            'organisation' => 'required|string|max:255',
            'fonction_organisation' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:100',
            'experience_observation' => 'nullable|string|max:1000',
            'langues_parlees' => 'nullable|array',
            'formation_suivie' => 'nullable|boolean',
            'photo.*' => 'nullable|image|max:2048',
            'piece_identite.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf',
            'lettre_accreditation.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf'
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['numero_accreditation'] = Observer::genererNumeroAccreditation();
            $data['status'] = Observer::STATUS_EN_ATTENTE;
            $data['date_inscription'] = now();
            $data['created_by'] = auth()->id();

            // Gestion des fichiers
            $fichiers = ['photo', 'piece_identite', 'lettre_accreditation'];
            foreach ($fichiers as $type) {
                if ($request->hasFile($type)) {
                    $file = $request->file($type);
                    $path = $file->store("observers/{$type}/" . date('Y/m'), 'public');
                    $data[$type] = $path;
                }
            }

            $observer = Observer::create($data);

            // Notification UltraMsg à l'observateur
            if ($observer->telephone) {
                app('ultramsg')->sendMessage(
                    $observer->telephone,
                    "👁️ DEMANDE D'ACCRÉDITATION\n\n" .
                    "Bonjour {$observer->prenom},\n\n" .
                    "Votre demande d'accréditation comme observateur a été enregistrée.\n\n" .
                    "📋 N° Accréditation: {$observer->numero_accreditation}\n" .
                    "🏛️ Organisation: {$observer->organisation}\n" .
                    "🗳️ Scrutin: {$observer->scrutin->title}\n\n" .
                    "Votre dossier est en cours d'examen. Vous serez informé(e) de la décision."
                );
            }

            // Notification aux superviseurs
            $superviseurs = \App\Models\User::role(['admin', 'supervisor'])->get();
            foreach ($superviseurs as $superviseur) {
                if ($superviseur->phone) {
                    app('ultramsg')->sendMessage(
                        $superviseur->phone,
                        "👁️ NOUVELLE DEMANDE OBSERVATEUR\n\n" .
                        "Nom: {$observer->nom_complet}\n" .
                        "Organisation: {$observer->organisation}\n" .
                        "Type: {$observer->type_observateur_display}\n" .
                        "N° Accréditation: {$observer->numero_accreditation}\n\n" .
                        "Merci d'examiner cette demande."
                    );
                }
            }

            // Log d'activité
            activity()
                ->performedOn($observer)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'observer_created',
                    'organisation' => $observer->organisation,
                    'type' => $observer->type_observateur
                ])
                ->log('Nouvel observateur enregistré');

            DB::commit();

            return redirect()->route('elections.observers.show', $observer)
                           ->with('success', 'Observateur enregistré avec succès. N° d\'accréditation: ' . $observer->numero_accreditation);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Affichage d'un observateur
     */
    public function show(Observer $observer)
    {
        $observer->load(['scrutin', 'bureau', 'rapports']);
        
        // Historique des actions
        $historique = activity()
            ->performedOn($observer)
            ->with('causer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('content.elections.observers.show', compact('observer', 'historique'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Observer $observer)
    {
        $this->authorize('elections.observers.edit');
        
        $scrutins = ElectionScrutin::active()->get();
        $bureaux = BureauVote::active()->get();

        return view('content.elections.observers.edit', compact(
            'observer', 
            'scrutins', 
            'bureaux'
        ));
    }

    /**
     * Mise à jour d'un observateur
     */
    public function update(Request $request, Observer $observer)
    {
        $this->authorize('elections.observers.edit');

        $request->validate([
            'type_observateur' => 'required|in:' . implode(',', Observer::getTypesObservateurs()),
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F',
            'nationalite' => 'required|string|max:100',
            'numero_piece_identite' => 'required|string|max:50',
            'type_piece_identite' => 'required|in:carte_identite,passeport,permis_conduire',
            'organisation' => 'required|string|max:255',
            'fonction_organisation' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'adresse' => 'required|string|max:500',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:100',
            'bureau_id' => 'nullable|exists:bureaux_vote,id',
            'experience_observation' => 'nullable|string|max:1000',
            'langues_parlees' => 'nullable|array',
            'formation_suivie' => 'nullable|boolean'
        ]);

        try {
            $observer->update($request->all());

            return redirect()->route('elections.observers.show', $observer)
                           ->with('success', 'Observateur mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Accréditation d'un observateur
     */
    public function accrediter(Request $request, Observer $observer)
    {
        $this->authorize('elections.observers.accredit');

        $request->validate([
            'commentaire' => 'nullable|string|max:500'
        ]);

        try {
            $observer->update([
                'status' => Observer::STATUS_ACCREDITE,
                'date_accreditation' => now(),
                'accredite_par' => auth()->id(),
                'commentaire_accreditation' => $request->commentaire
            ]);

            // Notification à l'observateur
            if ($observer->telephone) {
                app('ultramsg')->sendMessage(
                    $observer->telephone,
                    "✅ ACCRÉDITATION APPROUVÉE\n\n" .
                    "Félicitations {$observer->prenom}!\n\n" .
                    "Votre accréditation comme observateur a été approuvée.\n\n" .
                    "📋 N° Accréditation: {$observer->numero_accreditation}\n" .
                    "🗳️ Scrutin: {$observer->scrutin->title}\n" .
                    "📅 Date: {$observer->scrutin->election_date->format('d/m/Y')}\n\n" .
                    "Vous pouvez maintenant exercer votre mission d'observation."
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Observateur accrédité avec succès.',
                'status' => $observer->status_display,
                'date_accreditation' => $observer->date_accreditation->format('d/m/Y H:i')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rejet d'une demande d'accréditation
     */
    public function rejeter(Request $request, Observer $observer)
    {
        $this->authorize('elections.observers.reject');

        $request->validate([
            'motif_rejet' => 'required|string|max:1000'
        ]);

        try {
            $observer->update([
                'status' => Observer::STATUS_REJETE,
                'date_rejet' => now(),
                'rejete_par' => auth()->id(),
                'motif_rejet' => $request->motif_rejet
            ]);

            // Notification à l'observateur
            if ($observer->telephone) {
                app('ultramsg')->sendMessage(
                    $observer->telephone,
                    "❌ DEMANDE REJETÉE\n\n" .
                    "Bonjour {$observer->prenom},\n\n" .
                    "Votre demande d'accréditation a été rejetée.\n\n" .
                    "📋 N° Demande: {$observer->numero_accreditation}\n" .
                    "📝 Motif: {$request->motif_rejet}\n\n" .
                    "Vous pouvez soumettre une nouvelle demande si nécessaire."
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Demande rejetée avec succès.',
                'status' => $observer->status_display
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activation d'un observateur
     */
    public function activer(Observer $observer)
    {
        $this->authorize('elections.observers.activate');

        try {
            if ($observer->status !== Observer::STATUS_ACCREDITE) {
                throw new \Exception('L\'observateur doit être accrédité avant d\'être activé.');
            }

            $observer->update([
                'status' => Observer::STATUS_ACTIF,
                'date_activation' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Observateur activé avec succès.',
                'status' => $observer->status_display
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Désactivation d'un observateur
     */
    public function desactiver(Request $request, Observer $observer)
    {
        $this->authorize('elections.observers.deactivate');

        $request->validate([
            'motif_desactivation' => 'required|string|max:500'
        ]);

        try {
            $observer->update([
                'status' => Observer::STATUS_SUSPENDU,
                'date_suspension' => now(),
                'motif_suspension' => $request->motif_desactivation
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Observateur désactivé avec succès.',
                'status' => $observer->status_display
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assignation d'un observateur à un bureau
     */
    public function assignerBureau(Request $request, Observer $observer)
    {
        $this->authorize('elections.observers.assign');

        $request->validate([
            'bureau_id' => 'required|exists:bureaux_vote,id'
        ]);

        try {
            $bureau = BureauVote::findOrFail($request->bureau_id);
            
            $observer->update(['bureau_id' => $request->bureau_id]);

            // Notification à l'observateur
            if ($observer->telephone) {
                app('ultramsg')->sendMessage(
                    $observer->telephone,
                    "📍 ASSIGNATION BUREAU\n\n" .
                    "Bonjour {$observer->prenom},\n\n" .
                    "Vous avez été assigné(e) au bureau:\n\n" .
                    "🏢 {$bureau->nom}\n" .
                    "📍 {$bureau->adresse_complete}\n" .
                    "🗳️ Scrutin: {$observer->scrutin->title}\n" .
                    "📅 Date: {$observer->scrutin->election_date->format('d/m/Y')}\n\n" .
                    "Présentez-vous 1 heure avant l'ouverture."
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Observateur assigné au bureau avec succès.',
                'bureau' => $bureau->nom
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard des observateurs
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = Observer::with(['scrutin', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        // KPIs
        $stats = [
            'total_observers' => $query->clone()->count(),
            'observers_accredites' => $query->clone()->where('status', 'accredite')->count(),
            'observers_actifs' => $query->clone()->where('status', 'actif')->count(),
            'demandes_en_attente' => $query->clone()->where('status', 'en_attente')->count(),
            'organisations_count' => $query->clone()->distinct('organisation')->count(),
            'couverture_bureaux' => $this->calculerCouvertureBureaux($scrutinId)
        ];

        // Graphiques
        $graphiques = [
            'repartition_status' => $query->clone()->selectRaw('status, COUNT(*) as count')
                                          ->groupBy('status')
                                          ->pluck('count', 'status'),
            'repartition_types' => $query->clone()->selectRaw('type_observateur, COUNT(*) as count')
                                         ->groupBy('type_observateur')
                                         ->pluck('count', 'type_observateur'),
            'top_organisations' => $query->clone()->selectRaw('organisation, COUNT(*) as count')
                                         ->groupBy('organisation')
                                         ->orderBy('count', 'desc')
                                         ->limit(10)
                                         ->pluck('count', 'organisation'),
            'evolution_inscriptions' => $this->getEvolutionInscriptions($scrutinId)
        ];

        // Demandes urgentes
        $demandesUrgentes = $query->clone()->where('status', 'en_attente')
                                          ->orderBy('created_at', 'asc')
                                          ->limit(5)
                                          ->get();

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.observers.dashboard', compact(
            'stats',
            'graphiques',
            'demandesUrgentes',
            'scrutins'
        ));
    }

    /**
     * Export des observateurs
     */
    public function export(Request $request)
    {
        $this->authorize('elections.observers.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');
        $status = $request->get('status');

        $query = Observer::with(['scrutin', 'bureau']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }

        $observers = $query->get();

        $filename = 'observateurs_' . now()->format('Y-m-d_H-i-s');

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($observers, $filename);
            case 'csv':
                return $this->exportCSV($observers, $filename);
            default:
                return $this->exportExcel($observers, $filename);
        }
    }

    /**
     * Génération de badges
     */
    public function genererBadges(Request $request)
    {
        $this->authorize('elections.observers.badges');

        $observerIds = $request->get('observer_ids', []);
        
        if (empty($observerIds)) {
            return back()->with('error', 'Sélectionnez au moins un observateur.');
        }

        $observers = Observer::whereIn('id', $observerIds)
                            ->where('status', 'accredite')
                            ->get();

        if ($observers->isEmpty()) {
            return back()->with('error', 'Aucun observateur accrédité sélectionné.');
        }

        // Génération des badges PDF
        return $this->genererBadgesPDF($observers);
    }

    // Méthodes privées

    private function calculerCouvertureBureaux($scrutinId = null)
    {
        $totalBureaux = BureauVote::when($scrutinId, function($q, $id) {
            return $q->whereHas('scrutin', function($query) use ($id) {
                $query->where('id', $id);
            });
        })->count();

        $bureauxCouvert = Observer::when($scrutinId, function($q, $id) {
            return $q->where('scrutin_id', $id);
        })->whereNotNull('bureau_id')
          ->where('status', 'actif')
          ->distinct('bureau_id')
          ->count();

        return $totalBureaux > 0 ? round(($bureauxCouvert / $totalBureaux) * 100, 2) : 0;
    }

    private function getEvolutionInscriptions($scrutinId = null)
    {
        $query = Observer::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                        ->where('created_at', '>=', now()->subDays(30))
                        ->groupBy('date')
                        ->orderBy('date');

        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        return $query->get()->pluck('count', 'date');
    }

    // Méthodes d'export
    private function exportPDF($observers, $filename)
    {
        // Implémentation export PDF
    }

    private function exportCSV($observers, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function() use ($observers) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'N° Accréditation', 'Nom', 'Prénom', 'Organisation', 'Type', 
                'Statut', 'Bureau', 'Téléphone', 'Email', 'Date Inscription'
            ]);

            foreach ($observers as $observer) {
                fputcsv($file, [
                    $observer->numero_accreditation,
                    $observer->nom,
                    $observer->prenom,
                    $observer->organisation,
                    $observer->type_observateur_display,
                    $observer->status_display,
                    $observer->bureau?->nom,
                    $observer->telephone,
                    $observer->email,
                    $observer->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($observers, $filename)
    {
        // Implémentation export Excel
    }

    private function genererBadgesPDF($observers)
    {
        // Implémentation génération badges PDF
    }
}
