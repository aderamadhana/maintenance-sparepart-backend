<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    protected $fillable = [
        'maintenance_task_id',
        'checked_at',
        'status',
        'notes',
    ];

    public function task()
    {
        return $this->belongsTo(MaintenanceTask::class, 'maintenance_task_id');
    }

    public function damageReport()
    {
        return $this->hasOne(DamageReport::class);
    }
}