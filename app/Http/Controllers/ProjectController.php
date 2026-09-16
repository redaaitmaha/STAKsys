<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with('client')
            ->withCount(['tasks', 'tasks as open_tasks_count' => fn ($q) => $q->where('status', '!=', 'done')])
            ->when($request->search, fn ($q, $search) => $q
                ->where('name', 'like', "%{$search}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate(15);

        return view('projects.index', [
            'projects' => $projects,
            'statuses' => ['active', 'paused', 'completed', 'archived'],
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('projects.create', ['clients' => Client::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $project = Project::create($data);

        return redirect()->route('projects.show', $project)->with('toast', ['message' => "Project \"{$project->name}\" created.", 'variant' => 'success']);
    }

    public function show(Project $project): View
    {
        $project->load(['client', 'tasks']);

        return view('projects.show', [
            'project' => $project,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)->with('toast', ['message' => "Project \"{$project->name}\" updated.", 'variant' => 'success']);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('toast', ['message' => "Project \"{$project->name}\" and its tasks deleted.", 'variant' => 'success']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', Rule::exists('clients', 'id')->where('user_id', auth()->id())],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,paused,completed,archived'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
        ]);
    }
}
