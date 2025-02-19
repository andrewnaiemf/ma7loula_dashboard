<?php

namespace Modules\Accounts\App\Http\Requests\Worker;

use Illuminate\Foundation\Http\FormRequest;

class WorkerUpdateRequest extends FormRequest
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
                        'user_id' => 'sometimes|exists:users,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'balance' => 'sometimes|max:8',
            'lat' => 'sometimes|max:255|string',
            'lon' => 'sometimes|max:255|string',
            'car_plate_number' => 'sometimes|max:255|string',
            'type' => 'sometimes'
        ];
    }
}
