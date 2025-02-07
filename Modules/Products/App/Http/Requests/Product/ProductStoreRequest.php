<?php

namespace Modules\Products\App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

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
            'description' => 'required',
            'category_id' => 'required|exists:product_categories,id',
            'brand_id' => 'required|exists:product_brands,id',
            'vendor_id' => 'required|exists:vendors,id',
            'price' => 'required|max:255|string',
            'price_before_discount' => 'required|max:255|string',
            'stock' => 'required',
            'status' => 'required',
//            'default_media_id' => 'required|exists:media,id'
        ];
    }
}
