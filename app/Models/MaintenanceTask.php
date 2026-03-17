<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceTask extends Model
{
    protected $fillable = [
        'asset_id',
        'spare_part_id',
        'task_name',
        'frequency',
        'last_checked_at',
        'next_due_at',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }

    public function logs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }
}