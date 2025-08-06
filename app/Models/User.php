<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id',
        'consular_post_id',
        'preferred_language',
        'department_access',
        'is_department_admin',
        'last_activity_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'department_access' => 'array',
        'is_department_admin' => 'boolean',
        'last_activity_at' => 'datetime',
    ];
    
    /**
     * Get the login history for the user.
     */
    public function loginHistory()
    {
        return $this->hasMany(LoginHistory::class);
    }
    
    /**
     * Get recent login history for the user.
     */
    public function recentLoginHistory()
    {
        return $this->loginHistory()
            ->orderBy('created_at', 'desc')
            ->take(5);
    }

    /**
     * Get the department this user belongs to
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the consular post this user is assigned to
     */
    public function consularPost()
    {
        return $this->belongsTo(ConsularPost::class);
    }

    /**
     * Check if user has access to a specific department
     */
    public function hasAccessToDepartment($departmentId)
    {
        if ($this->hasRole('super_admin') || $this->hasRole('admin')) {
            return true;
        }

        if ($this->department_id == $departmentId) {
            return true;
        }

        $access = $this->department_access ?? [];
        return in_array($departmentId, $access);
    }

    /**
     * Get user's accessible departments
     */
    public function getAccessibleDepartments()
    {
        if ($this->hasRole('super_admin') || $this->hasRole('admin')) {
            return Department::active()->get();
        }

        $departmentIds = array_unique(array_merge(
            [$this->department_id],
            $this->department_access ?? []
        ));

        return Department::active()->whereIn('id', array_filter($departmentIds))->get();
    }

    /**
     * Update last activity timestamp
     */
    public function updateLastActivity()
    {
        $this->update(['last_activity_at' => now()]);
    }

    /**
     * Get preferred language or fallback to post language
     */
    public function getEffectiveLanguage()
    {
        if ($this->preferred_language) {
            return $this->preferred_language;
        }

        if ($this->consularPost) {
            return $this->consularPost->primary_language;
        }

        return 'fr';
    }
}
