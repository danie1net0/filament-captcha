<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha;

use Closure;
use Ddr\FilamentCaptcha\Drivers\CaptchaDriver;
use Ddr\FilamentCaptcha\Drivers\{FakeDriver, HCaptchaDriver, RecaptchaV2Driver, RecaptchaV3Driver, TurnstileDriver};
use Illuminate\Container\Attributes\Singleton;
use InvalidArgumentException;

#[Singleton]
class CaptchaManager
{
    /** @var array<string, CaptchaDriver> */
    protected array $drivers = [];

    /** @var array<string, Closure(array<string, mixed>): CaptchaDriver> */
    protected array $customCreators = [];

    protected ?FakeDriver $fakeDriver = null;

    public function driver(?string $name = null): CaptchaDriver
    {
        if ($this->fakeDriver instanceof FakeDriver) {
            return $this->fakeDriver;
        }

        $name ??= $this->getDefaultDriver();

        $this->drivers[$name] ??= $this->createDriver($name);

        return $this->drivers[$name];
    }

    /**
     * Registers a driver, or replaces a built-in one. The callback receives the
     * settings under "captcha.{name}".
     *
     * @param Closure(array<string, mixed>): CaptchaDriver $callback
     */
    public function extend(string $name, Closure $callback): static
    {
        $this->customCreators[$name] = $callback;

        unset($this->drivers[$name]);

        return $this;
    }

    /**
     * Replaces every driver, for tests: no provider is called, and any filled token
     * is approved or rejected as told.
     */
    public function fake(bool $approves = true): static
    {
        $this->fakeDriver = new FakeDriver(['approves' => $approves]);

        return $this;
    }

    protected function getDefaultDriver(): string
    {
        /** @var string */
        return config('captcha.driver', 'hcaptcha');
    }

    protected function createDriver(string $name): CaptchaDriver
    {
        /** @var array<string, mixed> */
        $config = config("captcha.{$name}", []);

        if (isset($this->customCreators[$name])) {
            return $this->customCreators[$name]($config);
        }

        return match ($name) {
            'hcaptcha' => new HCaptchaDriver($config),
            'recaptcha_v2' => new RecaptchaV2Driver($config),
            'recaptcha_v3' => new RecaptchaV3Driver($config),
            'turnstile' => new TurnstileDriver($config),
            default => throw new InvalidArgumentException("Driver [{$name}] is not supported."),
        };
    }
}
