@extends('layouts.app')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="stats">
    <div class="stat-card">
        <div class="stat-val">{{ $tasks->count() }}</div>
        <div class="stat-label">Active Tasks</div>
    </div>
    <div class="stat-card">
        <div class="stat-val">{{ $projects->count() }}</div>
        <div class="stat-label">Total Projects</div>
    </div>
</div>

<div class="card glass" style="margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1.5rem;">Create New Task</h3>
    <form action="{{ route('tasks.store') }}" method="POST" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: end;">
        @csrf
        <div class="form-group" style="margin-bottom: 0;">
            <label for="name">Task Description</label>
            <input type="text" name="name" id="name" class="input" style="margin-bottom: 0;" placeholder="What needs to be done?" required>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="project_id">Project</label>
            <select name="project_id" id="project_id" class="input" style="margin-bottom: 0;" required>
                <option value="">Select Project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Task</button>
    </form>
</div>

<div class="card glass">
    <h3 style="margin-bottom: 1.5rem;">Recent Tasks</h3>
    @if($tasks->isEmpty())
        <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
            <p>No tasks found for your company.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Project</th>
                    <th>Created At</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td style="font-weight: 500;">{{ $task->name }}</td>
                    <td><span class="badge">{{ $task->project->name }}</span></td>
                    <td style="color: var(--text-muted); font-size: 0.875rem;">{{ $task->created_at->diffForHumans() }}</td>
                    <td style="text-align: right;">
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
