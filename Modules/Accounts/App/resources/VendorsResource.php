<?php

namespace Modules\Accounts\App\resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VendorsResource extends JsonResource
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
            'user' => $this->id,
            'type' => $this->type,
            'lat' => $this->lat,
            'lon' => $this->lon,
            'tax_no' => $this->tax_no,
            'company_licence_no' => $this->company_licence_no,
            'company_licence_expire_date' => $this->company_licence_expire_date,
            'address' => $this->address,
            'id_image' => $this->id_image,
            'company_licence_image' => $this->company_licence_image,

        ];
    }
}
