<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('settings/Profile', ['user' => new UserResource($request->user())]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $request->applyTo($request->user())->save();
        $this->toast('Profile saved.');

        return back();
    }
}
