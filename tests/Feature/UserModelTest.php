<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use WithFaker, RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_full_name(): void
    {
        $user = User::factory()->create([
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
        ]);
        $this->assertEquals($user->first_name . ' ' . $user->last_name, $user->full_name);
    }
}
