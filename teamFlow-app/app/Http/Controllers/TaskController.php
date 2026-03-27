<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'project_id' => 'required|integer|exists:projects,id',
            'deadLine'   => 'required|date',
            'priority'   => 'required|integer|min:1|max:5',
        ]);
        $task = Task::create([
            ...$validated,
            'responsible' => $request->responsible,
            'status' => 'To Do',
        ]);
        return response()->json([
            'task' => $task,
            'message' => 'task created successfully',
        ]);
    }
    public function index($id){
        $task = Task::where
    }
}
