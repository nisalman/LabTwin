<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $this->user($request->user()),
            ],
        ];
    }

    /** @return array<string, mixed>|null */
    private function user(?User $user): ?array
    {
        return $user ? [
            'id' => $user->id,
            'name' => $user->fullName(),
            'email' => $user->email,
            'initials' => $user->initials(),
            'photo' => Photo::url(User::PHOTO_DIRECTORY, $user->image),
            'isAdmin' => $user->isAdmin(),
        ] : null;
    }
}
