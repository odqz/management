<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('projects.index', ['projects' => Project::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            'proj_name' => $request->proj_name,
            'proj_description' => $request->proj_description,
            'proj_status' => $request->proj_status,
            'proj_type' => $request->proj_type,
            'proj_access_code' => $request->proj_access_code,
            'proj_start_date' => $request->proj_start_date == null ? date('Y-m-d') : $request->proj_start_date,
        ]);

        return redirect()->route("projects.show", ['project' => $project]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return view('projects.show', ['project' => $project]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        dd($request->all(), $project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index');
    }
}
