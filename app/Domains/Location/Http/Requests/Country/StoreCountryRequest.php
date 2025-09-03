<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Requests\Country;

use Illuminate\Foundation\Http\FormRequest;

class StoreCountryRequest extends FormRequest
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
            'iso' => 'string|required|max:2|unique:countries,iso',
            'name' => 'string|required|max:255',
            'nicename' => 'string|required|max:255',
            'nicename_id' => 'nullable|max:255',
            'iso3' => 'string|required|max:3|unique:countries,iso3',
            'numcode' => 'integer|required',
            'phonecode' => 'integer|required',
        ];
    }
}
