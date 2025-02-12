<?php

namespace Modules\Orders\App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class OrderUpdateRequest extends FormRequest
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
            'user_car_id' => 'sometimes|exists:user_car,id',
            'car_id' => 'sometimes|exists:cars,id',
            'address_id' => 'sometimes|exists:addresses,id',
            'status' => 'sometimes|max:255|string',
            'has_service' => 'sometimes|max:1',
            'payment_method' => 'sometimes|max:255|string',
            'type' => 'sometimes',
            'delivery_time' => 'sometimes',
            'products_price' => 'sometimes|max:255|string',
            'services_price' => 'sometimes|max:255|string',
            'tax_price' => 'sometimes|max:255|string',
            'delivery_price' => 'sometimes|max:255|string',
            'total' => 'sometimes|max:255|string',
            'payment_code' => 'sometimes|max:255|string'
        ];
    }
}
