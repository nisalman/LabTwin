<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends ProfileRequest
{
    protected function subject(): ?User
    {
        return $this->route('user');
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => [$this->subject() ? 'nullable' : 'required', 'string', Password::default(), 'confirmed'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'role.*' => 'Choose a role.',
            'password.required' => 'Enter a password.',
            'password.confirmed' => 'The two passwords do not match.',
        ];
    }

    public function applyTo(User $user): User
    {
        parent::applyTo($user);

        $user->type = UserRole::from((int) $this->validated('role'));

        if ($this->filled('password')) {
            $user->password = $this->validated('password'); // hashed by the model cast
        }

        return $user;
    }
}
