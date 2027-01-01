<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia as Assert;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_too_many_sign_in_attempts_show_an_error_page(): void
    {
        foreach (range(1, 5) as $ignored) {
            $this->post('/login', ['email' => 'nobody@example.org', 'password' => 'wrong']);
        }

        // Each real request starts without the props shared by the one before.
        Inertia::flushShared();

        $this->post('/login', ['email' => 'nobody@example.org', 'password' => 'wrong'])
            ->assertTooManyRequests()
            ->assertInertia(fn (Assert $page) => $page->component('Error')->where('status', 429)->where('auth.user', null));
    }

    public function test_sign_in_and_out(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_registration_creates_an_ordinary_user(): void
    {
        $this->post('/register', [
            'name' => 'Christina', 'lname' => 'Vogel', 'email' => 'christina@example.org',
            'password' => 'long-enough', 'password_confirmation' => 'long-enough',
            'type' => UserRole::Admin->value, 'role' => UserRole::Admin->value,
        ])->assertRedirect('/dashboard');

        $this->assertSame(UserRole::User, User::sole()->type);
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user) {
            $this->get("/reset-password/{$mail->token}?email={$user->email}")->assertOk();
            $this->post('/reset-password', [
                'token' => $mail->token, 'email' => $user->email,
                'password' => 'brand-new-one', 'password_confirmation' => 'brand-new-one',
            ])->assertSessionHasNoErrors();

            return true;
        });

        $this->assertTrue(Hash::check('brand-new-one', $user->fresh()->password));
    }

    public function test_changing_the_password_needs_the_current_one(): void
    {
        $user = $this->actingAsMember();
        $new = ['password' => 'brand-new-one', 'password_confirmation' => 'brand-new-one'];

        $this->put('/user/password', ['current_password' => 'wrong'] + $new)->assertSessionHasErrors('current_password');
        $this->put('/user/password', ['current_password' => 'password'] + $new)->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('brand-new-one', $user->fresh()->password));
    }

    public function test_two_step_sign_in(): void
    {
        $user = $this->actingAsMember();

        $this->get('/settings/security')->assertRedirect('/user/confirm-password');
        $this->post('/user/confirm-password', ['password' => 'password']);
        $this->post('/user/two-factor-authentication');

        $key = '';
        $this->get('/settings/security')->assertInertia(function (Assert $view) use (&$key) {
            $view->where('twoFactor', false)->has('setup.qr')->missing('recoveryCodes');
            $key = $view->toArray()['props']['setup']['key'];
        });

        $this->post('/user/confirmed-two-factor-authentication', ['code' => (new Google2FA)->getCurrentOtp($key)])
            ->assertSessionHasNoErrors();
        $this->get('/settings/security')->assertInertia(fn (Assert $view) => $view->where('twoFactor', true)->where('setup', null));

        $this->post('/logout');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/two-factor-challenge');
        $this->assertGuest();

        $this->get('/two-factor-challenge')->assertOk();
        $this->post('/two-factor-challenge', ['recovery_code' => $user->fresh()->recoveryCodes()[0]])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
