<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationWigos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStationWigosBulkStoreRequest extends FormRequest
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
            '*.station_id' => 'required|exists:stations,id',
            '*.wigos.id' => 'nullable|integer|exists:wigos,id',
            '*.wigos.usage_type_id' => 'required|exists:usage_types,id',
            '*.wigos.sequence' => [
                'integer',
                Rule::unique('wigos', 'sequence')->where('usage_type_id', $this->input('*.wigos.usage_type_id')),
            ],
        ];
    }
}
