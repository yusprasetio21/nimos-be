<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationDocument;

use App\Support\Facades\ValidationHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreStationDocumentRequest extends FormRequest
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
            'documents.*.id' => 'nullable|exists:media,id',
            'documents.*.document' => 'sometimes|required|file|max:4096',
            'documents.*.title' => 'nullable|string',
            'documents.*.author' => 'nullable|string',
            'documents.*.date' => 'nullable|date',
            'documents.*.description' => 'nullable|string',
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
            array_key_exists('documents', $this->request->all()) &&
            ! empty($this->input('documents'))
        ) {
            $this->merge([
                'documents' => ValidationHelper::parseRequest($this->input('documents')),
            ]);
        }
    }
}
