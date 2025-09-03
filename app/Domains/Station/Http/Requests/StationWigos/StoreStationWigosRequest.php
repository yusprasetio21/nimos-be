<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationWigos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStationWigosRequest extends FormRequest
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
        $request = $this->input();

        return [
            'id' => 'nullable|exists:wigos,id',
            'usage_type_id' => 'required|exists:usage_types,id',
            'sequence' => [
                'integer',
                'required',
                Rule::unique('wigos', 'sequence')->where('usage_type_id', $this->input('usage_type_id')),
            ],
        ];
    }
}
