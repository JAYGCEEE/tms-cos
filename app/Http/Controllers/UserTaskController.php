<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserTaskController extends Controller
{
    /**
     * Display a listing of tasks assigned to the current user.
     */
    public function index(): Response
    {
        $tasks = Task::with(['creator'])
            ->where('assigned_to', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('user/tasks/Index', [
            'tasks' => $tasks,
        ]);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): Response
    {
        // Ensure user can only view their own assigned tasks
        if ($task->assigned_to !== auth()->id()) {
            abort(403, 'You are not authorized to view this task.');
        }

        $task->load(['assignedUser', 'creator']);

        return Inertia::render('user/tasks/Show', [
            'task' => $task,
        ]);
    }

    /**
     * Update the task status.
     */
    public function updateStatus(Request $request, Task $task)
    {
        // Ensure user can only update their own assigned tasks
        if ($task->assigned_to !== auth()->id()) {
            abort(403, 'You are not authorized to update this task.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,cancelled'],
        ]);

        $task->status = $validated['status'];
        $task->save();

        return redirect()->back()
            ->with('success', 'Task status updated successfully.');
    }
}
