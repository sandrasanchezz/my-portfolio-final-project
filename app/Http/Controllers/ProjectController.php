<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Message;
use App\Models\Project;
use Inertia\Inertia;

class ProjectController extends Controller
{
    private function projects()
    {
        return Project::latest('updated_at')->orderByDesc('id')->get();
    }

    public function portfolio()
    {
        return Inertia::render('Welcome', [
            'projects' => $this->projects(),
            'profilePhoto' => is_file(public_path('images/profilepicture.jpg'))
                ? '/images/profilepicture.jpg' : null,
        ]);
    }

    public function dashboard()
    {
        return Inertia::render('Dashboard', [
            'projectCount' => Project::count(),
            'unreadCount' => Message::whereNull('read_at')->count(),
            'recent' => Project::latest('updated_at')->orderByDesc('id')->limit(3)->get(),
        ]);
    }

    public function index()
    {
        return Inertia::render('Projects', ['projects' => $this->projects()]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create($request->validated());
        return back();
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());
        return back();
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back();
    }
}
