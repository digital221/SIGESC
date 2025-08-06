<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DocumentAccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'user_id',
        'action',
        'ip_address',
        'user_agent',
        'session_id',
        'referer',
        'duration',
        'page_number',
        'search_query',
        'filter_applied',
        'export_format',
        'device_type',
        'browser',
        'os',
        'location',
        'accessed_at',
        'metadata'
    ];

    protected $casts = [
        'accessed_at' => 'datetime',
        'metadata' => 'array',
        'filter_applied' => 'array',
        'duration' => 'integer'
    ];

    // Relations
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeByDocument($query, $documentId)
    {
        return $query->where('document_id', $documentId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('accessed_at', Carbon::today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('accessed_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('accessed_at', Carbon::now()->month)
                    ->whereYear('accessed_at', Carbon::now()->year);
    }

    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('accessed_at', '>=', Carbon::now()->subHours($hours));
    }

    // Accesseurs
    public function getActionDisplayAttribute()
    {
        $actions = [
            'view' => 'Consultation',
            'download' => 'Téléchargement',
            'print' => 'Impression',
            'share' => 'Partage',
            'edit' => 'Modification',
            'delete' => 'Suppression',
            'copy' => 'Copie',
            'move' => 'Déplacement',
            'rename' => 'Renommage',
            'comment' => 'Commentaire',
            'approve' => 'Approbation',
            'reject' => 'Rejet',
            'archive' => 'Archivage',
            'restore' => 'Restauration',
            'export' => 'Export',
            'search' => 'Recherche'
        ];

        return $actions[$this->action] ?? $this->action;
    }

    public function getActionColorAttribute()
    {
        $colors = [
            'view' => 'info',
            'download' => 'primary',
            'print' => 'secondary',
            'share' => 'success',
            'edit' => 'warning',
            'delete' => 'danger',
            'copy' => 'info',
            'move' => 'warning',
            'rename' => 'warning',
            'comment' => 'success',
            'approve' => 'success',
            'reject' => 'danger',
            'archive' => 'dark',
            'restore' => 'success',
            'export' => 'primary',
            'search' => 'info'
        ];

        return $colors[$this->action] ?? 'secondary';
    }

    public function getActionIconAttribute()
    {
        $icons = [
            'view' => 'mdi-eye',
            'download' => 'mdi-download',
            'print' => 'mdi-printer',
            'share' => 'mdi-share-variant',
            'edit' => 'mdi-pencil',
            'delete' => 'mdi-delete',
            'copy' => 'mdi-content-copy',
            'move' => 'mdi-folder-move',
            'rename' => 'mdi-rename-box',
            'comment' => 'mdi-comment',
            'approve' => 'mdi-check-circle',
            'reject' => 'mdi-close-circle',
            'archive' => 'mdi-archive',
            'restore' => 'mdi-restore',
            'export' => 'mdi-export',
            'search' => 'mdi-magnify'
        ];

        return $icons[$this->action] ?? 'mdi-file';
    }

    public function getDurationHumanAttribute()
    {
        if (!$this->duration) return null;
        
        $seconds = $this->duration;
        
        if ($seconds < 60) {
            return $seconds . 's';
        } elseif ($seconds < 3600) {
            return round($seconds / 60) . 'min';
        } else {
            return round($seconds / 3600, 1) . 'h';
        }
    }

    public function getDeviceInfoAttribute()
    {
        $info = [];
        
        if ($this->device_type) {
            $info[] = ucfirst($this->device_type);
        }
        
        if ($this->browser) {
            $info[] = $this->browser;
        }
        
        if ($this->os) {
            $info[] = $this->os;
        }
        
        return implode(' - ', $info);
    }

    // Méthodes statiques pour les statistiques
    public static function getTopDocuments($limit = 10, $period = 'month')
    {
        $query = static::select('document_id')
                      ->selectRaw('COUNT(*) as access_count')
                      ->with('document:id,title,document_number')
                      ->groupBy('document_id')
                      ->orderByDesc('access_count')
                      ->limit($limit);

        switch ($period) {
            case 'today':
                $query->whereDate('accessed_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('accessed_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->whereMonth('accessed_at', Carbon::now()->month)
                      ->whereYear('accessed_at', Carbon::now()->year);
                break;
            case 'year':
                $query->whereYear('accessed_at', Carbon::now()->year);
                break;
        }

        return $query->get();
    }

    public static function getTopUsers($limit = 10, $period = 'month')
    {
        $query = static::select('user_id')
                      ->selectRaw('COUNT(*) as access_count')
                      ->selectRaw('COUNT(DISTINCT document_id) as unique_documents')
                      ->with('user:id,name,email')
                      ->groupBy('user_id')
                      ->orderByDesc('access_count')
                      ->limit($limit);

        switch ($period) {
            case 'today':
                $query->whereDate('accessed_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('accessed_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->whereMonth('accessed_at', Carbon::now()->month)
                      ->whereYear('accessed_at', Carbon::now()->year);
                break;
            case 'year':
                $query->whereYear('accessed_at', Carbon::now()->year);
                break;
        }

        return $query->get();
    }

    public static function getActivityByHour($date = null)
    {
        $date = $date ?: Carbon::today();
        
        return static::selectRaw('HOUR(accessed_at) as hour, COUNT(*) as count')
                    ->whereDate('accessed_at', $date)
                    ->groupBy('hour')
                    ->orderBy('hour')
                    ->get()
                    ->pluck('count', 'hour')
                    ->toArray();
    }

    public static function getActivityByDay($month = null, $year = null)
    {
        $month = $month ?: Carbon::now()->month;
        $year = $year ?: Carbon::now()->year;
        
        return static::selectRaw('DAY(accessed_at) as day, COUNT(*) as count')
                    ->whereMonth('accessed_at', $month)
                    ->whereYear('accessed_at', $year)
                    ->groupBy('day')
                    ->orderBy('day')
                    ->get()
                    ->pluck('count', 'day')
                    ->toArray();
    }

    public static function getActionStats($period = 'month')
    {
        $query = static::select('action')
                      ->selectRaw('COUNT(*) as count')
                      ->groupBy('action')
                      ->orderByDesc('count');

        switch ($period) {
            case 'today':
                $query->whereDate('accessed_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('accessed_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->whereMonth('accessed_at', Carbon::now()->month)
                      ->whereYear('accessed_at', Carbon::now()->year);
                break;
            case 'year':
                $query->whereYear('accessed_at', Carbon::now()->year);
                break;
        }

        return $query->get();
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($log) {
            if (empty($log->accessed_at)) {
                $log->accessed_at = now();
            }
            
            if (empty($log->session_id)) {
                $log->session_id = session()->getId();
            }
            
            if (empty($log->ip_address)) {
                $log->ip_address = request()->ip();
            }
            
            if (empty($log->user_agent)) {
                $log->user_agent = request()->userAgent();
            }
            
            if (empty($log->referer)) {
                $log->referer = request()->header('referer');
            }
        });
    }
}
