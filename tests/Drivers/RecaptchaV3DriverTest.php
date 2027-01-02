<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\RecaptchaV3Driver;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

test('returns script url with site key', function (): void {
    $driver = new RecaptchaV3Driver(['sitekey' => 'test-site-key']);

    expect($driver->getScriptUrl())->toBe('https://www.google.com/recaptcha/api.js?render=test-site-key');
});

test('returns view name', function (): void {
    $driver = new RecaptchaV3Driver([]);

    expect($driver->getView())->toBe('filament-captcha::drivers.recaptcha-v3');
});

test('verifies the token at the provider endpoint', function (): void {
    Http::fake();

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret']);

    $driver->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://www.google.com/recaptcha/api/siteverify');
});

test('fails verification when the response is not both successful and approved', function (bool $success, int $status): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => $success, 'score' => 0.9, 'action' => 'submit'], $status),
    ]);

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret']);

    expect($driver->verify('any-token'))->toBeFalse();
})->with([
    'rejected token' => [false, 200],
    'server error' => [true, 500],
]);

test('compares the score with the minimum', function (float $score, array $config, bool $expected): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'score' => $score, 'action' => 'submit']),
    ]);

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret', ...$config]);

    expect($driver->verify('any-token'))->toBe($expected);
})->with([
    'equal to the default minimum' => [0.5, [], true],
    'below the default minimum' => [0.4, [], false],
    'equal to a custom minimum' => [0.7, ['score' => 0.7], true],
    'below a custom minimum' => [0.6, ['score' => 0.7], false],
    'below a minimum read from the environment' => [0.6, ['score' => '0.7'], false],
]);

test('uses the default minimum when the configured one is not a number', function (mixed $minimumScore, float $score, bool $expected): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'score' => $score, 'action' => 'submit']),
    ]);

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret', 'score' => $minimumScore]);

    expect($driver->verify('any-token'))->toBe($expected);
})->with([
    'empty' => [''],
    'null' => [null],
    'decimal comma' => ['0,7'],
])->with([
    'equal to the default' => [0.5, true],
    'below the default' => [0.4, false],
]);

test('treats a missing score as zero', function (float $minimumScore, bool $expected): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'action' => 'submit']),
    ]);

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret', 'score' => $minimumScore]);

    expect($driver->verify('any-token'))->toBe($expected);
})->with([
    'minimum of zero' => [0.0, true],
    'minimum above zero' => [0.5, false],
]);

test('returns the action', function (array $config, string $expected): void {
    expect((new RecaptchaV3Driver($config))->getAction())->toBe($expected);
})->with([
    'not configured' => [[], 'submit'],
    'empty' => [['action' => ''], 'submit'],
    'configured' => [['action' => 'login'], 'login'],
]);

test('approves only a token issued for its action', function (array $body, bool $expected): void {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'score' => 0.9, ...$body]),
    ]);

    $driver = new RecaptchaV3Driver(['secret' => 'test-secret', 'action' => 'login']);

    expect($driver->verify('any-token'))->toBe($expected);
})->with([
    'same action' => [['action' => 'login'], true],
    'another action' => [['action' => 'submit'], false],
    'no action' => [[], false],
]);
