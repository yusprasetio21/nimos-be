<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Requests\Country;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCountryRequest extends FormRequest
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
            'iso' => 'string|nullable|max:2',
            'name' => 'string|nullable|max:255',
            'nicename' => 'string|nullable|max:255',
            'nicename_id' => 'nullable|max:255',
            'iso3' => 'string|nullable|max:3',
            'numcode' => 'integer|nullable',
            'phonecode' => 'integer|nullable',
        ];
    }
}
