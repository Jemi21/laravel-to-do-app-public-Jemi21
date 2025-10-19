<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show tasks with optional filter & edit state
    public function index(Request $request)
    {
        $status = $request->query('status');
        $edit_task_id = $request->query('edit_task');

        $query = Task::query();

        if ($status === 'overdue') {
            $query->where('done', false)->where('due_date', '<', now());
        } elseif ($status === 'open') {
            $query->where('done', false);
        }

        $tasks = $query
            ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->orderBy('done')
            ->latest('created_at')
            ->get();

        return view('tasks.index', compact('tasks', 'status', 'edit_task_id'));
    }

    // Store a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'due_date' => 'nullable|date|after_or_equal:today',
        ],[
            'description.required' => 'Please enter a description for the task.',
            'description.string'   => 'Description must be a valid text.',
            'description.max'      => 'Description cannot exceed 255 characters.',
            'due_date.date'        => 'Due date must be a valid date.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.',
        ]);

        $task = Task::create($validated);

        session(['new_task_id' => $task->id]);

        return redirect('/');
    }

    // Update a task
    public function update(Request $request, Task $task)
    {
        $data = [];

        if ($request->has('upd_description')) {
            $request->validate([
                'upd_description' => 'required|string|max:255',
                'upd_due_date' => 'nullable|date|after_or_equal:today',
            ],[
                'upd_description.required' => 'Please enter a description for the task.',
                'upd_description.string'   => 'Description must be a valid text.',
                'upd_description.max'      => 'Description cannot exceed 255 characters.',
                'upd_due_date.date'        => 'Due date must be a valid date.',
                'upd_due_date.after_or_equal' => 'Due date cannot be in the past.',
            ]);
            $data['description'] = $request->upd_description;
            $data['due_date'] = $request->upd_due_date;
        }

        if (!$request->has('upd_description') && !$task->done) {
            $data['done'] = true;
        }

        $task->update($data);

        $status = $request->input('status', '');

        if($status){

            return redirect('/?status=' . $status)->with('success', 'Task completed!');
        }

        return redirect('/')->with('success', 'Task completed!');
    }
}
