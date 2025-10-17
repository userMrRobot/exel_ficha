<?php

namespace App\Http\Resources;

use App\Models\Tasks;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TasksResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'file' => new FileResource($this->file),
            'status' => Tasks::getStatusAttributes()[$this->status],
            'failed_rows_count' => $this->failed_rows_count,
        ];
    }


}
