<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'folder_type',
        'color',
        'icon',
        'parent_id',
        'path',
        'sort_order',
        'is_system',
        'is_public',
        'permissions',
        'metadata',
        'consular_post_id',
        'created_by'
    ];

    protected $casts = [
        'permissions' => 'array',
        'metadata' => 'array',
        'is_system' => 'boolean',
        'is_public' => 'boolean'
    ];

    // Relations
    public function parent(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(DocumentFolder::class, 'parent_id')->orderBy('sort_order');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'folder_id');
    }

    public function consularPost(): BelongsTo
    {
        return $this->belongsTo(ConsularPost::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('folder_type', $type);
    }

    public function scopeRootFolders($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    public function scopeByConsularPost($query, $consularPostId)
    {
        return $query->where('consular_post_id', $consularPostId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // Accesseurs
    public function getFolderTypeDisplayAttribute()
    {
        return match($this->folder_type) {
            'general' => 'Général',
            'citizen' => 'Citoyen',
            'service' => 'Service',
            'archive' => 'Archive',
            default => ucfirst($this->folder_type)
        };
    }

    public function getFullPathAttribute()
    {
        if ($this->parent) {
            return $this->parent->full_path . ' / ' . $this->name;
        }
        
        return $this->name;
    }

    public function getDocumentCountAttribute()
    {
        return $this->documents()->count();
    }

    public function getTotalDocumentCountAttribute()
    {
        $count = $this->documents()->count();
        
        foreach ($this->children as $child) {
            $count += $child->total_document_count;
        }
        
        return $count;
    }

    public function getDepthAttribute()
    {
        $depth = 0;
        $parent = $this->parent;
        
        while ($parent) {
            $depth++;
            $parent = $parent->parent;
        }
        
        return $depth;
    }

    // Méthodes métier
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($folder) {
            $folder->updatePath();
        });
        
        static::updating(function ($folder) {
            $folder->updatePath();
        });
        
        static::deleting(function ($folder) {
            // Déplacer les documents vers le dossier parent ou racine
            $targetFolderId = $folder->parent_id ?: null;
            $folder->documents()->update(['folder_id' => $targetFolderId]);
            
            // Déplacer les sous-dossiers vers le dossier parent
            $folder->children()->update(['parent_id' => $folder->parent_id]);
        });
    }

    public function updatePath()
    {
        if ($this->parent) {
            $this->path = $this->parent->path . '/' . $this->name;
        } else {
            $this->path = $this->name;
        }
    }

    public function createSubfolder($name, $description = null, $attributes = [])
    {
        return static::create(array_merge([
            'name' => $name,
            'description' => $description,
            'parent_id' => $this->id,
            'folder_type' => $this->folder_type,
            'consular_post_id' => $this->consular_post_id,
            'created_by' => auth()->id()
        ], $attributes));
    }

    public function moveToFolder($targetFolderId = null)
    {
        $this->update(['parent_id' => $targetFolderId]);
        $this->updatePath();
        
        // Mettre à jour les chemins des sous-dossiers
        $this->updateChildrenPaths();
        
        return $this;
    }

    public function updateChildrenPaths()
    {
        foreach ($this->children as $child) {
            $child->updatePath();
            $child->save();
            $child->updateChildrenPaths();
        }
    }

    public function getAncestors()
    {
        $ancestors = collect();
        $parent = $this->parent;
        
        while ($parent) {
            $ancestors->prepend($parent);
            $parent = $parent->parent;
        }
        
        return $ancestors;
    }

    public function getDescendants()
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getDescendants());
        }
        
        return $descendants;
    }

    public function canBeDeletedBy($user = null)
    {
        $user = $user ?: auth()->user();
        
        // Les dossiers système ne peuvent pas être supprimés
        if ($this->is_system) {
            return false;
        }
        
        // Vérifier les permissions
        if ($user->hasRole('admin')) {
            return true;
        }
        
        if ($user->hasRole('supervisor') && $this->consular_post_id === $user->consular_post_id) {
            return true;
        }
        
        return $this->created_by === $user->id;
    }

    public function canBeEditedBy($user = null)
    {
        $user = $user ?: auth()->user();
        
        // Les dossiers système ont des restrictions
        if ($this->is_system && !$user->hasRole('admin')) {
            return false;
        }
        
        if ($user->hasRole(['admin', 'supervisor'])) {
            return true;
        }
        
        return $this->created_by === $user->id;
    }

    public function getTreeStructure($includeDocuments = false)
    {
        $structure = [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'folder_type' => $this->folder_type,
            'color' => $this->color,
            'icon' => $this->icon,
            'document_count' => $this->document_count,
            'total_document_count' => $this->total_document_count,
            'is_system' => $this->is_system,
            'is_public' => $this->is_public,
            'children' => []
        ];
        
        if ($includeDocuments) {
            $structure['documents'] = $this->documents()->select('id', 'title', 'document_type', 'file_size', 'created_at')->get();
        }
        
        foreach ($this->children as $child) {
            $structure['children'][] = $child->getTreeStructure($includeDocuments);
        }
        
        return $structure;
    }
}
