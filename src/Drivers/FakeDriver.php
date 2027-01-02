<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

/**
 * Stands in for every driver in the tests of the applications that use the package.
 */
class FakeDriver extends CaptchaDriver
{
    public function getSiteKey(): string
    {
        return 'fake-site-key';
    }

    public function verify(string $token): bool
    {
        return $this->config['approves'] === true;
    }

    public function getScriptUrl(): string
    {
        return '';
    }

    public function getView(): string
    {
        return 'filament-captcha::drivers.fake';
    }
}
