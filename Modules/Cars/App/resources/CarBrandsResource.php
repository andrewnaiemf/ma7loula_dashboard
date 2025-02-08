<?php

namespace Modules\Cars\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CarBrandsResource extends JsonResource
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

        ];
    }
}
