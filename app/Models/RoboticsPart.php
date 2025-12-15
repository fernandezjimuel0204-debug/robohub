<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoboticsPart extends Model
{
    protected $fillable = [
        'part_code',
        'name',
        'description',
        'category',
        'quantity_total',
        'quantity_available',
        'quantity_in_use',
        'usage_count',
        'status',
        'location',
        'image_url',
        'price',
        'purchase_date'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'price' => 'decimal:2',
        'quantity_total' => 'integer',
        'quantity_available' => 'integer',
        'quantity_in_use' => 'integer',
        'usage_count' => 'integer',
    ];

    // Relationships
    public function usageLogs()
    {
        return $this->hasMany(PartUsageLog::class);
    }

    public function maintenanceAlerts()
    {
        return $this->hasMany(MaintenanceAlert::class);
    }

    // Helper Methods
    public function needsMaintenance()
    {
        return $this->usage_count >= 10;
    }

    public function isAvailable()
    {
        return $this->status === 'available' && $this->quantity_available > 0;
    }

    public function getCurrentUsers()
    {
        return $this->usageLogs()
            ->where('status', 'borrowed')
            ->with('user')
            ->get();
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'available' => 'green',
            'maintenance' => 'yellow',
            'lost' => 'red',
            'damaged' => 'orange',
            default => 'gray',
        };
    }

    public function getTotalBorrowedAttribute()
    {
        return $this->usageLogs()
            ->where('status', 'borrowed')
            ->sum('quantity_borrowed');
    }
}