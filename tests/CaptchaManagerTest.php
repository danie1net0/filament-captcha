<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\CaptchaManager;
use Ddr\FilamentCaptcha\Drivers\{CaptchaDriver, FakeDriver, HCaptchaDriver, RecaptchaV2Driver, RecaptchaV3Driver, TurnstileDriver};

test('returns default driver when no name is provided', function (): void {
    config()->set('captcha.driver', 'hcaptcha');

    $manager = new CaptchaManager();

    expect($manager->driver())->toBeInstanceOf(HCaptchaDriver::class);
});

test('returns hcaptcha driver', function (): void {
    $manager = new CaptchaManager();

    expect($manager->driver('hcaptcha'))->toBeInstanceOf(HCaptchaDriver::class);
});

test('returns recaptcha v2 driver', function (): void {
    $manager = new CaptchaManager();

    expect($manager->driver('recaptcha_v2'))->toBeInstanceOf(RecaptchaV2Driver::class);
});

test('returns recaptcha v3 driver', function (): void {
    $manager = new CaptchaManager();

    expect($manager->driver('recaptcha_v3'))->toBeInstanceOf(RecaptchaV3Driver::class);
});

test('returns turnstile driver', function (): void {
    $manager = new CaptchaManager();

    expect($manager->driver('turnstile'))->toBeInstanceOf(TurnstileDriver::class);
});

test('caches driver instances', function (): void {
    $manager = new CaptchaManager();

    $driver1 = $manager->driver('hcaptcha');
    $driver2 = $manager->driver('hcaptcha');

    expect($driver1)->toBe($driver2);
});

test('is shared by the container', function (): void {
    expect(resolve(CaptchaManager::class))->toBe(resolve(CaptchaManager::class));
});

test('throws exception for unsupported driver', function (): void {
    $manager = new CaptchaManager();

    $manager->driver('invalid-driver');
})->throws(InvalidArgumentException::class, 'Driver [invalid-driver] is not supported.');

test('creates a registered driver with its own settings', function (): void {
    config()->set('captcha.custom', ['sitekey' => 'custom-site-key']);

    $manager = new CaptchaManager();

    $manager->extend('custom', fn (array $config): CaptchaDriver => new TurnstileDriver($config));

    expect($manager->driver('custom'))
        ->toBeInstanceOf(TurnstileDriver::class)
        ->getSiteKey()->toBe('custom-site-key');
});

test('uses a registered driver as the default', function (): void {
    config()->set('captcha.driver', 'custom');

    $driver = new TurnstileDriver([]);

    $manager = (new CaptchaManager())->extend('custom', fn (): CaptchaDriver => $driver);

    expect($manager->driver())->toBe($driver);
});

test('replaces a built-in driver, even after it was created', function (): void {
    $manager = new CaptchaManager();

    $manager->driver('hcaptcha');

    $manager->extend('hcaptcha', fn (array $config): CaptchaDriver => new TurnstileDriver($config));

    expect($manager->driver('hcaptcha'))->toBeInstanceOf(TurnstileDriver::class);
});

test('replaces every driver with the fake one', function (?string $name): void {
    $manager = (new CaptchaManager())->extend('custom', fn (): CaptchaDriver => new TurnstileDriver([]));

    $manager->driver('hcaptcha');

    expect($manager->fake()->driver($name))->toBeInstanceOf(FakeDriver::class);
})->with([null, 'hcaptcha', 'custom']);

test('fakes an approval or a rejection', function (): void {
    $manager = new CaptchaManager();

    expect($manager->fake()->driver()->verify('any-token'))->toBeTrue()
        ->and($manager->fake(approves: false)->driver()->verify('any-token'))->toBeFalse();
});
