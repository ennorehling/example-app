<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker, MakesJsonApiRequests;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $user = User::factory()->create([
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
        ]);
        $this->actingAs($user);
        $response = $this->jsonApi()->expects('users')->get(route('v1.users.show', ['user' => $user->id]));

        $response->assertJson([
            'data' => [
                'type' => 'users',
                'id' => (string) $user->id,
                'attributes' => [
                    'full_name' => $user->full_name,
                ]
            ],
        ])->assertStatus(200);
    }
}
