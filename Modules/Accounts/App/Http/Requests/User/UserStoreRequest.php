<?php

namespace Modules\Accounts\App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
            'email' => 'required|max:255|email',
            'phone' => 'required|max:255|min:12',
            'email_verified_at' => 'required',
            'password' => 'required|max:255|confirmed|min:6',
            'role_id' => 'required|exists:roles,id'
        ];
    }
}
