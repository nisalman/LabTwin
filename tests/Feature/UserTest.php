<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function details(User $user): array
    {
        return $user->only(['name', 'lname', 'email', 'position', 'age']) + ['role' => $user->type->value];
    }

    public function test_an_admin_adds_and_edits_users(): void
    {
        $this->actingAsAdmin();

        $this->post('/users', [
            'name' => 'Michael', 'lname' => 'Braun', 'email' => 'michael@example.org', 'role' => 2,
            'password' => 'long-enough', 'password_confirmation' => 'long-enough',
        ])->assertRedirect('/users');

        $user = User::firstWhere('email', 'michael@example.org');
        $this->assertSame(UserRole::Manager, $user->type);
        $this->assertTrue(Hash::check('long-enough', $user->password));

        $this->get("/users/{$user->id}/edit")
            ->assertInertia(fn (Assert $view) => $view->where('user.role.value', 2)->missing('user.password'));

        $this->put("/users/{$user->id}", ['position' => 'Engineer'] + $this->details($user));
        $this->assertSame('Engineer', $user->fresh()->position);
        $this->assertTrue(Hash::check('long-enough', $user->fresh()->password), 'An empty password keeps the current one.');
    }

    public function test_mismatched_passwords_and_taken_addresses_are_rejected(): void
    {
        $admin = $this->actingAsAdmin();
        $user = User::factory()->create();

        $this->put("/users/{$user->id}", [
            'email' => $admin->email, 'password' => 'brand-new-one', 'password_confirmation' => 'different',
        ] + $this->details($user))->assertSessionHasErrors(['email', 'password']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_admins_cannot_lock_themselves_out(): void
    {
        $admin = $this->actingAsAdmin();

        $this->put("/users/{$admin->id}", ['role' => 0] + $this->details($admin))->assertInertiaFlash('toast.kind', 'error');
        $this->delete("/users/{$admin->id}")->assertInertiaFlash('toast.kind', 'error');

        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_deleting_a_user_whose_photo_is_missing(): void
    {
        $this->actingAsAdmin();
        $user = User::factory()->create(['image' => 'not-on-disk.png']);

        $this->delete("/users/{$user->id}")->assertRedirect('/users');

        $this->assertModelMissing($user);
    }

    public function test_members_edit_their_own_profile_but_not_their_role(): void
    {
        $user = $this->actingAsMember();

        $this->put('/settings/profile', ['name' => 'Anna', 'about' => '', 'role' => 1, 'type' => 1] + $this->details($user))
            ->assertSessionHasNoErrors();

        $this->assertSame('Anna', $user->fresh()->name);
        $this->assertSame(UserRole::User, $user->fresh()->type);
    }
}
