<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;
use App\Models\Status;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function saveTask(array $data)
    {
        $user = Auth::user();

        if (!empty($data['report'])) {
            return response()->json([
                'status' => false,
                'message' => 'Report can only be filled when the status is Doing',
                'data' => null
            ], 400);
        }

        $assignee_id = null;
        if ($data['assignee_id'] == null) {
            $assignee_id = $user->id;
        } else {
            $assignee_id = $data['assignee_id'];
        }

        if ($user->role_id == 1) { // STAFF
            $assignee_id = $user->id;
        }

        if ($user->role_id == 1) { // STAFF
            if ($data['assignee_id'] != $user->id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Staff can only create tasks for themselves.',
                    'data' => null
                ], 403);
            }
        }

        if ($user->role_id == 2) { // MANAGER

            $assignee = User::find($data['assignee_id']);

            if (!$assignee) {
                return response()->json([
                    'status' => false,
                    'message' => 'Assignee not found',
                    'data' => null
                ], 404);
            }

            if (
                $assignee->id != $user->id &&        // bukan dirinya
                $assignee->manager_id != $user->id   // bukan staffnya
            ) {
                return response()->json([
                    'status' => false,
                    'message' => 'Manager can only assign tasks to themselves or their staff.',
                    'data' => null
                ], 403);
            }
        }

        $task = Task::create([
            'title'        => $data['title'],
            'description'  => $data['description'],
            'status_id'    => 1, // To Do
            'creator_id'   => $user->id,
            'assignee_id'  => $assignee_id,
            'report'       => null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task saved successfully',
            'data' => $task
        ]);
    }

    public function getTaskById(int $id)
    {
        $task = Task::with('status', 'creator', 'assignee')->findOrFail($id);
        return response()->json([
            'status' => true,
            'message' => 'Get data successfully',
            'data' => $task
        ]);
    }

    public function updateTask(array $data, $id)
    {
        $task = Task::findOrFail($id);
        $user = Auth::user();

        if (Auth::id() != $task->creator_id) {
            return response()->json([
                'status' => false,
                'message' => 'Only the creator can update this task',
                'data' => null
            ], 403);
        }

        if (in_array($task->status_id, [2, 3])) {
            return response()->json([
                'status' => false,
                'message' => 'Cannot update a task that is Doing or Done',
                'data' => null
            ], 400);
        }

        if (!empty($data['report'])) {

            if ($task->status_id != 2) {
                return response()->json([
                    'status' => false,
                    'message' => 'Report can only be filled when the task is in Doing status',
                    'data' => null
                ], 400);
            }
        }

        $assignee_id = null;
        if ($data['assignee_id'] == null) {
            $assignee_id = $user->id;
        } else {
            $assignee_id = $data['assignee_id'];
        }

        if ($user->role_id == 1) { // STAFF
            $assignee_id = $user->id;
        }

        $data_updated = [
            'title'        => $data['title'],
            'description'  => $data['description'],
            'creator_id'   => Auth::id(),
            'assignee_id'  => $assignee_id,
            'report'       => $data['report'] ?? null,
        ];

        $task->update($data_updated);

        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ]);
    }

    public function updateTaskStatus(array $data, $id)
    {
        $task = Task::findOrFail($id);

        $old = (int) $task->status_id;
        $new = (int) $data['status_id'];

        Status::findOrFail($new);

        if (Auth::id() != $task->creator_id && Auth::id() != $task->assignee_id) {
            return $this->fail("Only the creator or assigned user can change the task status.");
        }

        if ($new == 1) {
            if (!in_array($old, [2, 4])) {
                return $this->fail("Status To Do hanya bisa dari Doing atau Canceled.");
            }
            if (!empty($task->report)) {
                return $this->fail("Tidak dapat kembali ke To Do karena Report sudah diisi.");
            }
        }

        if ($new == 2) {
            if ($old != 1) {
                return $this->fail("Status Doing hanya bisa dari To Do.");
            }
        }

        if ($new == 3) {
            if ($old != 2) {
                return $this->fail("Status Done hanya bisa dari Doing.");
            }
        }

        if ($new == 4) {
            if (!in_array($old, [1, 2])) {
                return $this->fail("Status Canceled hanya bisa dari To Do atau Doing.");
            }

            if (!empty($task->report)) {
                return $this->fail("Tidak dapat Cancel karena Report sudah diisi.");
            }

            if (Auth::id() != $task->creator_id) {
                return $this->fail("Hanya pembuat tugas yang dapat membatalkan tugas.");
            }
        }

        $task->update([
            'status_id' => $new
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task status updated successfully',
            'data' => $task
        ]);
    }

    private function fail($msg)
    {
        return response()->json([
            'status' => false,
            'message' => $msg,
            'data' => null
        ], 400);
    }

    public function updateTaskReport(array $data, $id)
    {
        $task = Task::findOrFail($id);

        if (Auth::id() != $task->creator_id && Auth::id() != $task->assignee_id) {
            return response()->json([
                'status' => false,
                'message' => 'Only the creator or the assigned user can update the task report.',
                'data' => null
            ], 403);
        }

        if ($task->status_id != 2) {
            return response()->json([
                'status' => false,
                'message' => 'Report can only be filled when the task status is Doing.',
                'data' => null
            ], 400);
        }

        $task->update([
            'report' => $data['report'] ?? null
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task report updated successfully',
            'data' => $task
        ]);
    }
}
