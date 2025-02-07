<?php

namespace Modules\Products\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductsResource extends JsonResource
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
            'description' => $this->description,
            'category' => $this->id,
            'brand' => $this->id,
            'vendor' => $this->id,
            'price' => $this->price,
            'price_before_discount' => $this->price_before_discount,
            'stock' => $this->stock,
            'status' => $this->status,
            'default_media' => $this->id,

        ];
    }
}
