<?php

namespace Modules\Accounts\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkersResource extends JsonResource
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
            'vendor' => $this->id,
            'balance' => $this->balance,
            'lat' => $this->lat,
            'lon' => $this->lon,
            'car_plate_number' => $this->car_plate_number,
            'type' => $this->type,

        ];
    }
}
