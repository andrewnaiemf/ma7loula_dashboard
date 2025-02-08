<?php

namespace Modules\Cars\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CarsResource extends JsonResource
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
            
            'year' => $this->year,
            'engine' => $this->engine,
            'car_brand' => $this->id,
            'car_model' => $this->id,

        ];
    }
}
