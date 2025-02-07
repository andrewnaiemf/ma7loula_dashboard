<?php

namespace Modules\Products\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductBrandsResource extends JsonResource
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
            'product_category' => $this->id,

        ];
    }
}
