<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\RecaptchaV2Driver;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('returns script url', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->getScriptUrl())->toBe('https://www.google.com/recaptcha/api.js?render=explicit');
});

test('returns view name', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->getView())->toBe('filament-captcha::drivers.recaptcha-v2');
});

test('verifies the token at the provider endpoint', function (): void {
    Http::fake();

    $driver = new RecaptchaV2Driver(['secret' => 'test-secret']);

    $driver->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://www.google.com/recaptcha/api/siteverify');
});
