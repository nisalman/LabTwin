<?php

namespace Tests;

use App\Models\Instrument;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function actingAsMember(): User
    {
        $this->actingAs($user = User::factory()->create()->refresh());

        return $user;
    }

    protected function actingAsAdmin(): User
    {
        $this->actingAs($user = User::factory()->admin()->create()->refresh());

        return $user;
    }

    /** @param array<string, mixed> $attributes */
    protected function instrument(array $attributes = []): Instrument
    {
        return Instrument::factory()->create($attributes);
    }
}
