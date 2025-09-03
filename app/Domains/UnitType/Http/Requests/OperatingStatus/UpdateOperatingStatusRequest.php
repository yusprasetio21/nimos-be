<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Requests\OperatingStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOperatingStatusRequest extends FormRequest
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
            'description.*' => 'nullable|unique_translation:operating_statuses,description,id',
        ];
    }
}
