<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostImportRequest;
use App\Http\Resources\ProjectIndexResource;
use App\Jobs\ImportProjectExcelFileJob;
use App\Models\File;
use App\Models\Project;
use App\Models\Tasks;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::query()->paginate(10);
        $projects = ProjectIndexResource::collection($projects);

        return inertia('Project/Index' , compact('projects'));
    }

    public function import ()
    {

        return inertia('Project/Import');
    }

    public function importPost(PostImportRequest $request)
    {
       $data = $request->validated();
       //добавление файла в хранилище
        $file = File::SaveFileOnFileModel($data['file']);
        $task = Tasks::query()->create([
            'user_id' => auth()->id(),
            'type' => $data['type'],
            'file_id' => $file->id,
        ]);

        ImportProjectExcelFileJob::dispatchSync($file->path, $task);



    }
}
