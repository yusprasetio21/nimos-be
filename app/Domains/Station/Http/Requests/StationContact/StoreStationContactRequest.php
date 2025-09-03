<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationContact;

use Illuminate\Foundation\Http\FormRequest;

class StoreStationContactRequest extends FormRequest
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
            'contacts.*.user_id' => 'required|exists:users,id',
            'contacts.*.station_roles' => 'nullable|string',
        ];
    }
}
