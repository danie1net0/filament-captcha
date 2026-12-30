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

    protected function defaultVerifyUrl(): string
    {
        return 'https://www.google.com/recaptcha/api/siteverify';
    }

    protected function passes(Response $response): bool
    {
        if (! parent::passes($response)) {
            return false;
        }

        /** @var float $score */
        $score = $response->json('score') ?? 0;

        /** @var float $minimumScore */
        $minimumScore = $this->config['score'] ?? 0.5;

        return $score >= $minimumScore;
    }
}
