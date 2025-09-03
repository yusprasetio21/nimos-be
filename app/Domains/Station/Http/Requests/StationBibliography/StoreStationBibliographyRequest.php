<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationBibliography;

use App\Support\Facades\ValidationHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreStationBibliographyRequest extends FormRequest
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
            'bibliographies.*.id' => 'nullable|exists:bibliographies,id',
            'bibliographies.*.bibtex' => 'required|string',
            'bibliographies.*.author' => 'nullable|string',
            'bibliographies.*.year' => 'nullable|string',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if (
            array_key_exists('bibliographies', $this->request->all()) &&
            ! empty($this->input('bibliographies'))
        ) {
            $this->merge([
                'bibliographies' => ValidationHelper::parseRequest($this->input('bibliographies')),
            ]);
        }
    }
}
