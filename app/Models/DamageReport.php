<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageReport extends Model
{
    protected $fillable = [
        'maintenance_log_id',
        'asset_id',
        'spare_part_id',
        'reported_at',
        'description',
    ];

    public function maintenanceLog()
    {
        return $this->belongsTo(MaintenanceLog::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}