<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Rules;

use Closure;
use Ddr\FilamentCaptcha\CaptchaManager;
use Illuminate\Contracts\Validation\ValidationRule;

class Captcha implements ValidationRule
{
    /**
     * @param (Closure(): mixed)|null $afterVerification Called after the token is verified, when it can no longer be used
     */
    public function __construct(protected ?string $driver = null, protected ?Closure $afterVerification = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /** @var CaptchaManager $manager */
        $manager = resolve(CaptchaManager::class);

        $driver = $manager->driver($this->driver);

        if ($driver->getSiteKey() === null) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail(__('filament-captcha::messages.required'));

            return;
        }

        if (! $driver->verify($value)) {
            $fail(__('filament-captcha::messages.failed'));
        }

        value($this->afterVerification);
    }
}
