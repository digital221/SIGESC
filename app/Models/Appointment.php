<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_number',
        'time_slot_id',
        'citizen_id',
        'service_type',
        'booking_method',
        'citizen_name',
        'citizen_email',
        'citizen_phone',
        'citizen_card_number',
        'purpose',
        'required_documents',
        'special_requests',
        'estimated_fee',
        'status',
        'priority',
        'scheduled_at',
        'confirmed_at',
        'checked_in_at',
        'started_at',
        'completed_at',
        'cancelled_at',
        'reminder_sent',
        'reminder_sent_at',
        'confirmation_sent',
        'confirmation_sent_at',
        'cancellation_reason',
        'notes',
        'metadata',
        'assigned_to',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'required_documents' => 'array',
        'metadata' => 'array',
        'estimated_fee' => 'decimal:2',
        'reminder_sent' => 'boolean',
        'confirmation_sent' => 'boolean',
        'scheduled_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'confirmation_sent_at' => 'datetime'
    ];

    protected $dates = [
        'scheduled_at',
        'confirmed_at',
        'checked_in_at',
        'started_at',
        'completed_at',
        'cancelled_at',
        'reminder_sent_at',
        'confirmation_sent_at'
    ];

    // Relations
    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function receptionLogs(): HasMany
    {
        return $this->hasMany(ReceptionLog::class);
    }

    // Scopes
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByServiceType(Builder $query, string $serviceType): Builder
    {
        return $query->where('service_type', $serviceType);
    }

    public function scopeByPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCheckedIn(Builder $query): Builder
    {
        return $query->where('status', 'checked_in');
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeNoShow(Builder $query): Builder
    {
        return $query->where('status', 'no_show');
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereHas('timeSlot', function ($q) {
            $q->whereDate('date', today());
        });
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereHas('timeSlot', function ($q) {
            $q->where('date', '>=', today());
        });
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereHas('timeSlot', function ($q) {
            $q->where('date', '<', today());
        })->whereIn('status', ['scheduled', 'confirmed']);
    }

    public function scopeNeedsReminder(Builder $query): Builder
    {
        return $query->where('reminder_sent', false)
                    ->whereIn('status', ['scheduled', 'confirmed'])
                    ->whereHas('timeSlot', function ($q) {
                        $q->whereBetween('date', [today(), today()->addDays(2)]);
                    });
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('appointment_number', 'like', "%{$search}%")
              ->orWhere('citizen_name', 'like', "%{$search}%")
              ->orWhere('citizen_email', 'like', "%{$search}%")
              ->orWhere('citizen_phone', 'like', "%{$search}%")
              ->orWhere('citizen_card_number', 'like', "%{$search}%")
              ->orWhere('purpose', 'like', "%{$search}%");
        });
    }

    // Accesseurs
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'Planifié',
            'confirmed' => 'Confirmé',
            'checked_in' => 'Arrivé',
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
            'no_show' => 'Absent',
            'cancelled' => 'Annulé',
            'rescheduled' => 'Reprogrammé',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'info',
            'confirmed' => 'primary',
            'checked_in' => 'warning',
            'in_progress' => 'success',
            'completed' => 'success',
            'no_show' => 'danger',
            'cancelled' => 'secondary',
            'rescheduled' => 'warning',
            default => 'secondary'
        };
    }

    public function getServiceTypeLabelAttribute(): string
    {
        return match($this->service_type) {
            'visa' => 'Visa',
            'consular_card' => 'Carte Consulaire',
            'civil_status' => 'État Civil',
            'legalization' => 'Légalisation',
            'consular_certificate' => 'Certificat Consulaire',
            'passport' => 'Passeport',
            'social_affairs' => 'Affaires Sociales',
            'general_inquiry' => 'Renseignement Général',
            default => 'Autre'
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return match($this->priority) {
            'normal' => 'Normal',
            'urgent' => 'Urgent',
            'vip' => 'VIP',
            default => 'Normal'
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'normal' => 'secondary',
            'urgent' => 'warning',
            'vip' => 'danger',
            default => 'secondary'
        };
    }

    public function getBookingMethodLabelAttribute(): string
    {
        return match($this->booking_method) {
            'online' => 'En ligne',
            'phone' => 'Téléphone',
            'walk_in' => 'Sur place',
            'agent' => 'Agent',
            default => 'Autre'
        };
    }

    public function getAppointmentDateAttribute(): ?Carbon
    {
        return $this->timeSlot?->date;
    }

    public function getAppointmentTimeAttribute(): ?string
    {
        return $this->timeSlot?->start_time;
    }

    public function getFullCitizenNameAttribute(): string
    {
        return $this->citizen?->full_name ?? $this->citizen_name ?? 'N/A';
    }

    public function getWaitingTimeAttribute(): ?int
    {
        if (!$this->checked_in_at || !$this->started_at) {
            return null;
        }
        
        return $this->checked_in_at->diffInMinutes($this->started_at);
    }

    public function getServiceDurationAttribute(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }
        
        return $this->started_at->diffInMinutes($this->completed_at);
    }

    // Méthodes métier
    public static function generateAppointmentNumber($serviceType = null): string
    {
        $year = date('Y');
        $postCode = 'AMB'; // TODO: Récupérer depuis le poste consulaire
        $prefix = $serviceType ? strtoupper(substr($serviceType, 0, 3)) : 'RDV';
        
        $lastAppointment = static::where('appointment_number', 'like', "{$prefix}-{$year}-{$postCode}-%")
                                ->orderBy('appointment_number', 'desc')
                                ->first();
        
        if ($lastAppointment) {
            $lastNumber = (int) substr($lastAppointment->appointment_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return "{$prefix}-{$year}-{$postCode}-{$newNumber}";
    }

    public function confirm(): bool
    {
        if ($this->status !== 'scheduled') {
            return false;
        }

        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'confirmation_sent' => true,
            'confirmation_sent_at' => now()
        ]);

        // TODO: Envoyer notification de confirmation
        
        return true;
    }

    public function checkIn(): bool
    {
        if (!in_array($this->status, ['scheduled', 'confirmed'])) {
            return false;
        }

        $this->update([
            'status' => 'checked_in',
            'checked_in_at' => now()
        ]);

        // Créer un log d'accueil
        ReceptionLog::create([
            'log_type' => 'check_in',
            'appointment_id' => $this->id,
            'citizen_id' => $this->citizen_id,
            'citizen_card_number' => $this->citizen_card_number,
            'citizen_name' => $this->full_citizen_name,
            'service_requested' => $this->service_type,
            'reception_method' => 'appointment',
            'arrival_time' => now(),
            'reception_agent_id' => auth()->id()
        ]);
        
        return true;
    }

    public function startService(): bool
    {
        if ($this->status !== 'checked_in') {
            return false;
        }

        $this->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);
        
        return true;
    }

    public function complete(): bool
    {
        if ($this->status !== 'in_progress') {
            return false;
        }

        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
        
        return true;
    }

    public function cancel(string $reason = null): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'])) {
            return false;
        }

        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason
        ]);

        // Libérer le créneau
        $this->timeSlot->decrement('booked');
        
        return true;
    }

    public function markAsNoShow(): bool
    {
        if (!in_array($this->status, ['scheduled', 'confirmed'])) {
            return false;
        }

        $this->update([
            'status' => 'no_show'
        ]);
        
        return true;
    }

    public function reschedule(TimeSlot $newTimeSlot): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'])) {
            return false;
        }

        // Libérer l'ancien créneau
        $this->timeSlot->decrement('booked');
        
        // Réserver le nouveau créneau
        $newTimeSlot->increment('booked');
        
        $this->update([
            'time_slot_id' => $newTimeSlot->id,
            'status' => 'rescheduled',
            'scheduled_at' => now()
        ]);
        
        return true;
    }

    public function sendReminder(): bool
    {
        if ($this->reminder_sent || !in_array($this->status, ['scheduled', 'confirmed'])) {
            return false;
        }

        // TODO: Implémenter l'envoi de rappel (WhatsApp, Email, SMS)
        
        $this->update([
            'reminder_sent' => true,
            'reminder_sent_at' => now()
        ]);
        
        return true;
    }

    public function canBeModified(): bool
    {
        return !in_array($this->status, ['completed', 'cancelled', 'no_show']);
    }

    public function canBeCancelled(): bool
    {
        return !in_array($this->status, ['completed', 'cancelled']);
    }

    public function isUpcoming(): bool
    {
        return $this->timeSlot && $this->timeSlot->date >= today();
    }

    public function isOverdue(): bool
    {
        return $this->timeSlot && 
               $this->timeSlot->date < today() && 
               in_array($this->status, ['scheduled', 'confirmed']);
    }

    public function needsReminder(): bool
    {
        return !$this->reminder_sent && 
               in_array($this->status, ['scheduled', 'confirmed']) &&
               $this->timeSlot &&
               $this->timeSlot->date->between(today(), today()->addDays(2));
    }

    // Boot method pour générer automatiquement le numéro
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($appointment) {
            if (empty($appointment->appointment_number)) {
                $appointment->appointment_number = static::generateAppointmentNumber($appointment->service_type);
            }
            
            if (empty($appointment->scheduled_at)) {
                $appointment->scheduled_at = now();
            }
        });
    }
}
