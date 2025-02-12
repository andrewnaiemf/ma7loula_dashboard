<?php

namespace Modules\Accounts\App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class AddressStoreRequest extends FormRequest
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
                        'name' => 'required|max:255|string',
            'lat' => 'required|max:255|string',
            'lon' => 'required|max:255|string',
            'details' => 'required',
            'user_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:clients,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id'
        ];
    }
}
