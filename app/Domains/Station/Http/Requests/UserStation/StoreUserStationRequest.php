<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\UserStation;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserStationRequest extends FormRequest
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
            'stations' => 'nullable|array',
        ];
    }
}
