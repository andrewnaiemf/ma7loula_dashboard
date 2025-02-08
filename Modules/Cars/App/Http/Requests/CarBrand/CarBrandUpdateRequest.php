<?php

namespace Modules\Cars\App\Http\Requests\CarBrand;

use Illuminate\Foundation\Http\FormRequest;

class CarBrandUpdateRequest extends FormRequest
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
                        'name' => 'sometimes|max:255|string'
        ];
    }
}
