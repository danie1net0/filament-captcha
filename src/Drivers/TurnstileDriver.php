<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

class TurnstileDriver extends SiteVerifyDriver
{
    public function getScriptUrl(): string
    {
        return 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    }

    public function getView(): string
    {
        return 'filament-captcha::drivers.turnstile';
    }

    protected function defaultVerifyUrl(): string
    {
        return 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    }
}
