<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => new TypeResource($this->type),
            'title' => $this->title,

            'created_at_project' => $this->created_at_project,
            'finish_at_project' => $this->finish_at_project,
            'contract_signing' => $this->checkNull($this->contract_signing) ? $this->contract_signing : '',

            'is_chain' => $this->checkNull($this->is_chain) ? $this->convertBoolOnStr($this->is_chain) : '',
            'has_outsource' => $this->checkNull($this->has_outsource) ? $this->convertBoolOnStr($this->has_outsource) : '',
            'has_investors' => $this->checkNull($this->has_investors) ? $this->convertBoolOnStr($this->has_investors) : '',
            'is_finished' => $this->checkNull($this->is_finished) ? $this->convertBoolOnStr($this->is_finished ) : '',

            'count_workers' => $this->count_workers,
            'count_services' => $this->count_services,
            'payment_first_step' => $this->payment_first_step,
            'payment_second_step' => $this->payment_second_step,
            'payment_third_step' => $this->payment_third_step,
            'payment_fourth_step' => $this->payment_fourth_step,
            'comment' => $this->comment,
            'effection_value' => $this->effection_value,

            'created_at' => $this->created_at->format('Y-m-d'),


        ];
    }

    private function checkNull($item) :bool{
        if(isset($item)){
            return true;
        };
        return false;
    }

    private function convertBoolOnStr ($item) :string
    {
        if($item){
            return 'да';
        }
        return 'нет';
    }
}
