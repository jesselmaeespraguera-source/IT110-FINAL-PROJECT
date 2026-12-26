<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('projects/Index', [
            'projects' => Project::latest('id')->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return $this->done('Project updated.');
    }

    public function store(ProjectRequest $request): RedirectResponse 
    {
        project::create($request->  validated());

        return $this->done('project added.');
    }
    
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return $this->done('Project deleted.');
    }

    private function done(string $message): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('projects.index');
    }
}
