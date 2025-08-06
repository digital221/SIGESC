<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type',
        'date',
        'start_time',
        'end_time',
        'capacity',
        'booked',
        'is_available',
        'status',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'capacity' => 'integer',
        'booked' => 'integer',
        'is_available' => 'boolean'
    ];

    protected $dates = [
        'date'
    ];

    // Relations
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeByServiceType(Builder $query, string $serviceType): Builder
    {
        return $query->where('service_type', $serviceType);
    }

    public function scopeByDate(Builder $query, $date): Builder
    {
        return $query->whereDate('date', $date);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true)
                    ->where('status', 'active')
                    ->whereRaw('booked < capacity');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('date', '>=', today());
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('date', today());
    }

    public function scopeFull(Builder $query): Builder
    {
        return $query->whereRaw('booked >= capacity');
    }

    public function scopeWithAvailability(Builder $query): Builder
    {
        return $query->whereRaw('booked < capacity');
    }

    public function scopeInTimeRange(Builder $query, string $startTime, string $endTime): Builder
    {
        return $query->where('start_time', '>=', $startTime)
                    ->where('end_time', '<=', $endTime);
    }

    // Accesseurs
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

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'Actif',
            'blocked' => 'Bloqué',
            'maintenance' => 'Maintenance',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'blocked' => 'danger',
            'maintenance' => 'warning',
            default => 'secondary'
        };
    }

    public function getAvailabilityStatusAttribute(): string
    {
        if (!$this->is_available || $this->status !== 'active') {
            return 'Indisponible';
        }
        
        if ($this->booked >= $this->capacity) {
            return 'Complet';
        }
        
        return 'Disponible';
    }

    public function getAvailabilityColorAttribute(): string
    {
        if (!$this->is_available || $this->status !== 'active') {
            return 'secondary';
        }
        
        if ($this->booked >= $this->capacity) {
            return 'danger';
        }
        
        return 'success';
    }

    public function getRemainingCapacityAttribute(): int
    {
        return max(0, $this->capacity - $this->booked);
    }

    public function getOccupancyRateAttribute(): float
    {
        if ($this->capacity === 0) {
            return 0;
        }
        
        return round(($this->booked / $this->capacity) * 100, 2);
    }

    public function getFormattedTimeRangeAttribute(): string
    {
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    public function getDurationInMinutesAttribute(): int
    {
        return $this->start_time->diffInMinutes($this->end_time);
    }

    public function getIsFullAttribute(): bool
    {
        return $this->booked >= $this->capacity;
    }

    public function getIsPastAttribute(): bool
    {
        return $this->date < today() || 
               ($this->date->isToday() && $this->end_time < now());
    }

    public function getIsCurrentAttribute(): bool
    {
        return $this->date->isToday() && 
               now()->between($this->start_time, $this->end_time);
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->date > today() || 
               ($this->date->isToday() && $this->start_time > now());
    }

    // Méthodes métier
    public function canBook(): bool
    {
        return $this->is_available && 
               $this->status === 'active' && 
               $this->booked < $this->capacity &&
               !$this->is_past;
    }

    public function book(): bool
    {
        if (!$this->canBook()) {
            return false;
        }
        
        $this->increment('booked');
        return true;
    }

    public function unbook(): bool
    {
        if ($this->booked <= 0) {
            return false;
        }
        
        $this->decrement('booked');
        return true;
    }

    public function block(string $reason = null): bool
    {
        $this->update([
            'status' => 'blocked',
            'is_available' => false,
            'notes' => $reason
        ]);
        
        return true;
    }

    public function unblock(): bool
    {
        $this->update([
            'status' => 'active',
            'is_available' => true
        ]);
        
        return true;
    }

    public function setMaintenance(string $reason = null): bool
    {
        $this->update([
            'status' => 'maintenance',
            'is_available' => false,
            'notes' => $reason
        ]);
        
        return true;
    }

    public function activate(): bool
    {
        $this->update([
            'status' => 'active',
            'is_available' => true
        ]);
        
        return true;
    }

    public function hasConflictWith(TimeSlot $other): bool
    {
        if ($this->date->ne($other->date) || $this->service_type !== $other->service_type) {
            return false;
        }
        
        return $this->start_time < $other->end_time && $this->end_time > $other->start_time;
    }

    public function getActiveAppointments()
    {
        return $this->appointments()
                   ->whereNotIn('status', ['cancelled', 'no_show'])
                   ->get();
    }

    public function getConfirmedAppointmentsCount(): int
    {
        return $this->appointments()
                   ->whereIn('status', ['confirmed', 'checked_in', 'in_progress', 'completed'])
                   ->count();
    }

    public function canBeDeleted(): bool
    {
        return $this->appointments()->whereNotIn('status', ['cancelled', 'completed'])->count() === 0;
    }

    public function canBeModified(): bool
    {
        return !$this->is_past && $this->appointments()->whereIn('status', ['checked_in', 'in_progress'])->count() === 0;
    }

    // Méthodes statiques pour la génération de créneaux
    public static function generateSlotsForDate(string $serviceType, Carbon $date, array $schedule): array
    {
        $slots = [];
        $startTime = Carbon::parse($schedule['start_time']);
        $endTime = Carbon::parse($schedule['end_time']);
        $duration = $schedule['slot_duration_minutes'] ?? 30;
        $bufferTime = $schedule['buffer_time_minutes'] ?? 5;
        $capacity = $schedule['max_appointments_per_slot'] ?? 1;
        
        $currentTime = $startTime->copy();
        
        while ($currentTime->addMinutes($duration)->lte($endTime)) {
            $slotEndTime = $currentTime->copy();
            
            $slots[] = [
                'service_type' => $serviceType,
                'date' => $date,
                'start_time' => $currentTime->copy()->subMinutes($duration),
                'end_time' => $slotEndTime,
                'capacity' => $capacity,
                'booked' => 0,
                'is_available' => true,
                'status' => 'active',
                'created_by' => auth()->id() ?? 1
            ];
            
            $currentTime->addMinutes($bufferTime);
        }
        
        return $slots;
    }

    public static function generateSlotsForWeek(string $serviceType, Carbon $startDate, array $weeklySchedule): array
    {
        $slots = [];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dayOfWeek = strtolower($date->format('l'));
            
            if (isset($weeklySchedule[$dayOfWeek]) && $weeklySchedule[$dayOfWeek]['is_active']) {
                $daySlots = static::generateSlotsForDate($serviceType, $date, $weeklySchedule[$dayOfWeek]);
                $slots = array_merge($slots, $daySlots);
            }
        }
        
        return $slots;
    }

    public static function getAvailableSlotsForService(string $serviceType, Carbon $date, int $limit = 10)
    {
        return static::byServiceType($serviceType)
                    ->byDate($date)
                    ->available()
                    ->upcoming()
                    ->orderBy('start_time')
                    ->limit($limit)
                    ->get();
    }

    public static function getNextAvailableSlot(string $serviceType, Carbon $fromDate = null)
    {
        $fromDate = $fromDate ?? today();
        
        return static::byServiceType($serviceType)
                    ->available()
                    ->where('date', '>=', $fromDate)
                    ->orderBy('date')
                    ->orderBy('start_time')
                    ->first();
    }

    // Scope pour recherche avancée
    public function scopeSearch(Builder $query, array $filters): Builder
    {
        if (!empty($filters['service_type'])) {
            $query->where('service_type', $filters['service_type']);
        }
        
        if (!empty($filters['date_from'])) {
            $query->where('date', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->where('date', '<=', $filters['date_to']);
        }
        
        if (!empty($filters['time_from'])) {
            $query->where('start_time', '>=', $filters['time_from']);
        }
        
        if (!empty($filters['time_to'])) {
            $query->where('end_time', '<=', $filters['time_to']);
        }
        
        if (isset($filters['availability']) && $filters['availability'] === 'available') {
            $query->available();
        }
        
        if (isset($filters['availability']) && $filters['availability'] === 'full') {
            $query->full();
        }
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        return $query;
    }
}
