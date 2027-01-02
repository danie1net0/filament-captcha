<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Rules\Captcha;
use Illuminate\Support\Facades\Http;

test('fails when value is empty', function (): void {
    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', '', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

test('fails when value is not a string', function (): void {
    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', null, function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

test('passes when site key is not configured', function (): void {
    config()->set('captcha.hcaptcha.sitekey');

    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', '', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

test('passes when secret is not configured', function (): void {
    config()->set('captcha.hcaptcha.secret');

    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', 'valid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

test('passes when verification is successful', function (): void {
    Http::fake([
        'hcaptcha.com/siteverify' => Http::response(['success' => true]),
    ]);

    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', 'valid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

test('fails when verification fails', function (): void {
    Http::fake([
        'hcaptcha.com/siteverify' => Http::response(['success' => false]),
    ]);

    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', 'invalid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

test('fails when http response is not successful', function (): void {
    Http::fake([
        'hcaptcha.com/siteverify' => Http::response([], 500),
    ]);

    $rule = new Captcha();
    $failed = false;

    $rule->validate('captcha', 'valid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeTrue();
});

test('works with recaptcha v2 driver', function (): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
    ]);

    config()->set('captcha.recaptcha_v2.secret', 'test-secret');

    $rule = new Captcha('recaptcha_v2');
    $failed = false;

    $rule->validate('captcha', 'valid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

test('works with turnstile driver', function (): void {
    Http::fake([
        'challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
    ]);

    config()->set('captcha.turnstile.secret', 'test-secret');

    $rule = new Captcha('turnstile');
    $failed = false;

    $rule->validate('captcha', 'valid-token', function () use (&$failed): void {
        $failed = true;
    });

    expect($failed)->toBeFalse();
});

test('asks for the captcha instead of verifying an empty value', function (): void {
    Http::fake();

    $message = null;

    (new Captcha())->validate('captcha', '', function (string $failure) use (&$message): void {
        $message = $failure;
    });

    expect($message)->toBe('Please complete the captcha.');

    Http::assertNothingSent();
});

test('runs the callback after verifying the token, approved or not', function (bool $approved): void {
    Http::fake([
        'hcaptcha.com/siteverify' => Http::response(['success' => $approved]),
    ]);

    $verifiedTokens = null;

    $rule = new Captcha(afterVerification: function () use (&$verifiedTokens): void {
        $verifiedTokens = Http::recorded()->count();
    });

    $rule->validate('captcha', 'any-token', fn (): null => null);

    expect($verifiedTokens)->toBe(1);
})->with([true, false]);

test('does not run the callback when there is no token to verify', function (): void {
    $wasCalled = false;

    $rule = new Captcha(afterVerification: function () use (&$wasCalled): void {
        $wasCalled = true;
    });

    $rule->validate('captcha', '', fn (): null => null);

    expect($wasCalled)->toBeFalse();
});
