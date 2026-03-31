<?php

namespace Modules\Products\App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class ProductStoreRequest extends FormRequest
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
            'sku' => ['required', 'string'],
            'description' => 'required',
            'category_id' => 'required|exists:product_categories,id',
            'brand_id' => 'required|exists:product_brands,id',
            'vendor_id' => 'required|exists:vendors,id',
            'price' => 'required|max:255|string',
            'price_before_discount' => 'required|max:255|string',
            'stock' => 'required|numeric|max:2147483647',
            'status' => 'required',
            'media' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'default_media_id' => 'sometimes|exists:media,id'
        ];
    }
}
