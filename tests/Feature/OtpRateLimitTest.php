<?php

use App\Models\Country;
use App\Models\OtpSendLog;
use App\Models\User;
use App\Services\SmsService;

use function Pest\Laravel\mock;

beforeEach(function () {
    // Create a test user
    $this->user = User::factory()->create();

    // Create an active country for testing
    $this->country = Country::create([
        'name' => 'Estonia',
        'country_code' => '372',
        'is_active' => true,
    ]);

    // Mock the SMS service to prevent actual SMS sending
    $this->mock(SmsService::class, function ($mock) {
        $mock->shouldReceive('sendVerificationCode')
            ->andReturn(['success' => true]);
    });
});

test('user can send OTP code successfully', function () {
    $response = $this->withoutMiddleware()
        ->actingAs($this->user)
        ->postJson(route('verification.phone.send-code'), [
            'phoneNumber' => '12345678',
            'countryCode' => '372',
        ]);

    $response->assertSuccessful();
    $response->assertJson(['message' => 'Verification code sent successfully']);

    // Verify the OTP send was logged
    expect(OtpSendLog::where('user_id', $this->user->id)->count())->toBe(1);
});

test('user can send up to 3 OTP codes per day', function () {
    // Send 3 OTP codes
    for ($i = 0; $i < 3; $i++) {
        $response = $this->withoutMiddleware()
            ->actingAs($this->user)
            ->postJson(route('verification.phone.send-code'), [
                'phoneNumber' => '12345678',
                'countryCode' => '372',
            ]);

        $response->assertSuccessful();
    }

    // Verify 3 OTPs were logged
    expect(OtpSendLog::where('user_id', $this->user->id)->count())->toBe(3);
});

test('user cannot send more than 3 OTP codes per day', function () {
    // Send 3 OTP codes first
    for ($i = 0; $i < 3; $i++) {
        $this->withoutMiddleware()
            ->actingAs($this->user)
            ->postJson(route('verification.phone.send-code'), [
                'phoneNumber' => '12345678',
                'countryCode' => '372',
            ]);
    }

    // Try to send the 4th OTP
    $response = $this->withoutMiddleware()
        ->actingAs($this->user)
        ->postJson(route('verification.phone.send-code'), [
            'phoneNumber' => '12345678',
            'countryCode' => '372',
        ]);

    $response->assertStatus(429);
    $response->assertJson([
        'errors' => [
            'phoneNumber' => ['You have reached the maximum number of verification codes (3) for today. Please try again tomorrow.'],
        ],
    ]);

    // Verify only 3 OTPs were logged (4th wasn't created)
    expect(OtpSendLog::where('user_id', $this->user->id)->count())->toBe(3);
});

test('OTP send logs record correct information', function () {
    $this->withoutMiddleware()
        ->actingAs($this->user)
        ->postJson(route('verification.phone.send-code'), [
            'phoneNumber' => '12345678',
            'countryCode' => '372',
        ]);

    $log = OtpSendLog::where('user_id', $this->user->id)->first();

    expect($log)->not->toBeNull();
    expect($log->user_id)->toBe($this->user->id);
    expect($log->phone_number)->toBe('12345678');
    expect($log->country_code)->toBe('372');
    expect($log->ip_address)->not->toBeNull();
    expect($log->sent_at)->not->toBeNull();
});

test('rate limit resets after a day', function () {
    // Send 3 OTP codes
    for ($i = 0; $i < 3; $i++) {
        $this->withoutMiddleware()
            ->actingAs($this->user)
            ->postJson(route('verification.phone.send-code'), [
                'phoneNumber' => '12345678',
                'countryCode' => '372',
            ]);
    }

    // Manually update the sent_at timestamp to yesterday
    OtpSendLog::where('user_id', $this->user->id)
        ->update(['sent_at' => now()->subDay()]);

    // Now the user should be able to send OTP again
    $response = $this->withoutMiddleware()
        ->actingAs($this->user)
        ->postJson(route('verification.phone.send-code'), [
            'phoneNumber' => '12345678',
            'countryCode' => '372',
        ]);

    $response->assertSuccessful();

    // Verify we now have 4 logs total, but only 1 from today
    expect(OtpSendLog::where('user_id', $this->user->id)->count())->toBe(4);
    expect(OtpSendLog::where('user_id', $this->user->id)->whereDate('sent_at', today())->count())->toBe(1);
});
