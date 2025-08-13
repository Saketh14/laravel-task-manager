<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::all();
        $tasks = Task::when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->orderBy('priority')
            ->get();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'project_id' => 'nullable|exists:projects,id'
        ]);
        $data['priority'] = Task::max('priority') + 1;
        Task::create($data);
        return back();
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->validate([
            'name' => 'required|string',
            'project_id' => 'nullable|exists:projects,id'
        ]));
        return back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }
        return response()->json(['status' => 'success']);
    }
}
