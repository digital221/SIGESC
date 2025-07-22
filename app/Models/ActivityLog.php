<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'consulate_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Get the user that performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the consulate associated with the activity.
     * Note: Consulate functionality has been removed, keeping for data integrity
     */
    public function consulate()
    {
        return null; // Consulate model removed
    }

    /**
     * Get the model that was acted upon.
     */
    public function model()
    {
        return $this->morphTo('model');
    }
}
