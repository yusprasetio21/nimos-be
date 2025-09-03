<?php

declare(strict_types=1);

namespace App\Domains\Reference\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrganizationRequest extends FormRequest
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
            'long_name' => 'string|required',
            'short_name' => 'string|nullable',
            'url' => 'string|nullable',
            'category' => 'required|digits_between:1,5',
            'is_active' => 'required|digits_between:0,2',
            'country_id' => 'required|digits_between:1,200',
            'is_oscar' => 'required',
        ];
    }
}
