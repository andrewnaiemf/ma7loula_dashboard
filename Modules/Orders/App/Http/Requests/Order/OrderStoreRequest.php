<?php

namespace Modules\Orders\App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class OrderStoreRequest extends FormRequest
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
            'user_car_id' => 'required|exists:user_car,id',
            'car_id' => 'required|exists:cars,id',
            'address_id' => 'required|exists:addresses,id',
            'status' => 'required|max:255|string',
            'has_service' => 'required|max:1',
            'payment_method' => 'required|max:255|string',
            'type' => 'required',
            'delivery_time' => 'required',
            'products_price' => 'required|max:255|string',
            'services_price' => 'required|max:255|string',
            'tax_price' => 'required|max:255|string',
            'delivery_price' => 'required|max:255|string',
            'total' => 'required|max:255|string',
            'payment_code' => 'required|max:255|string'
        ];
    }
}
