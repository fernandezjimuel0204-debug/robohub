<?php
// app/Models/SystemAlert.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemAlert extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type',
        'target_role',
        'is_active',
        'created_by',
        'expires_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helper Methods
    public function isExpired()
    {
        return $this->expires_at && now()->isAfter($this->expires_at);
    }

    public function isValid()
    {
        return $this->is_active && !$this->isExpired();
    }

    public function getTypeColorAttribute()
    {
        return match($this->type) {
            'warning' => 'yellow',
            'shutdown' => 'red',
            'maintenance' => 'orange',
            'info' => 'blue',
            default => 'gray',
        };
    }

    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'warning' => 'exclamation-triangle',
            'shutdown' => 'times-circle',
            'maintenance' => 'tools',
            'info' => 'info-circle',
            default => 'bell',
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeForRole($query, $role)
    {
        return $query->where(function($q) use ($role) {
            $q->where('target_role', 'all')
              ->orWhere('target_role', $role);
        });
    }
}