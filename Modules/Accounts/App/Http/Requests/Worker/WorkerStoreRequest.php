<?php

namespace Modules\Accounts\App\Http\Requests\Worker;

use Illuminate\Foundation\Http\FormRequest;

class WorkerStoreRequest extends FormRequest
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
            'vendor_id' => 'required|exists:vendors,id',
            'balance' => 'required|max:8',
            'lat' => 'required|max:255|string',
            'lon' => 'required|max:255|string',
            'car_plate_number' => 'required|max:255|string',
            'type' => 'required'
        ];
    }
}
