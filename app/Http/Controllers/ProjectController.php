<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        Project::create($request->all());
        return back();
    }
}
