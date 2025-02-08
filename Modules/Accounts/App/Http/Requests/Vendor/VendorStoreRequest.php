<?php

namespace Modules\Accounts\App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'email' => ['required', 'email', Rule::unique('users', 'email')->where('role_id', 4)->whereNull('deleted_at')],
            'phone' => ['required', 'digits:11', 'starts_with:011,010,012,015', Rule::unique('users', 'phone')->where('role_id', 4)->whereNull('deleted_at')],
            'password' => ['required', 'min:8', 'confirmed'],
//            'type' => 'required',
            'lat' => 'nullable|max:255|string',
            'lon' => 'nullable|max:255|string',
            'tax_no' => 'required|max:255|string',
            'company_licence_no' => 'required|max:255|string',
            'company_licence_expire_date' => ['required', 'date_format:Y-m-d'],
            'address' => 'required|max:255|string',
            'id_image' => 'required|max:255|string',
            'company_licence_image' => 'required|max:255|string'
        ];
    }
}
