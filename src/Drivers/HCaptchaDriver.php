<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

class HCaptchaDriver extends SiteVerifyDriver
{
    public function getScriptUrl(): string
    {
        return 'https://js.hcaptcha.com/1/api.js?render=explicit';
    }

    public function getView(): string
    {
        return 'filament-captcha::drivers.hcaptcha';
    }

    protected function defaultVerifyUrl(): string
    {
        return 'https://hcaptcha.com/siteverify';
    }
}
