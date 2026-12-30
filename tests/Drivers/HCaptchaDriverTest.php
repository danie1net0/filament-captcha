<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\HCaptchaDriver;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('returns script url', function (): void {
    $driver = new HCaptchaDriver([]);

    expect($driver->getScriptUrl())->toBe('https://js.hcaptcha.com/1/api.js?render=explicit');
});

test('returns view name', function (): void {
    $driver = new HCaptchaDriver([]);

    expect($driver->getView())->toBe('filament-captcha::drivers.hcaptcha');
});

test('verifies the token at the provider endpoint', function (): void {
    Http::fake();

    $driver = new HCaptchaDriver(['secret' => 'test-secret']);

    $driver->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://hcaptcha.com/siteverify');
});
