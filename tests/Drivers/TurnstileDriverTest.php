<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\TurnstileDriver;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('returns script url', function (): void {
    $driver = new TurnstileDriver([]);

    expect($driver->getScriptUrl())->toBe('https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit');
});

test('returns view name', function (): void {
    $driver = new TurnstileDriver([]);

    expect($driver->getView())->toBe('filament-captcha::drivers.turnstile');
});

test('verifies the token at the provider endpoint', function (): void {
    Http::fake();

    $driver = new TurnstileDriver(['secret' => 'test-secret']);

    $driver->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
});
