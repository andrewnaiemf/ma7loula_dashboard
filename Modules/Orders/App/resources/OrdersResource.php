<?php

namespace Modules\Orders\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdersResource extends JsonResource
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
            
            'user' => $this->id,
            'user_car' => $this->id,
            'car' => $this->id,
            'address' => $this->id,
            'status' => $this->status,
            'has_service' => $this->has_service,
            'payment_method' => $this->payment_method,
            'type' => $this->type,
            'delivery_time' => $this->delivery_time,
            'products_price' => $this->products_price,
            'services_price' => $this->services_price,
            'tax_price' => $this->tax_price,
            'delivery_price' => $this->delivery_price,
            'total' => $this->total,
            'payment_code' => $this->payment_code,

        ];
    }
}
