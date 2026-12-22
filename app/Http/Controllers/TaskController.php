<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tasks.index', ['tasks' => Task::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', ['task' => $task]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        //
    }

    /**
     * Update the specified resources status in storage by moving it back one
     */
    public function updateStatusBack(Int $task_id)
    {
        $task = Task::find($task_id);

        $status = 'plan';

        if ($task->task_status == 'complete')
            $status = 'review';
        elseif ($task->task_status == 'review')
            $status = 'testing';
        elseif ($task->task_status == 'testing')
            $status = 'development';
        elseif ($task->task_status == 'development')
            $status = 'design';

        $task->update([ 'task_status' => $status ]);

        return redirect()->back();
    }

    /**
     * Update the specified resources status in storage by moving it up one
     */
    public function updateStatusForward(Int $task_id)
    {
        $task = Task::find($task_id);

        $status = 'complete';

        if ($task->task_status == 'plan')
            $status = 'design';
        elseif ($task->task_status == 'design')
            $status = 'development';
        elseif ($task->task_status == 'development')
            $status = 'testing';
        elseif ($task->task_status == 'testing')
            $status = 'review';

        $task->update([ 'task_status' => $status ]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }
}
