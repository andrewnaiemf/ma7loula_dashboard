<?php

namespace Modules\Accounts\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressesResource extends JsonResource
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
            'lat' => $this->lat,
            'lon' => $this->lon,
            'details' => $this->details,
            'user' => $this->id,
            'client' => $this->id,
            'state' => $this->id,
            'city' => $this->id,

        ];
    }
}
