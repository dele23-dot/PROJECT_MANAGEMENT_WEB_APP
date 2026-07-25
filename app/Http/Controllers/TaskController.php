<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project): RedirectResponse
    {
        $this->authorize('view', $project);

        return redirect()->route('projects.show', $project);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project): View
    {
        $this->authorize('update', $project);

        return view('tasks.create', [
            'project' => $project,
            'statusOptions' => Task::STATUS_OPTIONS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        try {
            $task = $project->tasks()->create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'We could not save that task. Please check the form and try again.');
        }

        $message = $task->status === Task::STATUS_DONE
            ? sprintf('Task "%s" was marked Done.', $task->title)
            : 'Task created successfully.';

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task): View
    {
        $this->authorize('view', $project);
        abort_unless($task->project_id === $project->id, 404);
        $this->authorize('view', $task);

        return view('tasks.show', [
            'project' => $project,
            'task' => $task,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task): View
    {
        $this->authorize('update', $project);
        abort_unless($task->project_id === $project->id, 404);
        $this->authorize('update', $task);

        return view('tasks.edit', [
            'project' => $project,
            'task' => $task,
            'statusOptions' => Task::STATUS_OPTIONS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Project $project, Task $task): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($task->project_id === $project->id, 404);

        $wasDone = $task->status === Task::STATUS_DONE;

        try {
            $task->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'We could not update that task. Please check the form and try again.');
        }

        $task->refresh();

        $message = ! $wasDone && $task->status === Task::STATUS_DONE
            ? sprintf('Task "%s" was marked Done.', $task->title)
            : 'Task updated successfully.';

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($task->project_id === $project->id, 404);
        $this->authorize('delete', $task);

        try {
            $task->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'We could not delete that task right now.');
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task deleted successfully.');
    }
}
