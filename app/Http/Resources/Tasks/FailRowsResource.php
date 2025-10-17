<?php

namespace App\Http\Resources\Tasks;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class FailRowsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
//            'id' => $this->id,
            'key' => $this->key,
            'row' => $this->row,
            'task_id' => $this->task_id,
            'message' => $this->message,
            'created_at' => $this->created_at->format('Y-m-d'),

        ];
    }
}
