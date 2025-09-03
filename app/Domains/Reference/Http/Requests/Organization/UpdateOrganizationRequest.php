<?php

declare(strict_types=1);

namespace App\Domains\Reference\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganizationRequest extends FormRequest
{
    /**
     * Indicates whether validation should stop after the first rule failure.
     *
     * @var bool
     */
    protected $stopOnFirstFailure = true;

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
        /** @var \App\Domains\Reference\Models\Organization\Organization $organization */
        $organization = $this->route('organization');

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
