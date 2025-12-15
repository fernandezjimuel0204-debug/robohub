<?php
// app/Models/LabEntry.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabEntry extends Model
{
    protected $fillable = [
        'user_id', 
        'entry_time', 
        'exit_time', 
        'session_id'
    ];

    protected $casts = [
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function session()
    {
        return $this->belongsTo(LabSession::class, 'session_id');
    }

    // Helper methods
    public function isCurrentlyInLab()
    {
        return is_null($this->exit_time);
    }

    public function getDurationAttribute()
    {
        if ($this->exit_time) {
            return $this->entry_time->diffForHumans($this->exit_time, true);
        }
        return $this->entry_time->diffForHumans(null, true);
    }

    public function getDurationInMinutes()
    {
        if ($this->exit_time) {
            return $this->entry_time->diffInMinutes($this->exit_time);
        }
        return $this->entry_time->diffInMinutes(now());
    }
}