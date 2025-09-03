<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationPhotoGallery;

use App\Support\Facades\ValidationHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreStationPhotoGalleryRequest extends FormRequest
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
            'photo_gallery.*.photo' => 'sometimes|required|max:2048|image',
            'photo_gallery.*.caption' => 'sometimes|required|string',
            'photo_gallery.*.date_taken' => 'sometimes|required|date_format:Y-m-d',
            'photo_gallery.*.direction_of_view_id' => 'sometimes|required|exists:direction_of_views,id',
            'photo_gallery.*.angle_of_view_id' => 'sometimes|required|exists:angle_of_views,id',
            'photo_gallery.*.owner' => 'sometimes|required|string',
            'photo_gallery.*.is_entitled' => 'nullable|boolean',
            'photo_gallery.*.is_agreed' => 'nullable|boolean',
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
            array_key_exists('photo_gallery', $this->request->all()) &&
            ! empty($this->input('photo_gallery'))
        ) {
            $this->merge([
                'photo_gallery' => ValidationHelper::parseRequest($this->input('photo_gallery')),
            ]);
        }
    }
}
