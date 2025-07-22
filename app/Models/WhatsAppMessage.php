<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppMessage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'whatsapp_messages';

    protected $fillable = [
        'to_number',
        'message',
        'type',
        'template',
        'status',
        'message_id',
        'response',
        'error',
        'citizen_id',
        'consular_card_id',
        'user_id',
    ];

    protected $casts = [
        'response' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the citizen associated with the message
     */
    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    /**
     * Get the consular card associated with the message
     */
    public function consularCard(): BelongsTo
    {
        return $this->belongsTo(ConsularCard::class);
    }

    /**
     * Get the user who sent the message
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for successful messages
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope for failed messages
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Get formatted phone number
     */
    public function getFormattedPhoneAttribute(): string
    {
        $phone = $this->to_number;
        if (strlen($phone) === 12 && str_starts_with($phone, '221')) {
            return '+221 ' . substr($phone, 3, 2) . ' ' . substr($phone, 5, 3) . ' ' . substr($phone, 8, 2) . ' ' . substr($phone, 10, 2);
        }
        return $phone;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'sent' => 'bg-label-success',
            'failed' => 'bg-label-danger',
            'pending' => 'bg-label-warning',
            default => 'bg-label-secondary'
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'sent' => 'Envoyé',
            'failed' => 'Échoué',
            'pending' => 'En attente',
            default => 'Inconnu'
        };
    }
}
