<?php

namespace Modules\Cars\App\Http\Requests\CarModel;

use Illuminate\Foundation\Http\FormRequest;

class CarModelStoreRequest extends FormRequest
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
            'car_brand_id' => 'required|exists:car_brands,id'
        ];
    }
}
