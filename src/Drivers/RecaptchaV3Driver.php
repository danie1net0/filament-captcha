<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

use Illuminate\Http\Client\Response;

use function is_numeric;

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

        return $score >= $this->minimumScore();
    }

    /**
     * An empty or malformed setting falls back to the default: compared as a string,
     * it would approve any score.
     */
    private function minimumScore(): float
    {
        $minimumScore = $this->config['score'] ?? null;

        if (! is_numeric($minimumScore)) {
            return 0.5;
        }

        return (float) $minimumScore;
    }
}
