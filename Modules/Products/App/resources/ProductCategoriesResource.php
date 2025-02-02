<?php

namespace Modules\Products\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoriesResource extends JsonResource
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
            'media' => $this->id,
            'parent' => $this->id,

        ];
    }
}
