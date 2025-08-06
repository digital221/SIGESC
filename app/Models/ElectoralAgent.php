<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Election;
use App\Models\VotingStation;

class ElectoralAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'election_id',
        'voting_station_id',
        'role',
        'status',
        'assigned_at',
        'start_time',
        'end_time',
        'actual_start_time',
        'actual_end_time',
        'notes',
        'performance_rating',
        'is_present',
        'check_in_time',
        'check_out_time'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'actual_start_time' => 'datetime',
        'actual_end_time' => 'datetime',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'is_present' => 'boolean',
        'performance_rating' => 'decimal:1'
    ];

    protected $appends = [
        'role_display',
        'status_display',
        'status_color',
        'shift_duration',
        'actual_duration',
        'is_on_duty'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function votingStation()
    {
        return $this->belongsTo(VotingStation::class);
    }

    // Scopes
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeByStation($query, $stationId)
    {
        return $query->where('voting_station_id', $stationId);
    }

    public function scopeByElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopePresent($query)
    {
        return $query->where('is_present', true);
    }

    public function scopeAbsent($query)
    {
        return $query->where('is_present', false);
    }

    public function scopeOnDuty($query)
    {
        return $query->where('status', 'assigned')
                    ->where('is_present', true)
                    ->whereNotNull('check_in_time')
                    ->whereNull('check_out_time');
    }

    public function scopeByShift($query, $date = null)
    {
        $date = $date ?: today();
        return $query->whereDate('start_time', $date);
    }

    // Accesseurs
    public function getRoleDisplayAttribute()
    {
        return match($this->role) {
            'president' => 'Président de bureau',
            'secretary' => 'Secrétaire',
            'assessor' => 'Assesseur',
            'security' => 'Agent de sécurité',
            'technical' => 'Support technique',
            'observer_coordinator' => 'Coordinateur observateurs',
            default => ucfirst($this->role)
        };
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'assigned' => 'Affecté',
            'available' => 'Disponible',
            'unavailable' => 'Indisponible',
            'completed' => 'Mission terminée',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'assigned' => 'primary',
            'available' => 'success',
            'unavailable' => 'warning',
            'completed' => 'info',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    public function getShiftDurationAttribute()
    {
        if (!$this->start_time || !$this->end_time) {
            return null;
        }
        
        return $this->start_time->diffInHours($this->end_time);
    }

    public function getActualDurationAttribute()
    {
        if (!$this->actual_start_time || !$this->actual_end_time) {
            return null;
        }
        
        return $this->actual_start_time->diffInHours($this->actual_end_time);
    }

    public function getIsOnDutyAttribute()
    {
        return $this->status === 'assigned' && 
               $this->is_present && 
               !is_null($this->check_in_time) && 
               is_null($this->check_out_time);
    }

    public function getShiftHoursAttribute()
    {
        if (!$this->start_time || !$this->end_time) {
            return 'Non défini';
        }
        
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    public function getIsLateAttribute()
    {
        if (!$this->start_time || !$this->check_in_time) {
            return false;
        }
        
        return $this->check_in_time->gt($this->start_time->addMinutes(15));
    }

    public function getIsEarlyDepartureAttribute()
    {
        if (!$this->end_time || !$this->check_out_time) {
            return false;
        }
        
        return $this->check_out_time->lt($this->end_time->subMinutes(15));
    }

    public function getAttendanceStatusAttribute()
    {
        if (!$this->is_present) {
            return 'Absent';
        }
        
        if ($this->is_late) {
            return 'En retard';
        }
        
        if ($this->is_early_departure) {
            return 'Départ anticipé';
        }
        
        return 'Présent';
    }

    public function getAttendanceStatusColorAttribute()
    {
        return match($this->attendance_status) {
            'Présent' => 'success',
            'En retard' => 'warning',
            'Départ anticipé' => 'info',
            'Absent' => 'danger',
            default => 'secondary'
        };
    }

    // Méthodes métier
    public function assignToStation($stationId, $role, $startTime, $endTime)
    {
        $this->update([
            'voting_station_id' => $stationId,
            'role' => $role,
            'status' => 'assigned',
            'start_time' => $startTime,
            'end_time' => $endTime,
            'assigned_at' => now()
        ]);
        
        // Envoyer notification d'affectation
        $this->sendAssignmentNotification();
        
        return $this;
    }

    public function updateSchedule($startTime, $endTime)
    {
        $this->update([
            'start_time' => $startTime,
            'end_time' => $endTime
        ]);
        
        // Notifier le changement d'horaire
        $this->sendScheduleChangeNotification();
        
        return $this;
    }

    public function markPresent($checkInTime = null)
    {
        $checkInTime = $checkInTime ?: now();
        
        $this->update([
            'is_present' => true,
            'check_in_time' => $checkInTime,
            'actual_start_time' => $checkInTime
        ]);
        
        return $this;
    }

    public function markAbsent($reason = null)
    {
        $this->update([
            'is_present' => false,
            'notes' => $reason ? "Absent: {$reason}" : 'Absent'
        ]);
        
        // Notifier l'absence
        $this->sendAbsenceNotification($reason);
        
        return $this;
    }

    public function checkOut($checkOutTime = null)
    {
        $checkOutTime = $checkOutTime ?: now();
        
        $this->update([
            'check_out_time' => $checkOutTime,
            'actual_end_time' => $checkOutTime
        ]);
        
        // Si c'est la fin de la journée électorale, marquer comme terminé
        if ($this->election->status === 'completed') {
            $this->update(['status' => 'completed']);
        }
        
        return $this;
    }

    public function ratePerformance($rating, $notes = null)
    {
        $this->update([
            'performance_rating' => $rating,
            'notes' => $notes ? $this->notes . "\n\nÉvaluation: {$notes}" : $this->notes
        ]);
        
        return $this;
    }

    public function reassign($newStationId, $newRole = null)
    {
        $oldStation = $this->votingStation;
        
        $this->update([
            'voting_station_id' => $newStationId,
            'role' => $newRole ?: $this->role,
            'assigned_at' => now()
        ]);
        
        // Notifier la réaffectation
        $this->sendReassignmentNotification($oldStation);
        
        return $this;
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'notes' => $reason ? "Annulé: {$reason}" : 'Annulé'
        ]);
        
        // Notifier l'annulation
        $this->sendCancellationNotification($reason);
        
        return $this;
    }

    // Méthodes de notification
    public function sendAssignmentNotification()
    {
        // TODO: Implémenter l'envoi de notification d'affectation
        // Notification::send($this->user, new AgentAssignmentNotification($this));
    }

    public function sendScheduleChangeNotification()
    {
        // TODO: Implémenter l'envoi de notification de changement d'horaire
        // Notification::send($this->user, new ScheduleChangeNotification($this));
    }

    public function sendAbsenceNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification d'absence
        // Notification::send($this->election->supervisors, new AgentAbsenceNotification($this, $reason));
    }

    public function sendReassignmentNotification($oldStation)
    {
        // TODO: Implémenter l'envoi de notification de réaffectation
        // Notification::send($this->user, new AgentReassignmentNotification($this, $oldStation));
    }

    public function sendCancellationNotification($reason)
    {
        // TODO: Implémenter l'envoi de notification d'annulation
        // Notification::send($this->user, new AgentCancellationNotification($this, $reason));
    }

    public function sendReminderNotification()
    {
        // TODO: Implémenter l'envoi de rappel avant le service
        // Notification::send($this->user, new AgentReminderNotification($this));
    }

    // Méthodes utilitaires
    public function canBeReassigned()
    {
        return $this->status === 'assigned' && 
               $this->election->status !== 'completed';
    }

    public function canCheckIn()
    {
        return $this->status === 'assigned' && 
               !$this->is_present && 
               is_null($this->check_in_time);
    }

    public function canCheckOut()
    {
        return $this->is_present && 
               !is_null($this->check_in_time) && 
               is_null($this->check_out_time);
    }

    public function hasCompletedShift()
    {
        return !is_null($this->check_in_time) && 
               !is_null($this->check_out_time);
    }

    public function getWorkingHours()
    {
        if (!$this->hasCompletedShift()) {
            return 0;
        }
        
        return $this->check_in_time->diffInHours($this->check_out_time);
    }

    public function getOvertimeHours()
    {
        if (!$this->shift_duration || !$this->actual_duration) {
            return 0;
        }
        
        return max(0, $this->actual_duration - $this->shift_duration);
    }

    public function generateCertificate()
    {
        return [
            'agent_name' => $this->user->name,
            'role' => $this->role_display,
            'election' => $this->election->name,
            'voting_station' => $this->votingStation->name,
            'date' => $this->start_time->format('d/m/Y'),
            'hours_worked' => $this->getWorkingHours(),
            'performance_rating' => $this->performance_rating,
            'issued_at' => now()->format('d/m/Y H:i:s')
        ];
    }

    // Méthodes statistiques
    public static function getAttendanceStats($electionId, $date = null)
    {
        $query = static::byElection($electionId);
        
        if ($date) {
            $query->byShift($date);
        }
        
        $total = $query->count();
        $present = $query->present()->count();
        $absent = $query->absent()->count();
        $late = $query->present()->get()->filter->is_late->count();
        
        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'attendance_rate' => $total > 0 ? round(($present / $total) * 100, 2) : 0,
            'punctuality_rate' => $present > 0 ? round((($present - $late) / $present) * 100, 2) : 0
        ];
    }

    public static function getPerformanceStats($electionId)
    {
        $agents = static::byElection($electionId)
                       ->whereNotNull('performance_rating')
                       ->get();
        
        if ($agents->isEmpty()) {
            return null;
        }
        
        return [
            'average_rating' => round($agents->avg('performance_rating'), 2),
            'highest_rating' => $agents->max('performance_rating'),
            'lowest_rating' => $agents->min('performance_rating'),
            'total_evaluated' => $agents->count()
        ];
    }
}
