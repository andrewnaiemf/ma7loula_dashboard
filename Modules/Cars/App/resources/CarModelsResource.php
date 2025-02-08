<?php

namespace Modules\Cars\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CarModelsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            
            'name' => $this->name,
            'car_brand' => $this->id,

        ];
    }
}
