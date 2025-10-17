<?php

namespace App\Http\Controllers;

use App\Http\Resources\Tasks\FailRowsResource;
use App\Http\Resources\TasksResource;
use App\Models\FailedRow;
use App\Models\Tasks;
use Illuminate\Console\View\Components\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index()
    {

        $tasks = Tasks::with(['user', 'file'])->withCount('failedRows')->paginate(2);

        $tasks = TasksResource::collection($tasks);
//        dd($tasks);
        return inertia('Task/Index', compact('tasks'));
    }

    public function failedRows(Tasks $task)
    {
        $failedRows = FailedRow::query()->where('task_id', $task->id)->paginate(5);
        $failedRows = FailRowsResource::collection($failedRows);
//        dd($return);
        return inertia('Task/FailedRows', compact('failedRows'));
    }
}
