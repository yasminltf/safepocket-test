<?php

namespace Tests\Feature\Auth;

use App\Services\BrevoMailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Mockery;
use Tests\TestCase;

class SignUpTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_screen_can_be_rendered()
    {
        $response = $this->get('/signup');

        $response->assertStatus(200);
    }

    public function test_new_users_can_request_signup()
    {
        $brevoMock = Mockery::mock(BrevoMailService::class);
        $brevoMock->shouldReceive('sendVerificationEmail')
            ->once()
            ->andReturn(['success' => true]);

        $this->app->instance(BrevoMailService::class, $brevoMock);

        $response = $this->post('/signup', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'accept_terms' => true,
        ]);

        $response->assertSessionHas('status', 'verification-link-sent');
        $this->assertDatabaseMissing('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_verification_link_redirects_to_complete_signup()
    {
        // Create a token and store signup data in cache
        $token = 'test-token-123';
        Cache::put("signup_{$token}", [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
        ], now()->addHour());

        // Generate a signed URL
        $url = URL::temporarySignedRoute(
            'signup.verify',
            now()->addMinutes(30),
            ['token' => $token]
        );

        // Visit the URL
        $response = $this->get($url);

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Auth/CompleteSignUp')
            ->has('email')
            ->has('token')
        );
    }

    public function test_users_can_complete_signup()
    {
        // Create a token and store signup data in cache
        $token = 'test-token-123';
        Cache::put("signup_{$token}", [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
        ], now()->addHour());

        $response = $this->post('/signup/complete', [
            'username' => 'testuser',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'token' => $token,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'username' => 'testuser',
        ]);
        $this->assertFalse(Cache::has("signup_{$token}"));
    }
} 