<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceTask;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MaintenanceLogController extends Controller
{
    public function index()
    {
        $logs = MaintenanceLog::with([
                'task.asset',
                'task.sparePart',
                'damageReport'
            ])
            ->latest('checked_at')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'checked_at' => $log->checked_at,
                    'status' => $log->status,
                    'notes' => $log->notes,
                    'task_name' => $log->task?->task_name,
                    'frequency' => $log->task?->frequency,
                    'asset_name' => $log->task?->asset?->name,
                    'asset_location' => $log->task?->asset?->location,
                    'spare_part_name' => $log->task?->sparePart?->name,
                    'has_damage_report' => $log->damageReport ? true : false,
                ];
            });

        return response()->json($logs);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'maintenance_task_id' => 'required|exists:maintenance_tasks,id',
            'checked_at' => 'required|date',
            'status' => 'required|in:ok,need_replacement,damaged',
            'notes' => 'nullable|string',
        ]);

        $task = MaintenanceTask::with(['asset', 'sparePart'])
            ->findOrFail($validated['maintenance_task_id']);

        $log = MaintenanceLog::create($validated);

        $task->update([
            'last_checked_at' => $validated['checked_at'],
            'next_due_at' => $this->calculateNextDueDate(
                $task->frequency,
                $validated['checked_at']
            ),
        ]);

        $damageReport = null;

        if ($validated['status'] === 'damaged') {
            $damageReport = DamageReport::create([
                'maintenance_log_id' => $log->id,
                'asset_id' => $task->asset_id,
                'spare_part_id' => $task->spare_part_id,
                'reported_at' => $validated['checked_at'],
                'description' => $validated['notes'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Maintenance log saved successfully',
            'data' => $log,
            'damage_report_created' => $damageReport ? true : false,
            'damage_report_id' => $damageReport?->id,
        ], 201);
    }

    public function show(MaintenanceLog $maintenanceLog)
    {
        $maintenanceLog->load([
            'task.asset',
            'task.sparePart',
            'damageReport',
        ]);

        return response()->json($maintenanceLog);
    }

    private function calculateNextDueDate(string $frequency, string $checkedAt): string
    {
        $date = Carbon::parse($checkedAt);

        return match ($frequency) {
            'daily' => $date->copy()->addDay()->toDateString(),
            'weekly' => $date->copy()->addWeek()->toDateString(),
            'monthly' => $date->copy()->addMonth()->toDateString(),
        };
    }
}