<?php

namespace App\Http\Controllers;

use App\Models\CardTemplate;
use App\Http\Requests\StoreCardTemplateRequest;
use App\Http\Requests\UpdateCardTemplateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CardTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CardTemplate::query();
        
        // Filtrage par type
        if ($request->filled('type')) {
            $query->where('template_type', $request->type);
        }
        
        // Filtrage par statut actif
        if ($request->filled('active')) {
            $query->where('is_active', $request->boolean('active'));
        }
        
        // Recherche par nom
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $templates = $query->with(['creator', 'updater'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(15);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $templates
            ]);
        }
        
        return view('card-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('card-templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCardTemplateRequest $request)
    {
        try {
            $validated = $request->validated();
            
            // Traitement des fichiers uploadés
            $frontTemplatePath = null;
            $backTemplatePath = null;
            
            if ($request->hasFile('front_template')) {
                $frontTemplatePath = $this->handleFileUpload($request->file('front_template'), 'front');
            }
            
            if ($request->hasFile('back_template')) {
                $backTemplatePath = $this->handleFileUpload($request->file('back_template'), 'back');
            }
            
            // Création du template
            $template = CardTemplate::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'template_type' => $validated['template_type'],
                'front_template' => $frontTemplatePath,
                'back_template' => $backTemplatePath,
                'styles' => $validated['styles'] ?? null,
                'dimensions' => $validated['dimensions'] ?? json_encode($this->getDefaultDimensions()),
                'colors' => $validated['colors'] ?? json_encode($this->getDefaultColors()),
                'fonts' => $validated['fonts'] ?? json_encode($this->getDefaultFonts()),
                'security_features' => $validated['security_features'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
                'version' => $validated['version'] ?? '1.0',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id()
            ]);
            
            Log::info('Template de carte créé', [
                'template_id' => $template->id,
                'name' => $template->name,
                'user_id' => auth()->id()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Template créé avec succès',
                    'data' => $template->load(['creator', 'updater'])
                ], 201);
            }
            
            return redirect()->route('card-templates.show', $template)
                           ->with('success', 'Template créé avec succès');
                           
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création du template', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'data' => $request->all()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la création du template',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return back()->withInput()
                        ->withErrors(['error' => 'Erreur lors de la création du template : ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CardTemplate $cardTemplate)
    {
        $cardTemplate->load(['creator', 'updater', 'consularCards']);
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $cardTemplate
            ]);
        }
        
        return view('card-templates.show', compact('cardTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CardTemplate $cardTemplate)
    {
        return view('card-templates.edit', compact('cardTemplate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCardTemplateRequest $request, CardTemplate $cardTemplate)
    {
        try {
            $validated = $request->validated();
            
            // Traitement des nouveaux fichiers uploadés
            if ($request->hasFile('front_template')) {
                // Supprimer l'ancien fichier s'il existe
                if ($cardTemplate->front_template) {
                    Storage::disk('public')->delete($cardTemplate->front_template);
                }
                $validated['front_template'] = $this->handleFileUpload($request->file('front_template'), 'front');
            }
            
            if ($request->hasFile('back_template')) {
                // Supprimer l'ancien fichier s'il existe
                if ($cardTemplate->back_template) {
                    Storage::disk('public')->delete($cardTemplate->back_template);
                }
                $validated['back_template'] = $this->handleFileUpload($request->file('back_template'), 'back');
            }
            
            // Mise à jour des métadonnées
            $validated['updated_by'] = auth()->id();
            
            // Incrémenter la version si des fichiers ont été modifiés
            if ($request->hasFile('front_template') || $request->hasFile('back_template')) {
                $version = $cardTemplate->version ?? '1.0';
                $versionParts = explode('.', $version);
                $versionParts[1] = (int)($versionParts[1] ?? 0) + 1;
                $validated['version'] = implode('.', $versionParts);
            }
            
            $cardTemplate->update($validated);
            
            Log::info('Template de carte mis à jour', [
                'template_id' => $cardTemplate->id,
                'name' => $cardTemplate->name,
                'user_id' => auth()->id(),
                'changes' => array_keys($validated)
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Template mis à jour avec succès',
                    'data' => $cardTemplate->fresh()->load(['creator', 'updater'])
                ]);
            }
            
            return redirect()->route('card-templates.show', $cardTemplate)
                           ->with('success', 'Template mis à jour avec succès');
                           
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour du template', [
                'template_id' => $cardTemplate->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la mise à jour du template',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return back()->withInput()
                        ->withErrors(['error' => 'Erreur lors de la mise à jour : ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CardTemplate $cardTemplate)
    {
        try {
            // Vérifier si le template est utilisé
            if ($cardTemplate->consularCards()->count() > 0) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Impossible de supprimer ce template car il est utilisé par des cartes consulaires'
                    ], 422);
                }
                
                return back()->withErrors(['error' => 'Impossible de supprimer ce template car il est utilisé par des cartes consulaires']);
            }
            
            // Supprimer les fichiers associés
            if ($cardTemplate->front_template) {
                Storage::disk('public')->delete($cardTemplate->front_template);
            }
            
            if ($cardTemplate->back_template) {
                Storage::disk('public')->delete($cardTemplate->back_template);
            }
            
            $templateName = $cardTemplate->name;
            $cardTemplate->delete();
            
            Log::info('Template de carte supprimé', [
                'template_name' => $templateName,
                'user_id' => auth()->id()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Template supprimé avec succès'
                ]);
            }
            
            return redirect()->route('card-templates.index')
                           ->with('success', 'Template supprimé avec succès');
                           
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression du template', [
                'template_id' => $cardTemplate->id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la suppression du template',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return back()->withErrors(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }
    
    /**
     * Gérer l'upload d'un fichier template
     */
    private function handleFileUpload($file, $side = 'front')
    {
        // Vérification de la taille (2MB max)
        if ($file->getSize() > 2048 * 1024) {
            throw new \Exception('La taille du fichier ne doit pas dépasser 2MB');
        }
        
        // Génération d'un nom unique
        $fileName = Str::uuid() . '_' . $side . '.' . $file->getClientOriginalExtension();
        
        // Stockage dans le dossier public/templates
        $path = $file->storeAs('templates', $fileName, 'public');
        
        return $path;
    }
    
    /**
     * Obtenir les dimensions par défaut
     */
    private function getDefaultDimensions()
    {
        return [
            'width' => 85.6,
            'height' => 53.98,
            'dpi' => 300,
            'bleed' => 2
        ];
    }
    
    /**
     * Obtenir les couleurs par défaut
     */
    private function getDefaultColors()
    {
        return [
            'primary' => '#1e3a8a',
            'secondary' => '#dc2626',
            'accent' => '#f59e0b',
            'text' => '#1f2937',
            'background' => '#ffffff',
            'border' => '#e5e7eb'
        ];
    }
    
    /**
     * Obtenir les polices par défaut
     */
    private function getDefaultFonts()
    {
        return [
            'primary' => [
                'family' => 'Inter',
                'weight' => '600',
                'size' => '14px'
            ],
            'secondary' => [
                'family' => 'Inter',
                'weight' => '400',
                'size' => '12px'
            ],
            'title' => [
                'family' => 'Inter',
                'weight' => '700',
                'size' => '16px'
            ],
            'small' => [
                'family' => 'Inter',
                'weight' => '400',
                'size' => '10px'
            ]
        ];
    }
}
