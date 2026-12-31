<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('users/Index', [
            'users' => UserResource::collection(User::orderBy('name')->orderBy('lname')->get()),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('users/Form', [
            'user' => null,
            'roles' => UserRole::options(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = $request->applyTo(new User);
        $user->save();
        $this->toast("{$user->fullName()} added.");

        return to_route('users.index');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('users/Form', [
            'user' => new UserResource($user),
            'roles' => UserRole::options(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $request->applyTo($user);

        if ($user->is($request->user()) && ! $user->isAdmin()) {
            $this->toast('You cannot remove your own admin role. Ask another admin.', 'error');

            return back();
        }

        $user->save();
        $this->toast('Changes saved.');

        return to_route('users.index');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            $this->toast('You cannot delete your own account here.', 'error');

            return back();
        }

        $user->delete();
        Photo::delete(User::PHOTO_DIRECTORY, $user->image);
        $this->toast("{$user->fullName()} deleted.");

        return to_route('users.index');
    }
}
