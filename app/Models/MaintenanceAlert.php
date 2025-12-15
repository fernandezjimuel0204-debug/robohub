<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAlert extends Model
{
    protected $fillable = [
        'robotics_part_id',
        'alert_type',
        'message',
        'usage_count_at_alert',
        'status',
        'created_by',
        'acknowledged_by',
        'acknowledged_at'
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'usage_count_at_alert' => 'integer',
    ];

    // Relationships
    public function roboticsPart()
    {
        return $this->belongsTo(RoboticsPart::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function acknowledger()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    // Helper Methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isAcknowledged()
    {
        return $this->status === 'acknowledged';
    }

    public function isResolved()
    {
        return $this->status === 'resolved';
    }

    public function getAlertColorAttribute()
    {
        return match($this->alert_type) {
            'maintenance_required' => 'yellow',
            'lost' => 'red',
            'damaged' => 'orange',
            default => 'gray',
        };
    }

    public function getAlertIconAttribute()
    {
        return match($this->alert_type) {
            'maintenance_required' => 'tools',
            'lost' => 'exclamation-circle',
            'damaged' => 'wrench',
            default => 'bell',
        };
    }
}