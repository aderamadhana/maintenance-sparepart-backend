<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use App\Models\SparePart;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $dueTasks = MaintenanceTask::with(['asset', 'sparePart'])
            ->where(function ($query) use ($today) {
                $query->whereNull('next_due_at')
                    ->orWhereDate('next_due_at', '<=', $today);
            })
            ->orderByRaw("
                CASE
                    WHEN frequency = 'daily' THEN 1
                    WHEN frequency = 'weekly' THEN 2
                    WHEN frequency = 'monthly' THEN 3
                    ELSE 4
                END
            ")
            ->get();

        $latestDamageReports = DamageReport::with(['asset', 'sparePart'])
            ->latest('reported_at')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'reported_at' => $item->reported_at,
                    'asset_name' => $item->asset?->name ?? '-',
                    'asset_location' => $item->asset?->location ?? '-',
                    'spare_part_name' => $item->sparePart?->name ?? '-',
                    'description' => $item->description,
                ];
            });

        $lowStockSpareParts = SparePart::leftJoin('warehouse_stocks', 'spare_parts.id', '=', 'warehouse_stocks.spare_part_id')
            ->select(
                'spare_parts.id',
                'spare_parts.code',
                'spare_parts.name',
                'spare_parts.minimum_stock',
                DB::raw('COALESCE(SUM(warehouse_stocks.qty), 0) as total_qty')
            )
            ->groupBy(
                'spare_parts.id',
                'spare_parts.code',
                'spare_parts.name',
                'spare_parts.minimum_stock'
            )
            ->havingRaw('COALESCE(SUM(warehouse_stocks.qty), 0) <= spare_parts.minimum_stock')
            ->orderBy('total_qty')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'code' => $item->code,
                    'name' => $item->name,
                    'total_qty' => (int) $item->total_qty,
                    'minimum_stock' => (int) $item->minimum_stock,
                ];
            });

        return response()->json([
            'summary' => [
                'total_assets' => Asset::count(),
                'total_spare_parts' => SparePart::count(),
                'due_tasks' => $dueTasks->count(),
                'damage_reports' => DamageReport::count(),
                'low_stock_parts' => $lowStockSpareParts->count(),
            ],
            'due_tasks' => $dueTasks->map(function ($item) {
                return [
                    'id' => $item->id,
                    'task_name' => $item->task_name,
                    'frequency' => $item->frequency,
                    'next_due_at' => $item->next_due_at,
                    'asset_name' => $item->asset?->name ?? '-',
                    'asset_location' => $item->asset?->location ?? '-',
                    'spare_part_name' => $item->sparePart?->name ?? '-',
                ];
            }),
            'latest_damage_reports' => $latestDamageReports,
            'low_stock_spare_parts' => $lowStockSpareParts,
        ]);
    }
}