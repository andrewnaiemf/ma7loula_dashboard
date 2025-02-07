<?php

namespace Modules\Accounts\App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class VendorStoreRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'type' => 'required',
            'lat' => 'required|max:255|string',
            'lon' => 'required|max:255|string',
            'tax_no' => 'required|max:255|string',
            'company_licence_no' => 'required|max:255|string',
            'company_licence_expire_date' => 'required|max:255|string',
            'address' => 'required|max:255|string',
            'id_image' => 'required|max:255|string',
            'company_licence_image' => 'required|max:255|string'
        ];
    }
}
