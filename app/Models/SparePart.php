<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = [
        'code',
        'name',
        'unit',
        'minimum_stock',
    ];

    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function maintenanceTasks()
    {
        return $this->hasMany(MaintenanceTask::class);
    }

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class);
    }
}