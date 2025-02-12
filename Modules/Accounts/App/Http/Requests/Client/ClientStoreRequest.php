<?php

namespace Modules\Accounts\App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class ClientStoreRequest extends FormRequest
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
                        'user_id' => 'required|exists:users,id',
            'default_address_id' => 'required|exists:addresses,id',
            'default_car_id' => 'required|exists:cars,id'
        ];
    }
}
