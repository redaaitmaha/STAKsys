<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = Task::query()
            ->with('project.client')
            ->when($request->search, fn ($q, $search) => $q
                ->where('title', 'like', "%{$search}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->project_id, fn ($q, $projectId) => $q->where('project_id', $projectId))
            ->orderBy('due_on')
            ->orderBy('priority')
            ->paginate(15);

        return view('tasks.index', [
            'tasks' => $tasks,
            'statuses' => ['open', 'in_progress', 'done'],
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', ['projects' => Project::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $task = Task::create($data);

        // Quick-create from the calendar keeps the user on the calendar.
        if ($request->from === 'calendar') {
            $params = array_filter([
                'view' => $request->view ?: 'month',
                'date' => $task->due_on?->format('Y-m-d') ?: $request->focused,
            ]);

            return redirect()->route('calendar.index', $params)
                ->with('toast', ['message' => "Task \"{$task->title}\" created.", 'variant' => 'success']);
        }

        return redirect()->route('tasks.index', ['project_id' => $task->project_id])
            ->with('toast', ['message' => "Task \"{$task->title}\" created.", 'variant' => 'success']);
    }

    public function show(Task $task): View
    {
        $task->load('project.client');

        return view('tasks.show', [
            'task' => $task,
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->validated($request));

        return redirect()->route('tasks.show', $task)->with('toast', ['message' => "Task \"{$task->title}\" updated.", 'variant' => 'success']);
    }

    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;
        $title = $task->title;
        $task->delete();

        return redirect()->route('tasks.index', ['project_id' => $projectId])
            ->with('toast', [
                'message' => "Task \"{$title}\" deleted.",
                'variant' => 'success',
                'duration' => 5000,
                'action' => [
                    'label' => 'Undo',
                    'url' => route('tasks.restore', $task),
                ],
            ]);
    }

    public function restore(Task $task): RedirectResponse
    {
        $task->restore();

        return redirect()->route('tasks.show', $task)
            ->with('toast', ['message' => "Task \"{$task->title}\" restored.", 'variant' => 'success']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', Rule::exists('projects', 'id')->where('user_id', auth()->id())],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:open,in_progress,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_on' => ['nullable', 'date'],
        ]);
    }
}
