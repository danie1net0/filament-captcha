<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\SiteVerifyDriver;
use Illuminate\Http\Client\{ConnectionException, Request};
use Illuminate\Support\Facades\{Exceptions, Http, Log};

/**
 * @param array<string, mixed> $config
 */
function siteVerifyDriver(array $config): SiteVerifyDriver
{
    return new class($config) extends SiteVerifyDriver {
        public function getScriptUrl(): string
        {
            return '';
        }

        public function getView(): string
        {
            return '';
        }

        protected function defaultVerifyUrl(): string
        {
            return 'https://provider.test/siteverify';
        }
    };
}

test('returns the site key from the config', function (): void {
    expect(siteVerifyDriver(['sitekey' => 'test-site-key'])->getSiteKey())->toBe('test-site-key');
});

test('returns null when the site key is not configured', function (): void {
    expect(siteVerifyDriver([])->getSiteKey())->toBeNull();
});

test('approves without calling the provider when the secret is not configured', function (array $config): void {
    Http::fake();

    expect(siteVerifyDriver($config)->verify('any-token'))->toBeTrue();

    Http::assertNothingSent();
})->with([
    'missing' => [[]],
    'empty' => [['secret' => '']],
]);

test('sends the secret, the token and the visitor ip as a form', function (): void {
    Http::fake();

    siteVerifyDriver(['secret' => 'test-secret'])->verify('visitor-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://provider.test/siteverify'
        && $request->method() === 'POST'
        && $request->isForm()
        && $request->data() === [
            'secret' => 'test-secret',
            'response' => 'visitor-token',
            'remoteip' => '127.0.0.1',
        ]);
});

test('uses the configured verify url', function (): void {
    Http::fake();

    siteVerifyDriver(['secret' => 'test-secret', 'verify_url' => 'https://custom.verify.url'])->verify('any-token');

    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://custom.verify.url');
});

test('approves only a successful response that accepts the token', function (array $body, int $status, bool $expected): void {
    Http::fake(['provider.test/siteverify' => Http::response($body, $status)]);

    expect(siteVerifyDriver(['secret' => 'test-secret'])->verify('any-token'))->toBe($expected);
})->with([
    'accepted token' => [['success' => true], 200, true],
    'rejected token' => [['success' => false], 200, false],
    'truthy value that is not true' => [['success' => 'true'], 200, false],
    'missing result' => [[], 200, false],
    'server error' => [['success' => true], 500, false],
]);

test('rejects the token and reports the exception when the provider is unreachable', function (): void {
    Exceptions::fake();

    Http::fake(['provider.test/siteverify' => Http::failedConnection()]);

    expect(siteVerifyDriver(['secret' => 'test-secret'])->verify('any-token'))->toBeFalse();

    Exceptions::assertReported(ConnectionException::class);
});

test('warns in production that the secret is not configured', function (): void {
    Log::spy();

    app()->detectEnvironment(fn (): string => 'production');

    $driver = siteVerifyDriver([]);

    $driver->verify('any-token');

    Log::shouldHaveReceived('warning')->once()->with(
        'The captcha is approving every token: the secret key is not configured.',
        ['driver' => $driver::class],
    );
});

test('does not warn about the missing secret outside production', function (): void {
    Log::spy();

    siteVerifyDriver([])->verify('any-token');

    Log::shouldNotHaveReceived('warning');
});

test('limits the time to wait for the provider', function (array $config, float $expected): void {
    $timeout = null;

    Http::fake(function (Request $request, array $options) use (&$timeout): void {
        $timeout = $options['timeout'];
    });

    siteVerifyDriver(['secret' => 'test-secret', ...$config])->verify('any-token');

    expect($timeout)->toBe($expected);
})->with([
    'not configured' => [[], 5.0],
    'not a number' => [['timeout' => ''], 5.0],
    'read from the environment' => [['timeout' => '2.5'], 2.5],
]);
