<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartUsageLog extends Model
{
    protected $fillable = [
        'user_id',
        'robotics_part_id',
        'quantity_borrowed',
        'borrowed_at',
        'returned_at',
        'status',
        'purpose',
        'notes',
        'condition_before',
        'condition_after',
        'approved_by'
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
        'quantity_borrowed' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roboticsPart()
    {
        return $this->belongsTo(RoboticsPart::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper Methods
    public function isOverdue()
    {
        if ($this->returned_at || $this->status !== 'borrowed') {
            return false;
        }
        
        // Consider overdue after 7 days
        return now()->diffInDays($this->borrowed_at) > 7;
    }

    public function isBorrowed()
    {
        return $this->status === 'borrowed';
    }

    public function isReturned()
    {
        return $this->status === 'returned';
    }

    public function isLost()
    {
        return $this->status === 'lost';
    }

    public function getDurationAttribute()
    {
        if (!$this->returned_at) {
            return $this->borrowed_at->diffForHumans(null, true);
        }
        
        return $this->borrowed_at->diffForHumans($this->returned_at, true);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'borrowed' => 'blue',
            'returned' => 'green',
            'overdue' => 'red',
            'lost' => 'red',
            default => 'gray',
        };
    }
}