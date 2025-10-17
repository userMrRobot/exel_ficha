<?php

namespace App\Jobs;

use App\Imports\ProjectDinamikImport;
use App\Imports\ProjectImport;
use App\Models\Tasks;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Maatwebsite\Excel\Facades\Excel;

class ImportProjectExcelFileJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected  string $path,
        protected $task,)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->task->update(['status' => Tasks::STATUS_SUCCESS]);
        $methodName = 'import' . $this->task->type;
        $this->$methodName();

    }

    public function import1()
    {
        Excel::import(new ProjectImport($this->task), $this->path, 'public');
    }

    public function import2()
    {
        Excel::import(new ProjectDinamikImport($this->task), $this->path, 'public');
    }
}
