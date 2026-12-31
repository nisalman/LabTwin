<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Support\Photo;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Personal details, shared by "Your profile" and the user administration. */
class ProfileRequest extends FormRequest
{
    /** The account being edited, or null when a new one is created. */
    protected function subject(): ?User
    {
        return $this->user();
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($this->subject())],
            'position' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter a first name.',
            'lname.required' => 'Enter a last name.',
            'email.required' => 'Enter an email address.',
            'email.email' => 'Enter an email address like name@example.org.',
            'email.unique' => 'Another account already uses this email address.',
            'age.*' => 'Enter the age as a number.',
            'about.max' => 'Keep this under 255 characters.',
            'photo.mimes' => 'Choose a JPG, PNG, GIF or WebP file.',
            'photo.*' => 'Choose a photo smaller than 2 MB.',
        ];
    }

    public function applyTo(User $user): User
    {
        $user->name = $this->validated('name');
        $user->lname = $this->validated('lname');
        $user->email = $this->validated('email');

        // These columns are NOT NULL: an empty field is stored as ''.
        foreach (['position', 'age', 'phone', 'address', 'about'] as $field) {
            $user->setAttribute($field, (string) $this->validated($field));
        }

        if ($photo = $this->file('photo')) {
            $previous = $user->image;
            $user->image = Photo::store(User::PHOTO_DIRECTORY, $photo, $user->fullName());
            Photo::delete(User::PHOTO_DIRECTORY, $previous);
        }

        return $user;
    }
}
