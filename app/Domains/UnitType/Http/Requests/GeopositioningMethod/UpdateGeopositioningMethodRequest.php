<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Requests\GeopositioningMethod;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeopositioningMethodRequest extends FormRequest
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
            'notation' => 'string|required',
            'name.*' => 'required|unique_translation:geopositioning_methods,name,id',
            'description.*' => 'nullable|unique_translation:geopositioning_methods,description,id',
        ];
    }
}
