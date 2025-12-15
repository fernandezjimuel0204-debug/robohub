<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'student_id',
        'employee_id',
        'status',
        'contact_number',
        'department',
        'is_observer',
        'last_login'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'is_observer' => 'boolean',
        'password' => 'hashed',
    ];

    // Relationships
    public function usageLogs()
    {
        return $this->hasMany(PartUsageLog::class);
    }

    public function labSessions()
    {
        return $this->hasMany(LabSession::class, 'teacher_id');
    }

    public function labEntries()
    {
        return $this->hasMany(LabEntry::class);
    }

    public function createdAlerts()
    {
        return $this->hasMany(MaintenanceAlert::class, 'created_by');
    }

    public function acknowledgedAlerts()
    {
        return $this->hasMany(MaintenanceAlert::class, 'acknowledged_by');
    }

    public function systemAlerts()
    {
        return $this->hasMany(SystemAlert::class, 'created_by');
    }

    // Helper Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }
}