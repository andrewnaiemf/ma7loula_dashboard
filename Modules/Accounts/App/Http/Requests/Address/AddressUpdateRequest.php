<?php

namespace Modules\Accounts\App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class AddressUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
                        'name' => 'sometimes|max:255|string',
            'lat' => 'sometimes|max:255|string',
            'lon' => 'sometimes|max:255|string',
            'details' => 'sometimes',
            'user_id' => 'sometimes|exists:users,id',
            'client_id' => 'sometimes|exists:clients,id',
            'state_id' => 'sometimes|exists:states,id',
            'city_id' => 'sometimes|exists:cities,id'
        ];
    }
}
