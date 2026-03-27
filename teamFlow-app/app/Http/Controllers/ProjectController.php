<?php

namespace App\Http\Controllers;

use App\Models\Project;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function delete($id)
    {
        $project = Project::find($id);
        $admin = $project->users()->wherePivot('role', 'admin')->first();
        if (Auth::user()->id == $admin->id) {
            $project->delete();
            return response()->json([
                'message' => 'Project deleted successfully',
            ]);
        }

        return response()->json([
            'message' => 'Unauthorized',
        ], 403);
    }
}
