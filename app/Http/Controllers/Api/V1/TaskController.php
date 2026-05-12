<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // tasks per club only
    public function index(Club $club)
    {
        $tasks = $club->tasks()->with('assignedUser')->get();
        return response()->json($tasks);
    }

    public function store(Request $request, Club $club)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'due_date'    => 'nullable|date',
        ]);

        $task = $club->tasks()->create([
            'title'       => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'due_date'    => $request->due_date,
            'status'      => 'pending',
        ]);

        return response()->json($task, 201);
    }

    public function complete(Task $task)
    {
        $task->update(['status' => 'done']);
        return response()->json(['message' => 'Task marked as done']);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }
}