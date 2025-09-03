<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Requests\ParameterText;

use Illuminate\Foundation\Http\FormRequest;

class StoreParameterTextRequest extends FormRequest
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
            'code' => 'required|string',
            'name.*' => 'nullable|unique_translation:parameter_texts,name',
            'tooltip.*' => 'nullable|unique_translation:parameter_texts,tooltip',
            'is_calculated' => 'nullable|boolean',
            'is_visible' => 'nullable|boolean',
            'is_basic' => 'nullable|boolean',
            'is_geophysic' => 'nullable|boolean',
            'classname' => 'nullable|string',
            'column_name' => 'nullable|string',
            'module' => 'nullable|string',
        ];
    }
}
