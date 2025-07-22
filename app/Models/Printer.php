<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Printer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'consulate_id',
        'name',
        'model',
        'ip_address',
        'port',
        'username',
        'password',
        'driver',
        'settings',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    /**
     * Get the print jobs for this printer.
     */
    public function printJobs()
    {
        return $this->hasMany(PrintJob::class);
    }

    /**
     * Check if the printer is online.
     */
    public function isOnline()
    {
        // Simulation - dans un vrai système, on testerait la connexion
        return $this->is_active;
    }

    /**
     * Get the printer status.
     */
    public function getStatusAttribute()
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if ($this->isOnline()) {
            return 'online';
        }

        return 'offline';
    }

    /**
     * Get pending jobs count.
     */
    public function getPendingJobsCountAttribute()
    {
        return $this->printJobs()->where('status', 'pending')->count();
    }
}
