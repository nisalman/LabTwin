<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InstrumentRequest extends FormRequest
{
    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'inventory_number' => ['required', 'string', 'max:255'],
            'digital_resource' => ['required', 'string', 'max:255'],
            'calibration_date' => ['required', 'date'],
            'place_id' => ['required', 'exists:places,id'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter a name.',
            'code.required' => 'Enter the code printed on the label.',
            'inventory_number.required' => 'Enter the inventory number.',
            'digital_resource.required' => 'Enter a link or a file reference.',
            'calibration_date.*' => 'Enter a valid date.',
            'place_id.*' => 'Choose a building, a room and a place.',
            'photo.mimes' => 'Choose a JPG, PNG, GIF or WebP file.',
            'photo.*' => 'Choose a photo smaller than 2 MB.',
        ];
    }
}
