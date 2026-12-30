<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

class RecaptchaV2Driver extends SiteVerifyDriver
{
    public function getScriptUrl(): string
    {
        return 'https://www.google.com/recaptcha/api.js?render=explicit';
    }

    public function getView(): string
    {
        return 'filament-captcha::drivers.recaptcha-v2';
    }

    protected function defaultVerifyUrl(): string
    {
        return 'https://www.google.com/recaptcha/api/siteverify';
    }
}
