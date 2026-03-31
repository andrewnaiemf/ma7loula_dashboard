<?php

namespace Modules\Accounts\App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendorUpdateRequest extends FormRequest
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
            'user.email' => ['required', 'email', Rule::unique('users', 'email')->where('role_id', 4)->whereNull('deleted_at')->ignore(request()->input('user.id'))],
            'user.phone' => ['required', 'digits:11', 'starts_with:011,010,012,015', Rule::unique('users', 'phone')->where('role_id', 4)->whereNull('deleted_at')->ignore(request()->input('user.id'))],
            'user_id' => 'sometimes|exists:users,id',
            'type' => 'sometimes',
            'lat' => 'nullable|max:255|string',
            'lon' => 'nullable|max:255|string',
            'tax_no' => 'sometimes|max:255|string',
            'company_licence_no' => 'sometimes|max:255|string',
            'company_licence_expire_date' => 'sometimes|max:255|string',
            'address' => 'sometimes|max:255|string',
            'id_image' => 'sometimes|max:255|string',
            'company_licence_image' => 'sometimes|max:255|string',
            
            // New fields for licenses and company codes
            'driver_license_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'driver_license_no' => 'nullable|numeric',
            'driver_license_expire_date' => 'nullable|date',
            'car_license_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'car_license_no' => 'nullable|numeric',
            'car_license_expire_date' => 'nullable|date',
            'company_code_winsh' => 'nullable|numeric',
            'company_code_emergency' => 'nullable|numeric'
        ];
    }
}
