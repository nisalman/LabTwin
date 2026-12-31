<?php

namespace App\Http\Resources;

use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin User */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->fullName(),
            'initials' => $this->initials(),
            'name' => $this->name,
            'lname' => $this->lname,
            'email' => $this->email,
            'position' => $this->position,
            'age' => $this->age,
            'phone' => $this->phone,
            'address' => $this->address,
            'about' => $this->about,
            'photo' => Photo::url(User::PHOTO_DIRECTORY, $this->image),
            'role' => ['value' => $this->type->value, 'label' => $this->type->name],
        ];
    }
}
