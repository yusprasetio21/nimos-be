<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Requests\City;

use Illuminate\Foundation\Http\FormRequest;

class StoreCityRequest extends FormRequest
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
            'name' => 'string|required',
            'province_id' => 'required|exists:provinces,id',
            'is_regency' => 'required|enum_value:App\Domains\Location\Enums\CityType',
        ];
    }
}
