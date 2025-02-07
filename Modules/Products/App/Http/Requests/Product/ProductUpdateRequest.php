<?php

namespace Modules\Products\App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'description' => 'sometimes',
            'category_id' => 'sometimes|exists:product_categories,id',
            'brand_id' => 'sometimes|exists:product_brands,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'price' => 'sometimes|max:255|string',
            'price_before_discount' => 'sometimes|max:255|string',
            'stock' => 'sometimes',
            'status' => 'sometimes',
//            'default_media_id' => 'sometimes|exists:media,id'
        ];
    }
}
