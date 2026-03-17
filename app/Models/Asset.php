<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'code',
        'name',
        'location',
        'description',
    ];

    public function maintenanceTasks()
    {
        return $this->hasMany(MaintenanceTask::class);
    }

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class);
    }
}