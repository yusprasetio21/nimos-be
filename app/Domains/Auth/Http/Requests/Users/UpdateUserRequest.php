<?php

declare(strict_types=1);

namespace App\Domains\Auth\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        /** @var \App\Domains\Auth\Models\User\User $user */
        $user = $this->route('user');

        return [
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', Rule::unique('users', 'email')->ignore($user->id)],
            'category' => ['nullable', 'integer'],
            'organization_id' => ['nullable', 'integer'],
            'email_organization' => ['nullable', 'string', 'email', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,png'],
            'is_active' => 'sometimes|required|digits_between:0,2',
            'role_id' => 'nullable|array',
        ];
    }
}
