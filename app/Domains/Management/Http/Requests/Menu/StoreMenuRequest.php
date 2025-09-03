<?php

declare(strict_types=1);

namespace App\Domains\Management\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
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
            'label.*' => 'required|unique_translation:menus,label',
            'icon' => 'array|required',
            'url' => 'nullable|string',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'integer|default:0',
            'is_active' => 'boolean|default:false',
        ];
    }
}
