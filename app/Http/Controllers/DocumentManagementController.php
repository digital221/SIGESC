<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentAccessLog;
use App\Models\DocumentShare;
use App\Models\DocumentComment;
use App\Models\User;
use App\Models\Department;
use App\Models\ConsularPost;
use Carbon\Carbon;
use Exception;

class DocumentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view documents')->only(['index', 'show', 'search', 'dashboard']);
        $this->middleware('permission:create documents')->only(['create', 'store', 'upload']);
        $this->middleware('permission:edit documents')->only(['edit', 'update']);
        $this->middleware('permission:delete documents')->only(['destroy']);
        $this->middleware('permission:manage documents')->only(['approve', 'reject', 'archive', 'restore']);
    }

    /**
     * Dashboard GED
     */
    public function dashboard()
    {
        try {
            $stats = $this->getDocumentStats();
            $recentDocuments = Document::currentVersion()
                                     ->with(['category', 'uploadedBy'])
                                     ->orderBy('created_at', 'desc')
                                     ->limit(10)
                                     ->get();
            
            $topDocuments = DocumentAccessLog::getTopDocuments(10, 'month');
            $topUsers = DocumentAccessLog::getTopUsers(10, 'month');
            $activityByHour = DocumentAccessLog::getActivityByHour();
            $actionStats = DocumentAccessLog::getActionStats('month');
            
            $expiringDocuments = Document::expiringSoon(30)
                                       ->currentVersion()
                                       ->with(['category', 'uploadedBy'])
                                       ->orderBy('expiry_date')
                                       ->limit(10)
                                       ->get();
            
            $overdueDocuments = Document::overdue()
                                      ->currentVersion()
                                      ->with(['category', 'assignedTo'])
                                      ->orderBy('due_date')
                                      ->limit(10)
                                      ->get();

            return view('documents.dashboard', compact(
                'stats', 'recentDocuments', 'topDocuments', 'topUsers',
                'activityByHour', 'actionStats', 'expiringDocuments', 'overdueDocuments'
            ));

        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du dashboard.');
        }
    }

    /**
     * Afficher la liste des documents
     */
    public function index(Request $request)
    {
        try {
            $query = Document::with(['category', 'uploadedBy', 'department', 'consularPost'])
                           ->currentVersion();

            // Filtres
            if ($request->filled('search')) {
                $query->search($request->search);
            }

            if ($request->filled('category_id')) {
                $query->byCategory($request->category_id);
            }

            if ($request->filled('document_type')) {
                $query->byType($request->document_type);
            }

            if ($request->filled('status')) {
                $query->byStatus($request->status);
            }

            if ($request->filled('classification')) {
                $query->byClassification($request->classification);
            }

            if ($request->filled('department_id')) {
                $query->where('department_id', $request->department_id);
            }

            if ($request->filled('consular_post_id')) {
                $query->where('consular_post_id', $request->consular_post_id);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            // Tri
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $documents = $query->paginate(20);

            // Statistiques pour les filtres
            $stats = $this->getDocumentStats();
            $categories = DocumentCategory::orderBy('name')->get();
            $departments = Department::orderBy('name')->get();
            $consularPosts = ConsularPost::orderBy('name')->get();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'html' => view('documents.partials.document-list', compact('documents'))->render(),
                    'pagination' => $documents->links()->render()
                ]);
            }

            return view('documents.index', compact(
                'documents', 'stats', 'categories', 'departments', 'consularPosts'
            ));

        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors du chargement des documents: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Erreur lors du chargement des documents.');
        }
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $categories = DocumentCategory::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $consularPosts = ConsularPost::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('documents.create', compact(
            'categories', 'departments', 'consularPosts', 'users'
        ));
    }

    /**
     * Enregistrer un nouveau document
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:document_categories,id',
            'document_type' => 'required|string',
            'classification_level' => 'required|in:public,internal,confidential,secret,top_secret',
            'file' => 'required|file|max:50000', // 50MB max
            'tags' => 'nullable|string',
            'keywords' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:10',
            'department_id' => 'nullable|exists:departments,id',
            'consular_post_id' => 'nullable|exists:consular_posts,id',
            'expiry_date' => 'nullable|date|after:today',
            'due_date' => 'nullable|date|after:today',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'is_confidential' => 'boolean',
            'retention_period' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Upload du fichier
            $file = $request->file('file');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('documents', $fileName, 'private');

            // Calcul du hash du fichier
            $fileHash = hash_file('sha256', $file->getRealPath());

            // Création du document
            $document = Document::create([
                'title' => $request->title,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'document_type' => $request->document_type,
                'classification_level' => $request->classification_level,
                'file_name' => $fileName,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'file_hash' => $fileHash,
                'tags' => $request->tags ? explode(',', $request->tags) : null,
                'keywords' => $request->keywords ? explode(',', $request->keywords) : null,
                'author' => $request->author,
                'subject' => $request->subject,
                'language' => $request->language ?? 'fr',
                'department_id' => $request->department_id,
                'consular_post_id' => $request->consular_post_id,
                'expiry_date' => $request->expiry_date,
                'due_date' => $request->due_date,
                'assigned_to' => $request->assigned_to,
                'priority' => $request->priority ?? 'medium',
                'is_confidential' => $request->boolean('is_confidential'),
                'retention_period' => $request->retention_period,
                'status' => 'draft',
                'uploaded_by' => auth()->id(),
                'creation_date' => now(),
                'access_level' => $request->classification_level
            ]);

            // Log de l'action
            $document->logAccess(auth()->id(), 'create');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Document créé avec succès.',
                'document' => $document->load(['category', 'uploadedBy'])
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            
            // Supprimer le fichier si l'enregistrement a échoué
            if (isset($filePath) && Storage::disk('private')->exists($filePath)) {
                Storage::disk('private')->delete($filePath);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Afficher un document
     */
    public function show(Document $document)
    {
        try {
            // Vérifier les permissions d'accès
            if ($document->is_confidential && !auth()->user()->can('view confidential documents')) {
                abort(403, 'Accès non autorisé à ce document confidentiel.');
            }

            $document->load([
                'category', 'uploadedBy', 'department', 'consularPost',
                'assignedTo', 'validatedBy', 'parentDocument', 'childDocuments',
                'versions', 'comments.user', 'shares.sharedWithUser', 'accessLogs.user'
            ]);

            // Log de l'accès
            $document->logAccess(auth()->id(), 'view');

            // Statistiques d'accès récentes
            $recentAccess = $document->accessLogs()
                                   ->with('user')
                                   ->recent(168) // 7 jours
                                   ->orderBy('accessed_at', 'desc')
                                   ->limit(10)
                                   ->get();

            return view('documents.show', compact('document', 'recentAccess'));

        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'affichage du document.');
        }
    }

    /**
     * Télécharger un document
     */
    public function download(Document $document)
    {
        try {
            // Vérifier les permissions
            if ($document->is_confidential && !auth()->user()->can('download confidential documents')) {
                abort(403, 'Téléchargement non autorisé.');
            }

            if (!Storage::disk('private')->exists($document->file_path)) {
                abort(404, 'Fichier introuvable.');
            }

            // Log de l'accès
            $document->logAccess(auth()->id(), 'download');

            return Storage::disk('private')->download(
                $document->file_path,
                $document->original_name
            );

        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du téléchargement.');
        }
    }

    /**
     * Recherche avancée
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
            'filters' => 'nullable|array'
        ]);

        try {
            $query = Document::search($request->query)
                           ->currentVersion()
                           ->with(['category', 'uploadedBy', 'department']);

            // Appliquer les filtres avancés
            if ($request->filled('filters')) {
                $filters = $request->filters;
                
                if (isset($filters['category_id'])) {
                    $query->byCategory($filters['category_id']);
                }
                
                if (isset($filters['document_type'])) {
                    $query->byType($filters['document_type']);
                }
                
                if (isset($filters['classification'])) {
                    $query->byClassification($filters['classification']);
                }
                
                if (isset($filters['date_from'])) {
                    $query->whereDate('created_at', '>=', $filters['date_from']);
                }
                
                if (isset($filters['date_to'])) {
                    $query->whereDate('created_at', '<=', $filters['date_to']);
                }
            }

            $results = $query->paginate(20);

            // Log de la recherche
            DocumentAccessLog::create([
                'user_id' => auth()->id(),
                'action' => 'search',
                'search_query' => $request->query,
                'filter_applied' => $request->filters,
                'accessed_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'results' => $results,
                'query' => $request->query,
                'total' => $results->total()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approuver un document
     */
    public function approve(Request $request, Document $document)
    {
        try {
            $document->approve(auth()->id());
            $document->logAccess(auth()->id(), 'approve');

            return response()->json([
                'success' => true,
                'message' => 'Document approuvé avec succès.',
                'document' => $document->fresh()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'approbation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rejeter un document
     */
    public function reject(Request $request, Document $document)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        try {
            $document->reject($request->reason);
            $document->logAccess(auth()->id(), 'reject');

            return response()->json([
                'success' => true,
                'message' => 'Document rejeté.',
                'document' => $document->fresh()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Partager un document
     */
    public function share(Request $request, Document $document)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'permissions' => 'nullable|array',
            'expires_at' => 'nullable|date|after:now'
        ]);

        try {
            $document->shareWith(
                $request->user_ids,
                $request->permissions ?? ['view'],
                $request->expires_at
            );

            $document->logAccess(auth()->id(), 'share');

            return response()->json([
                'success' => true,
                'message' => 'Document partagé avec succès.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du partage: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ajouter un commentaire
     */
    public function addComment(Request $request, Document $document)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        try {
            $comment = $document->addComment($request->content, auth()->id());
            $document->logAccess(auth()->id(), 'comment');

            return response()->json([
                'success' => true,
                'message' => 'Commentaire ajouté avec succès.',
                'comment' => $comment->load('user')
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du commentaire: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les statistiques des documents
     */
    private function getDocumentStats()
    {
        return [
            'total' => Document::currentVersion()->count(),
            'draft' => Document::currentVersion()->byStatus('draft')->count(),
            'pending' => Document::currentVersion()->byStatus('pending')->count(),
            'approved' => Document::currentVersion()->byStatus('approved')->count(),
            'published' => Document::currentVersion()->byStatus('published')->count(),
            'archived' => Document::currentVersion()->byStatus('archived')->count(),
            'confidential' => Document::currentVersion()->confidential()->count(),
            'public' => Document::currentVersion()->public()->count(),
            'expiring_soon' => Document::expiringSoon(30)->currentVersion()->count(),
            'overdue' => Document::overdue()->currentVersion()->count(),
            'total_size' => Document::currentVersion()->sum('file_size'),
            'categories' => DocumentCategory::withCount('documents')->get(),
            'by_type' => Document::currentVersion()
                               ->select('document_type')
                               ->selectRaw('COUNT(*) as count')
                               ->groupBy('document_type')
                               ->get(),
            'by_classification' => Document::currentVersion()
                                          ->select('classification_level')
                                          ->selectRaw('COUNT(*) as count')
                                          ->groupBy('classification_level')
                                          ->get(),
            'monthly_uploads' => Document::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                                       ->whereYear('created_at', date('Y'))
                                       ->groupBy('month')
                                       ->get(),
            'recent_activity' => DocumentAccessLog::recent(24)->count(),
            'top_actions' => DocumentAccessLog::getActionStats('week')
        ];
    }
}
