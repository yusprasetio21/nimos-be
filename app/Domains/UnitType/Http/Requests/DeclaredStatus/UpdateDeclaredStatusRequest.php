<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Http\Requests\DeclaredStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeclaredStatusRequest extends FormRequest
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
            'name.*' => 'required|unique_translation:decl_status_types,name,id',
            'description.*' => 'nullable|unique_translation:decl_status_types,description,id',
        ];
    }
}
