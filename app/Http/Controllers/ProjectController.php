<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Project::class, 'project');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $projects = $request->user()
            ->projects()
            ->withCount([
                'tasks',
                'tasks as done_tasks_count' => fn ($query) => $query->where('status', Task::STATUS_DONE),
            ])
            ->latest()
            ->paginate(10);

        return view('projects.index', [
            'projects' => $projects,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {
            $project = $request->user()->projects()->create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'We could not save that project. Please check the form and try again.');
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Project $project): View|RedirectResponse
    {
        $status = $request->query('status');

        if ($status !== null && ! array_key_exists($status, Task::STATUS_OPTIONS)) {
            return redirect()
                ->route('projects.show', $project)
                ->with('error', 'Choose a valid status filter.');
        }

        $tasks = $project->tasks()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.show', [
            'project' => $project,
            'tasks' => $tasks,
            'selectedStatus' => $status,
            'statusOptions' => Task::STATUS_OPTIONS,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        try {
            $project->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'We could not update that project. Please check the form and try again.');
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        try {
            $project->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'We could not delete that project right now.');
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
