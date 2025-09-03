<?php

declare(strict_types=1);

namespace App\Domains\Location\Http\Requests\PostalCode;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostalCodeRequest extends FormRequest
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
            'postal_code' => 'string|required|max:6',
            'village_id' => 'required|exists:villages,id',
        ];
    }
}
