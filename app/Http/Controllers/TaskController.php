<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // Automatically scoped by TenantScope
        $tasks = Task::with('project')->latest()->get();
        $projects = Project::all();
        
        return view('dashboard', compact('tasks', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
        ]);

        // company_id is automatically assigned by BelongsToTenant trait
        Task::create($validated);

        return redirect()->back()->with('success', 'Task created successfully.');
    }

    public function destroy(Task $task)
    {
        // TenantScope ensures a user can only delete their own tenant's tasks
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted.');
    }
}
