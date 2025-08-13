<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;


    /**
     * A basic test example.
     */
    public function test_primo_test_laravel(): void
    {
        $this->withoutExceptionHandling();

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/about');

        $response->assertStatus(200);
    }
}
