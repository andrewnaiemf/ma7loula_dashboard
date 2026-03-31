<?php

namespace Modules\Products\App\Http\Requests\ProductCategory;

use Illuminate\Foundation\Http\FormRequest;

class ProductCategoryUpdateRequest extends FormRequest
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
            'media' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'media_id' => 'nullable|exists:media,id',
            'parent_id' => 'nullable|exists:product_categories,id'
        ];
    }
}
