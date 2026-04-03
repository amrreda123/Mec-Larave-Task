<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        $tasks = Task::with('category')->get();
        return response()->json($tasks, 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'in:pending,completed'
        ]);

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    public function updateStatus(Request $request, Task $task) {
        $validated = $request->validate(['status' => 'required|in:pending,completed']);
        $task->update(['status' => $validated['status']]);
        return response()->json($task, 200);
    }

    public function destroy(Task $task) {
        $task->delete();
        return response()->json(['message' => 'Task deleted'], 200);
    }
}
