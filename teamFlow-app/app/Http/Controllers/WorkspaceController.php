<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkspaceController extends Controller
{
    public function store(Request $request){
        $validated = $request->validate(['name' => 'required|string|max:255',]);
        $user_id = Auth::user()->id;
        $workspace = Workspace::create([
            'name' => $validated['name'],
            'user_id' =>$user_id,
        ]);
        return response()->json([
            'workshop'=> $workspace,
            'message' => 'workspace created successfully',
        ]);
    }
    public function index(){
        $user = Auth::user();
        $workspaces = $user->workspaces();
        return response()->json([
            'workspaces' => $workspaces,
        ]);
    }
    public function addProject (Request $request ,$id){
        $user = Auth::user();
        $validated = $request->validate([
            'name'=> 'required|string|max:255',
        ]);
        $workspace = Workspace::find($id);
        $project = Project::create([
            'workspace_id' =>$id,
            'name' => $validated['name'],
        ]);
        $user->projects()->Attach($project->id,['role' => 'admin']);

        return response()->json([
            'project' => $project
        ]);

    }
}
