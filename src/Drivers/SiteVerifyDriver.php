<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Drivers;

use Illuminate\Http\Client\{ConnectionException, Response};
use Illuminate\Support\Facades\Http;

/**
 * Base for the providers that follow the "siteverify" protocol: the token is posted
 * with the secret and the visitor IP, and the response tells whether it was approved.
 */
abstract class SiteVerifyDriver extends CaptchaDriver
{
    public function getSiteKey(): ?string
    {
        return $this->config['sitekey'] ?? null;
    }

    public function verify(string $token): bool
    {
        /** @var string|null $secret */
        $secret = $this->config['secret'] ?? null;

        if (! $secret) {
            return true;
        }

        try {
            return $this->passes($this->requestVerification($secret, $token));
        } catch (ConnectionException $connectionException) {
            report($connectionException);

            return false;
        }
    }

    abstract protected function defaultVerifyUrl(): string;

    protected function passes(Response $response): bool
    {
        return $response->successful() && $response->json('success') === true;
    }

    /**
     * @throws ConnectionException
     */
    private function requestVerification(string $secret, string $token): Response
    {
        /** @var string $verifyUrl */
        $verifyUrl = $this->config['verify_url'] ?? $this->defaultVerifyUrl();

        /** @var Response */
        return Http::asForm()->post($verifyUrl, [
            'secret' => $secret,
            'response' => $token,
            'remoteip' => request()->ip(),
        ]);
    }
}
