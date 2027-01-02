<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

use Illuminate\Http\Client\Response;

class RecaptchaV3Driver extends SiteVerifyDriver
{
    public function getScriptUrl(): string
    {
        $siteKey = $this->getSiteKey();

        return "https://www.google.com/recaptcha/api.js?render={$siteKey}";
    }

    public function getView(): string
    {
        return 'filament-captcha::drivers.recaptcha-v3';
    }

    /**
     * The action the widget asks the token for, and the only one accepted back.
     */
    public function getAction(): string
    {
        /** @var string|null $action */
        $action = $this->config['action'] ?? null;

        return $action ?: 'submit';
    }

    protected function defaultVerifyUrl(): string
    {
        return 'https://www.google.com/recaptcha/api/siteverify';
    }

    protected function passes(Response $response): bool
    {
        if (! parent::passes($response)) {
            return false;
        }

        if ($response->json('action') !== $this->getAction()) {
            return false;
        }

        /** @var float $score */
        $score = $response->json('score') ?? 0;

        return $score >= $this->numericSetting('score', 0.5);
    }
}
