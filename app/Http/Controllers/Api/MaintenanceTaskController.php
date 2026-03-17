<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceTask;
use Illuminate\Http\Request;

class MaintenanceTaskController extends Controller
{
    public function index()
    {
        $tasks = MaintenanceTask::with(['asset', 'sparePart'])
            ->latest()
            ->get();

        return response()->json($tasks);
    }

    public function today()
    {
        $today = now()->toDateString();

        $tasks = MaintenanceTask::with(['asset', 'sparePart'])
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

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'spare_part_id' => 'required|exists:spare_parts,id',
            'task_name' => 'required|string|max:255',
            'frequency' => 'required|in:daily,weekly,monthly',
            'last_checked_at' => 'nullable|date',
            'next_due_at' => 'nullable|date',
        ]);

        $task = MaintenanceTask::create($validated);

        return response()->json([
            'message' => 'Maintenance task created successfully',
            'data' => $task->load(['asset', 'sparePart']),
        ], 201);
    }

    public function show(MaintenanceTask $maintenanceTask)
    {
        $maintenanceTask->load(['asset', 'sparePart', 'logs']);

        return response()->json($maintenanceTask);
    }

    public function update(Request $request, MaintenanceTask $maintenanceTask)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'spare_part_id' => 'required|exists:spare_parts,id',
            'task_name' => 'required|string|max:255',
            'frequency' => 'required|in:daily,weekly,monthly',
            'last_checked_at' => 'nullable|date',
            'next_due_at' => 'nullable|date',
        ]);

        $maintenanceTask->update($validated);

        return response()->json([
            'message' => 'Maintenance task updated successfully',
            'data' => $maintenanceTask->load(['asset', 'sparePart']),
        ]);
    }

    public function destroy(MaintenanceTask $maintenanceTask)
    {
        $maintenanceTask->delete();

        return response()->json([
            'message' => 'Maintenance task deleted successfully',
        ]);
    }
}