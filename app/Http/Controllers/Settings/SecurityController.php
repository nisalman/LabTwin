<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Fortify;

/** Password and two-factor sign-in. Fortify handles the form submissions. */
class SecurityController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('settings/Security', [
            'twoFactor' => $user->two_factor_confirmed_at !== null,
            'setup' => $this->setup($user),
            // Only sent when the user asks to see them.
            'recoveryCodes' => Inertia::optional(fn () => $user->two_factor_secret ? $user->recoveryCodes() : []),
        ]);
    }

    /** @return array{qr: string, key: string}|null what to scan while setup is unfinished */
    private function setup(User $user): ?array
    {
        if ($user->two_factor_secret === null || $user->two_factor_confirmed_at !== null) {
            return null;
        }

        return [
            'qr' => $user->twoFactorQrCodeSvg(),
            'key' => Fortify::currentEncrypter()->decrypt($user->two_factor_secret),
        ];
    }
}
