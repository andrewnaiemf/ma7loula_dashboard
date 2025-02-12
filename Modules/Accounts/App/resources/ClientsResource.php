<?php

namespace Modules\Accounts\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientsResource extends JsonResource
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
            'default_address' => $this->id,
            'default_car' => $this->id,

        ];
    }
}
