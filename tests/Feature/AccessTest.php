<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_need_no_account(): void
    {
        $instrument = $this->instrument();

        foreach (['/login', '/register', '/forgot-password', '/instruments', '/imprint', "/instruments/{$instrument->id}", "/instruments/{$instrument->id}/labels"] as $page) {
            $this->get($page)->assertOk();
        }

        $this->get('/')->assertRedirect('/instruments');
    }

    #[DataProvider('memberPages')]
    public function test_member_pages_need_a_login(string $page): void
    {
        $this->get($page)->assertRedirect('/login');

        $this->actingAsMember();
        $this->get($page)->assertOk();
    }

    /** @return list<array{string}> */
    public static function memberPages(): array
    {
        return [['/dashboard'], ['/locations'], ['/instruments/create'], ['/settings/profile'], ['/settings/appearance']];
    }

    #[DataProvider('adminPages')]
    public function test_admin_pages_are_closed_to_members(string $page): void
    {
        $this->get($page)->assertRedirect('/login');

        $this->actingAsMember();
        $this->get($page)->assertForbidden()
            ->assertInertia(fn (Assert $view) => $view->component('Error')->where('status', 403));

        $this->actingAsAdmin();
        $this->get($page)->assertOk();
    }

    /** @return list<array{string}> */
    public static function adminPages(): array
    {
        return [['/users'], ['/users/create'], ['/settings/imprint'], ['/settings/backups']];
    }

    public function test_guests_cannot_change_records(): void
    {
        $instrument = $this->instrument();

        $this->delete("/instruments/{$instrument->id}")->assertRedirect('/login');
        $this->put('/settings/imprint', ['html' => 'x'])->assertRedirect('/login');
        $this->post('/buildings', ['name' => 'x'])->assertRedirect('/login');

        $this->assertModelExists($instrument);
    }

    public function test_addresses_from_before_the_redesign_still_work(): void
    {
        $instrument = $this->instrument();

        $this->get('/home')->assertRedirect('/dashboard');
        $this->get('/find?q=amm')->assertRedirect('/instruments?q=amm');
        $this->get("/find/{$instrument->id}")->assertRedirect("/instruments/{$instrument->id}");
        $this->get('/building')->assertRedirect('/locations');
    }

    public function test_unknown_address_shows_the_error_page(): void
    {
        foreach (['/nothing-here', '/instruments/999'] as $page) {
            $this->get($page)->assertNotFound()
                ->assertInertia(fn (Assert $view) => $view->component('Error')->where('status', 404));
        }
    }

    public function test_make_admin_command(): void
    {
        $user = User::factory()->create(['email' => 'someone@example.org']);

        $this->artisan('user:make-admin someone@example.org')->assertSuccessful();
        $this->artisan('user:make-admin nobody@example.org')->assertFailed();

        $this->assertTrue($user->fresh()->isAdmin());
    }
}
