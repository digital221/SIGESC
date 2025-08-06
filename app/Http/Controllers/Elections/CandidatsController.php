<?php

namespace App\Http\Controllers\Elections;

use App\Http\Controllers\Controller;
use App\Models\Elections\Candidat;
use App\Models\Elections\ElectionScrutin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CandidatsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:elections.candidats.view']);
    }

    /**
     * Liste des candidats
     */
    public function index(Request $request)
    {
        $query = Candidat::with(['scrutin', 'creator'])
                         ->when($request->scrutin_id, function($q, $scrutinId) {
                             return $q->where('scrutin_id', $scrutinId);
                         })
                         ->when($request->status, function($q, $status) {
                             return $q->where('status', $status);
                         })
                         ->when($request->search, function($q, $search) {
                             return $q->where(function($query) use ($search) {
                                 $query->where('nom', 'like', "%{$search}%")
                                       ->orWhere('prenom', 'like', "%{$search}%")
                                       ->orWhere('parti_politique', 'like', "%{$search}%");
                             });
                         });

        $candidats = $query->orderBy('numero_bulletin')->paginate(15);
        
        $scrutins = ElectionScrutin::active()->get();
        
        $stats = [
            'total_candidats' => Candidat::count(),
            'candidats_actifs' => Candidat::active()->count(),
            'candidats_retires' => Candidat::where('status', Candidat::STATUS_RETIRE)->count(),
            'candidats_disqualifies' => Candidat::where('status', Candidat::STATUS_DISQUALIFIE)->count()
        ];

        return view('content.elections.candidats.index', compact('candidats', 'scrutins', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create(Request $request)
    {
        $this->authorize('elections.candidats.create');
        
        $scrutins = ElectionScrutin::active()->get();
        $scrutinId = $request->get('scrutin_id');
        
        if ($scrutinId) {
            $scrutin = ElectionScrutin::findOrFail($scrutinId);
            $prochainNumero = Candidat::genererNumeroBulletin($scrutinId);
        } else {
            $scrutin = null;
            $prochainNumero = 1;
        }

        return view('content.elections.candidats.create', compact('scrutins', 'scrutin', 'prochainNumero'));
    }

    /**
     * Enregistrement d'un nouveau candidat
     */
    public function store(Request $request)
    {
        $this->authorize('elections.candidats.create');

        $request->validate([
            'scrutin_id' => 'required|exists:election_scrutins,id',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'profession' => 'required|string|max:255',
            'parti_politique' => 'nullable|string|max:255',
            'coalition' => 'nullable|string|max:255',
            'numero_bulletin' => 'required|integer|min:1',
            'couleur_graphique' => 'nullable|string|max:7',
            'photo_candidat' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo_parti' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'image_bulletin' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'programme_electoral' => 'nullable|file|mimes:pdf|max:10240',
            'biographie' => 'nullable|string',
            'slogan_campagne' => 'nullable|string|max:500',
            'site_web' => 'nullable|url',
            'reseaux_sociaux' => 'nullable|array',
            'reseaux_sociaux.facebook' => 'nullable|url',
            'reseaux_sociaux.twitter' => 'nullable|url',
            'reseaux_sociaux.instagram' => 'nullable|url',
            'reseaux_sociaux.linkedin' => 'nullable|url'
        ]);

        try {
            DB::beginTransaction();

            // Vérifier l'unicité du numéro de bulletin
            $existant = Candidat::where('scrutin_id', $request->scrutin_id)
                               ->where('numero_bulletin', $request->numero_bulletin)
                               ->exists();
            
            if ($existant) {
                return back()->withErrors(['numero_bulletin' => 'Ce numéro de bulletin est déjà utilisé.']);
            }

            $data = $request->except(['photo_candidat', 'logo_parti', 'image_bulletin', 'programme_electoral']);
            $data['created_by'] = auth()->id();
            $data['status'] = Candidat::STATUS_ACTIF;
            $data['is_active'] = true;

            // Upload des fichiers
            if ($request->hasFile('photo_candidat')) {
                $data['photo_candidat'] = $request->file('photo_candidat')->store('elections/candidats/photos', 'public');
            }

            if ($request->hasFile('logo_parti')) {
                $data['logo_parti'] = $request->file('logo_parti')->store('elections/candidats/logos', 'public');
            }

            if ($request->hasFile('image_bulletin')) {
                $data['image_bulletin'] = $request->file('image_bulletin')->store('elections/candidats/bulletins', 'public');
            }

            if ($request->hasFile('programme_electoral')) {
                $data['programme_electoral'] = $request->file('programme_electoral')->store('elections/candidats/programmes', 'public');
            }

            $candidat = Candidat::create($data);

            // Notification UltraMsg aux agents électoraux
            $scrutin = ElectionScrutin::find($request->scrutin_id);
            $message = "👤 NOUVEAU CANDIDAT\n\n" .
                      "Un nouveau candidat a été enregistré:\n\n" .
                      "📋 N° Bulletin: {$candidat->numero_bulletin}\n" .
                      "👤 Nom: {$candidat->nom_complet}\n" .
                      "🏛️ Parti: {$candidat->parti_politique}\n" .
                      "🗳️ Scrutin: {$scrutin->title}\n\n" .
                      "Candidature validée et active.";

            foreach ($scrutin->agents as $agent) {
                if ($agent->telephone) {
                    app('ultramsg')->sendMessage($agent->telephone, $message);
                }
            }

            // Log d'activité
            activity()
                ->performedOn($candidat)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'candidat_created',
                    'scrutin' => $scrutin->title,
                    'numero_bulletin' => $candidat->numero_bulletin
                ])
                ->log('Nouveau candidat enregistré');

            DB::commit();

            return redirect()->route('elections.candidats.show', $candidat)
                           ->with('success', 'Candidat enregistré avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Affichage d'un candidat
     */
    public function show(Candidat $candidat)
    {
        $candidat->load(['scrutin', 'creator', 'votes', 'resultats']);
        
        // Statistiques du candidat
        $stats = [
            'total_votes' => $candidat->votes()->count(),
            'pourcentage_votes' => $candidat->pourcentage_votes,
            'position_actuelle' => $candidat->position_finale,
            'votes_par_bureau' => $candidat->votes()
                                          ->join('bureaux_vote', 'votes.bureau_id', '=', 'bureaux_vote.id')
                                          ->selectRaw('bureaux_vote.nom, COUNT(*) as votes')
                                          ->groupBy('bureaux_vote.id', 'bureaux_vote.nom')
                                          ->get()
        ];

        return view('content.elections.candidats.show', compact('candidat', 'stats'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Candidat $candidat)
    {
        $this->authorize('elections.candidats.edit');
        
        $scrutins = ElectionScrutin::active()->get();
        
        return view('content.elections.candidats.edit', compact('candidat', 'scrutins'));
    }

    /**
     * Mise à jour d'un candidat
     */
    public function update(Request $request, Candidat $candidat)
    {
        $this->authorize('elections.candidats.edit');

        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:100',
            'profession' => 'required|string|max:255',
            'parti_politique' => 'nullable|string|max:255',
            'coalition' => 'nullable|string|max:255',
            'couleur_graphique' => 'nullable|string|max:7',
            'photo_candidat' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo_parti' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'image_bulletin' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'programme_electoral' => 'nullable|file|mimes:pdf|max:10240',
            'biographie' => 'nullable|string',
            'slogan_campagne' => 'nullable|string|max:500',
            'site_web' => 'nullable|url',
            'reseaux_sociaux' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['photo_candidat', 'logo_parti', 'image_bulletin', 'programme_electoral']);

            // Upload des nouveaux fichiers
            if ($request->hasFile('photo_candidat')) {
                // Supprimer l'ancienne photo
                if ($candidat->photo_candidat) {
                    Storage::disk('public')->delete($candidat->photo_candidat);
                }
                $data['photo_candidat'] = $request->file('photo_candidat')->store('elections/candidats/photos', 'public');
            }

            if ($request->hasFile('logo_parti')) {
                if ($candidat->logo_parti) {
                    Storage::disk('public')->delete($candidat->logo_parti);
                }
                $data['logo_parti'] = $request->file('logo_parti')->store('elections/candidats/logos', 'public');
            }

            if ($request->hasFile('image_bulletin')) {
                if ($candidat->image_bulletin) {
                    Storage::disk('public')->delete($candidat->image_bulletin);
                }
                $data['image_bulletin'] = $request->file('image_bulletin')->store('elections/candidats/bulletins', 'public');
            }

            if ($request->hasFile('programme_electoral')) {
                if ($candidat->programme_electoral) {
                    Storage::disk('public')->delete($candidat->programme_electoral);
                }
                $data['programme_electoral'] = $request->file('programme_electoral')->store('elections/candidats/programmes', 'public');
            }

            $candidat->update($data);

            // Log d'activité
            activity()
                ->performedOn($candidat)
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'candidat_updated'])
                ->log('Candidat mis à jour');

            DB::commit();

            return redirect()->route('elections.candidats.show', $candidat)
                           ->with('success', 'Candidat mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                        ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Retrait d'un candidat
     */
    public function retirer(Request $request, Candidat $candidat)
    {
        $this->authorize('elections.candidats.manage');

        $request->validate([
            'motif' => 'required|string|max:1000'
        ]);

        try {
            $candidat->retirer($request->motif, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Candidat retiré avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Disqualification d'un candidat
     */
    public function disqualifier(Request $request, Candidat $candidat)
    {
        $this->authorize('elections.candidats.manage');

        $request->validate([
            'motif' => 'required|string|max:1000'
        ]);

        try {
            $candidat->disqualifier($request->motif, auth()->user());

            return response()->json([
                'success' => true,
                'message' => 'Candidat disqualifié avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Réactivation d'un candidat
     */
    public function reactiver(Candidat $candidat)
    {
        $this->authorize('elections.candidats.manage');

        try {
            $candidat->update([
                'status' => Candidat::STATUS_ACTIF,
                'metadata' => array_merge($candidat->metadata ?? [], [
                    'reactivated_by' => auth()->id(),
                    'reactivated_at' => now()
                ])
            ]);

            // Log d'activité
            activity()
                ->performedOn($candidat)
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'candidat_reactivated'])
                ->log('Candidat réactivé');

            return response()->json([
                'success' => true,
                'message' => 'Candidat réactivé avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard des candidats
     */
    public function dashboard(Request $request)
    {
        $scrutinId = $request->get('scrutin_id');
        
        $query = Candidat::with(['scrutin', 'votes']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $candidats = $query->get();

        // Calcul des résultats
        foreach ($candidats as $candidat) {
            $candidat->calculerResultats();
        }

        // Classement
        $classement = $candidats->sortByDesc('total_votes')->values();

        // Statistiques
        $stats = [
            'total_candidats' => $candidats->count(),
            'total_votes' => $candidats->sum('total_votes'),
            'candidat_tete' => $classement->first(),
            'participation_moyenne' => $candidats->avg('pourcentage_votes')
        ];

        // Données pour graphiques
        $graphiques = [
            'resultats' => $classement->take(10)->map(function($candidat) {
                return [
                    'nom' => $candidat->nom_complet,
                    'votes' => $candidat->total_votes,
                    'pourcentage' => $candidat->pourcentage_votes
                ];
            }),
            'evolution_votes' => $this->getEvolutionVotes($scrutinId),
            'repartition_partis' => $this->getRepartitionPartis($scrutinId)
        ];

        $scrutins = ElectionScrutin::active()->get();

        return view('content.elections.candidats.dashboard', compact(
            'candidats', 
            'classement', 
            'stats', 
            'graphiques', 
            'scrutins'
        ));
    }

    /**
     * Export des candidats
     */
    public function export(Request $request)
    {
        $this->authorize('elections.candidats.export');

        $format = $request->get('format', 'excel');
        $scrutinId = $request->get('scrutin_id');

        $query = Candidat::with(['scrutin']);
        
        if ($scrutinId) {
            $query->where('scrutin_id', $scrutinId);
        }

        $candidats = $query->get();

        switch ($format) {
            case 'pdf':
                return $this->exportPDF($candidats);
            case 'csv':
                return $this->exportCSV($candidats);
            default:
                return $this->exportExcel($candidats);
        }
    }

    // Méthodes privées
    private function getEvolutionVotes($scrutinId)
    {
        // Implémentation de l'évolution des votes par heure/jour
        return [];
    }

    private function getRepartitionPartis($scrutinId)
    {
        return Candidat::where('scrutin_id', $scrutinId)
                      ->selectRaw('parti_politique, COUNT(*) as count, SUM(total_votes) as total_votes')
                      ->groupBy('parti_politique')
                      ->get();
    }

    private function exportPDF($candidats)
    {
        // Implémentation export PDF
    }

    private function exportCSV($candidats)
    {
        // Implémentation export CSV
    }

    private function exportExcel($candidats)
    {
        // Implémentation export Excel
    }
}
