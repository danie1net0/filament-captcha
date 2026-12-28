<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\CaptchaDriver;

test('makes the config available to the concrete driver', function (): void {
    $driver = new class(['sitekey' => 'test-site-key']) extends CaptchaDriver {
        public function getSiteKey(): ?string
        {
            return $this->config['sitekey'];
        }

        public function verify(string $token): bool
        {
            return true;
        }

        public function getScriptUrl(): string
        {
            return '';
        }

        public function getView(): string
        {
            return '';
        }
    };

    expect($driver->getSiteKey())->toBe('test-site-key');
});
