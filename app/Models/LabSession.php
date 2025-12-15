<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSession extends Model
{
    protected $fillable = [
        'teacher_id',
        'session_start',
        'session_end',
        'is_active',
        'notes'
    ];

    protected $casts = [
        'session_start' => 'datetime',
        'session_end' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function labEntries()
    {
        return $this->hasMany(LabEntry::class, 'session_id');
    }

    // Helper Methods
    public function getDurationAttribute()
    {
        if (!$this->session_end) {
            return $this->session_start->diffForHumans(null, true) . ' (ongoing)';
        }
        
        return $this->session_start->diffForHumans($this->session_end, true);
    }

    public function getDurationInMinutesAttribute()
    {
        if (!$this->session_end) {
            return $this->session_start->diffInMinutes(now());
        }
        
        return $this->session_start->diffInMinutes($this->session_end);
    }

    public function getStudentCountAttribute()
    {
        return $this->labEntries()->distinct('user_id')->count('user_id');
    }

    public function isOngoing()
    {
        return $this->is_active && is_null($this->session_end);
    }

    public function getFormattedStartAttribute()
    {
        return $this->session_start->format('M d, Y g:i A');
    }

    public function getFormattedEndAttribute()
    {
        return $this->session_end ? $this->session_end->format('M d, Y g:i A') : 'Ongoing';
    }
}