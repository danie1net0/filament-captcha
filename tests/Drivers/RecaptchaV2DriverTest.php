<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\RecaptchaV2Driver;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('returns site key from config', function (): void {
    $driver = new RecaptchaV2Driver(['sitekey' => 'test-site-key']);

    expect($driver->getSiteKey())->toBe('test-site-key');
});

test('returns null when site key is not configured', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->getSiteKey())->toBeNull();
});

test('returns script url', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->getScriptUrl())->toBe('https://www.google.com/recaptcha/api.js?render=explicit');
});

test('returns view name', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->getView())->toBe('filament-captcha::drivers.recaptcha-v2');
});

test('passes verification when secret is not configured', function (): void {
    $driver = new RecaptchaV2Driver([]);

    expect($driver->verify('any-token'))->toBeTrue();
});

test('passes verification when api returns success', function (): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
    ]);

    $driver = new RecaptchaV2Driver(['secret' => 'test-secret']);

    expect($driver->verify('valid-token'))->toBeTrue();
});

test('fails verification when api returns failure', function (): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false]),
    ]);

    $driver = new RecaptchaV2Driver(['secret' => 'test-secret']);

    expect($driver->verify('invalid-token'))->toBeFalse();
});

test('fails verification when http request fails', function (): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response([], 500),
    ]);

    $driver = new RecaptchaV2Driver(['secret' => 'test-secret']);

    expect($driver->verify('any-token'))->toBeFalse();
});

test('uses custom verify url when configured', function (): void {
    Http::fake([
        'custom.verify.url' => Http::response(['success' => true]),
    ]);

    $driver = new RecaptchaV2Driver([
        'secret' => 'test-secret',
        'verify_url' => 'https://custom.verify.url',
    ]);

    expect($driver->verify('valid-token'))->toBeTrue();
});

test('sends the secret, the token and the visitor ip', function (): void {
    Http::fake();

    $driver = new RecaptchaV2Driver(['secret' => 'test-secret']);

    $driver->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://www.google.com/recaptcha/api/siteverify'
        && $request->data() === [
            'secret' => 'test-secret',
            'response' => 'visitor-token',
            'remoteip' => '127.0.0.1',
        ]);
});
