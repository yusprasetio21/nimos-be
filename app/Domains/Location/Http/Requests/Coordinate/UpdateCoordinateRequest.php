<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Requests\Coordinate;

use Illuminate\Foundation\Http\FormRequest;
use MStaack\LaravelPostgis\Geometries\Point;

class UpdateCoordinateRequest extends FormRequest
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
            'geo_location' => 'nullable|exc|regex:/^[-]?((([0-8]?[0-9])(\.(\d{1,8}))?)|(90(\.0+)?)),\s?[-]?((((1[0-7][0-9])|([0-9]?[0-9]))(\.(\d{1,8}))?)|180(\.0+)?)$/',
            'elevation' => 'nullable|numeric|between:0,9999.99',
            'geopositioning_method_id' => 'nullable|exists:geopositioning_methods,id',
            'from' => 'nullable|datetime',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'geo_location' => new Point(
                $this->input('geo_location.lat'),
                $this->input('geo_location.lng'),
            ),
        ]);
    }
}
