<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;

class DamageReportController extends Controller
{
    public function index()
    {
        $reports = DamageReport::with([
                'asset',
                'sparePart.stocks.warehouse',
            ])
            ->latest('reported_at')
            ->get()
            ->map(function ($report) {
                return [
                    'id' => $report->id,
                    'reported_at' => $report->reported_at,
                    'description' => $report->description,
                    'asset' => [
                        'id' => $report->asset?->id,
                        'code' => $report->asset?->code,
                        'name' => $report->asset?->name,
                        'location' => $report->asset?->location,
                    ],
                    'spare_part' => [
                        'id' => $report->sparePart?->id,
                        'code' => $report->sparePart?->code,
                        'name' => $report->sparePart?->name,
                        'unit' => $report->sparePart?->unit,
                    ],
                    'warehouse_stocks' => $report->sparePart?->stocks?->map(function ($stock) {
                        return [
                            'warehouse_id' => $stock->warehouse?->id,
                            'warehouse_name' => $stock->warehouse?->name,
                            'warehouse_location' => $stock->warehouse?->location,
                            'qty' => $stock->qty,
                        ];
                    })->values() ?? [],
                ];
            });

        return response()->json($reports);
    }

    public function show($id)
    {
        $report = DamageReport::with([
            'asset',
            'sparePart.stocks.warehouse',
            'maintenanceLog.task',
        ])->findOrFail($id);

        return response()->json([
            'id' => $report->id,
            'reported_at' => $report->reported_at,
            'description' => $report->description,
            'maintenance_log_id' => $report->maintenance_log_id,
            'asset' => [
                'id' => $report->asset?->id,
                'code' => $report->asset?->code,
                'name' => $report->asset?->name,
                'location' => $report->asset?->location,
            ],
            'spare_part' => [
                'id' => $report->sparePart?->id,
                'code' => $report->sparePart?->code,
                'name' => $report->sparePart?->name,
                'unit' => $report->sparePart?->unit,
            ],
            'warehouse_stocks' => $report->sparePart?->stocks?->map(function ($stock) {
                return [
                    'warehouse_id' => $stock->warehouse?->id,
                    'warehouse_name' => $stock->warehouse?->name,
                    'warehouse_location' => $stock->warehouse?->location,
                    'qty' => $stock->qty,
                ];
            })->values() ?? [],
        ]);
    }
}