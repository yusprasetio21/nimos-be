<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class StoreUserRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'category' => ['nullable', 'integer'],
            'organization_id' => ['nullable', 'integer'],
            'email_organization' => ['nullable', 'string', 'email', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,png'],
            'role_id' => 'nullable|array',
            'is_active' => 'required|digits_between:0,2',
        ];
    }
}
