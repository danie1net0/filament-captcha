<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\FilamentCaptchaServiceProvider;
use Illuminate\Support\ServiceProvider;

test('publishes files that exist', function (string $tag): void {
    $paths = ServiceProvider::pathsToPublish(FilamentCaptchaServiceProvider::class, $tag);

    expect($paths)->toHaveCount(1)
        ->and(file_exists(array_key_first($paths)))->toBeTrue();
})->with([
    'filament-captcha-config',
    'filament-captcha-views',
    'filament-captcha-translations',
]);

test('registers the package config', function (): void {
    expect(config('captcha.turnstile'))->toHaveKeys(['sitekey', 'secret', 'verify_url']);
});

test('registers the package views', function (): void {
    expect(view()->exists('filament-captcha::forms.components.captcha'))->toBeTrue();
});

test('registers the package translations', function (): void {
    expect(__('filament-captcha::messages.required', locale: 'en'))->toBe('Please complete the captcha.');
});
