<?php

namespace Modules\Cars\App\Http\Requests\Car;

use Illuminate\Foundation\Http\FormRequest;

class CarUpdateRequest extends FormRequest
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
                        'year' => 'sometimes|max:255|string',
            'engine' => 'sometimes|max:255|string',
            'car_brand_id' => 'sometimes|exists:car_brands,id',
            'car_model_id' => 'sometimes|exists:car_models,id'
        ];
    }
}
