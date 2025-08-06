<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number',
        'title',
        'description',
        'document_type',
        'category',
        'subcategory',
        'original_filename',
        'stored_filename',
        'file_path',
        'mime_type',
        'file_size',
        'file_hash',
        'version',
        'is_current_version',
        'parent_document_id',
        'folder_id',
        'citizen_id',
        'tags',
        'custom_fields',
        'content_text',
        'language',
        'document_date',
        'expiry_date',
        'confidentiality_level',
        'is_encrypted',
        'encryption_key',
        'requires_signature',
        'is_signed',
        'signature_data',
        'status',
        'status_reason',
        'approved_at',
        'archived_at',
        'consular_post_id',
        'uploaded_by',
        'approved_by',
        'updated_by'
    ];

    protected $casts = [
        'tags' => 'array',
        'custom_fields' => 'array',
        'signature_data' => 'array',
        'document_date' => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'archived_at' => 'datetime',
        'is_current_version' => 'boolean',
        'is_encrypted' => 'boolean',
        'requires_signature' => 'boolean',
        'is_signed' => 'boolean'
    ];

    protected $dates = [
        'document_date',
        'expiry_date',
        'approved_at',
        'archived_at',
        'deleted_at'
    ];

    // Relations
    public function folder(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'folder_id');
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function consularPost(): BelongsTo
    {
        return $this->belongsTo(ConsularPost::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function parentDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'parent_document_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(Document::class, 'parent_document_id');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(DocumentAccessLog::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(DocumentShare::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(DocumentComment::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(DocumentNotification::class);
    }

    public function workflows(): HasMany
    {
        return $this->hasMany(DocumentWorkflow::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'document_favorites')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('document_type', $type);
    }

    public function scopeByConfidentialityLevel($query, $level)
    {
        return $query->where('confidentiality_level', $level);
    }

    public function scopeCurrentVersions($query)
    {
        return $query->where('is_current_version', true);
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
                    ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
                    ->where('expiry_date', '<', now());
    }

    public function scopeByFolder($query, $folderId)
    {
        return $query->where('folder_id', $folderId);
    }

    public function scopeByCitizen($query, $citizenId)
    {
        return $query->where('citizen_id', $citizenId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('document_number', 'like', "%{$search}%")
              ->orWhere('original_filename', 'like', "%{$search}%")
              ->orWhere('content_text', 'like', "%{$search}%");
        });
    }

    public function scopeRecentlyUploaded($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeRequiringApproval($query)
    {
        return $query->where('status', 'pending_review');
    }

    // Accesseurs
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'pending_review' => 'En attente de validation',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'archived' => 'Archivé',
            'deleted' => 'Supprimé',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'draft' => 'secondary',
            'pending_review' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'archived' => 'info',
            'deleted' => 'dark',
            default => 'secondary'
        };
    }

    public function getDocumentTypeDisplayAttribute()
    {
        return match($this->document_type) {
            'pdf' => 'PDF',
            'image' => 'Image',
            'office' => 'Document Office',
            'archive' => 'Archive',
            'other' => 'Autre',
            default => 'Inconnu'
        };
    }

    public function getCategoryDisplayAttribute()
    {
        return match($this->category) {
            'administrative' => 'Administratif',
            'legal' => 'Juridique',
            'personal' => 'Personnel',
            'official' => 'Officiel',
            'medical' => 'Médical',
            'financial' => 'Financier',
            default => ucfirst($this->category)
        };
    }

    public function getConfidentialityLevelDisplayAttribute()
    {
        return match($this->confidentiality_level) {
            'public' => 'Public',
            'internal' => 'Interne',
            'confidential' => 'Confidentiel',
            'secret' => 'Secret',
            default => 'Interne'
        };
    }

    public function getConfidentialityColorAttribute()
    {
        return match($this->confidentiality_level) {
            'public' => 'success',
            'internal' => 'primary',
            'confidential' => 'warning',
            'secret' => 'danger',
            default => 'primary'
        };
    }

    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsExpiringSoonAttribute()
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(now()) <= 30;
    }

    public function getDownloadUrlAttribute()
    {
        return route('documents.download', $this->id);
    }

    public function getViewUrlAttribute()
    {
        return route('documents.view', $this->id);
    }

    // Méthodes métier
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($document) {
            if (empty($document->document_number)) {
                $document->document_number = $document->generateDocumentNumber();
            }
        });
    }

    public function generateDocumentNumber()
    {
        $year = date('Y');
        $consularCode = $this->consularPost ? $this->consularPost->code : 'AMB';
        
        $lastDocument = static::where('consular_post_id', $this->consular_post_id)
                             ->where('document_number', 'like', "DOC-{$year}-{$consularCode}-%")
                             ->orderBy('document_number', 'desc')
                             ->first();
        
        if ($lastDocument) {
            $lastNumber = (int) substr($lastDocument->document_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return sprintf('DOC-%s-%s-%04d', $year, $consularCode, $newNumber);
    }

    public function approve($approvedBy = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approvedBy ?: auth()->id(),
            'approved_at' => now()
        ]);
        
        // Log de l'action
        $this->logAccess('approve');
        
        return $this;
    }

    public function reject($reason = null, $rejectedBy = null)
    {
        $this->update([
            'status' => 'rejected',
            'status_reason' => $reason,
            'approved_by' => $rejectedBy ?: auth()->id(),
            'approved_at' => now()
        ]);
        
        // Log de l'action
        $this->logAccess('reject');
        
        return $this;
    }

    public function archive($archivedBy = null)
    {
        $this->update([
            'status' => 'archived',
            'archived_at' => now(),
            'updated_by' => $archivedBy ?: auth()->id()
        ]);
        
        // Log de l'action
        $this->logAccess('archive');
        
        return $this;
    }

    public function createNewVersion($newFilePath, $uploadedBy = null)
    {
        // Marquer la version actuelle comme ancienne
        $this->update(['is_current_version' => false]);
        
        // Créer une nouvelle version
        $newVersion = $this->replicate();
        $newVersion->parent_document_id = $this->id;
        $newVersion->version = $this->version + 1;
        $newVersion->is_current_version = true;
        $newVersion->file_path = $newFilePath;
        $newVersion->uploaded_by = $uploadedBy ?: auth()->id();
        $newVersion->status = 'draft';
        $newVersion->created_at = now();
        $newVersion->save();
        
        return $newVersion;
    }

    public function logAccess($action, $additionalData = [])
    {
        return DocumentAccessLog::create([
            'document_id' => $this->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'additional_data' => $additionalData,
            'accessed_at' => now()
        ]);
    }

    public function shareWith($userId, $permissions = ['read'], $message = null, $expiresAt = null)
    {
        return DocumentShare::create([
            'document_id' => $this->id,
            'shared_by' => auth()->id(),
            'shared_with' => $userId,
            'share_type' => 'user',
            'permissions' => $permissions,
            'message' => $message,
            'expires_at' => $expiresAt
        ]);
    }

    public function createPublicLink($permissions = ['read'], $expiresAt = null, $maxAccess = null)
    {
        return DocumentShare::create([
            'document_id' => $this->id,
            'shared_by' => auth()->id(),
            'share_type' => 'public',
            'share_token' => Str::random(32),
            'permissions' => $permissions,
            'expires_at' => $expiresAt,
            'max_access_count' => $maxAccess
        ]);
    }

    public function addComment($comment, $isInternal = true, $attachments = [])
    {
        return DocumentComment::create([
            'document_id' => $this->id,
            'user_id' => auth()->id(),
            'comment' => $comment,
            'is_internal' => $isInternal,
            'attachments' => $attachments
        ]);
    }

    public function addToFavorites($userId = null)
    {
        $userId = $userId ?: auth()->id();
        
        return $this->favoritedBy()->syncWithoutDetaching([$userId]);
    }

    public function removeFromFavorites($userId = null)
    {
        $userId = $userId ?: auth()->id();
        
        return $this->favoritedBy()->detach($userId);
    }

    public function isFavoritedBy($userId = null)
    {
        $userId = $userId ?: auth()->id();
        
        return $this->favoritedBy()->where('user_id', $userId)->exists();
    }

    public function getFileContent()
    {
        if ($this->is_encrypted) {
            // TODO: Implémenter le déchiffrement
            throw new \Exception('Le déchiffrement des fichiers n\'est pas encore implémenté.');
        }
        
        return Storage::get($this->file_path);
    }

    public function deleteFile()
    {
        if (Storage::exists($this->file_path)) {
            Storage::delete($this->file_path);
        }
        
        return $this;
    }
}
