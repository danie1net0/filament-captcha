<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Forms\Components;

use Closure;
use Ddr\FilamentCaptcha\CaptchaManager;
use Ddr\FilamentCaptcha\Drivers\CaptchaDriver;
use Ddr\FilamentCaptcha\Rules\Captcha as CaptchaRule;
use Filament\Forms\Components\Field;

class Captcha extends Field
{
    protected string $view = 'filament-captcha::forms.components.captcha';

    protected ?string $driver = null;

    protected string|Closure|null $theme = null;

    protected string|Closure|null $size = null;

    protected string|Closure|null $language = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated(false);

        $this->visible(fn (): bool => $this->getSiteKey() !== null);

        $this->required(fn (): bool => $this->getSiteKey() !== null);

        $this->rules([fn (): CaptchaRule => new CaptchaRule($this->driver, $this->announceSpentToken(...))]);

        $this->extraFieldWrapperAttributes(['style' => 'place-items: center']);
    }

    /**
     * Replaces every captcha driver, for tests.
     */
    public static function fake(bool $approves = true): void
    {
        static::manager()->fake($approves);
    }

    public function driver(string $driver): static
    {
        $this->driver = $driver;

        return $this;
    }

    /**
     * The value goes as it is to the provider, as do the size and the language.
     */
    public function theme(string|Closure|null $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function size(string|Closure|null $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function language(string|Closure|null $language): static
    {
        $this->language = $language;

        return $this;
    }

    public function getDriver(): CaptchaDriver
    {
        return static::manager()->driver($this->driver);
    }

    public function getSiteKey(): ?string
    {
        return $this->getDriver()->getSiteKey();
    }

    public function getScriptUrl(): string
    {
        return $this->getDriver()->getScriptUrl();
    }

    public function getDriverView(): string
    {
        return $this->getDriver()->getView();
    }

    public function getTheme(): ?string
    {
        /** @var string|null */
        return $this->evaluate($this->theme);
    }

    public function getSize(): ?string
    {
        /** @var string|null */
        return $this->evaluate($this->size);
    }

    public function getLanguage(): ?string
    {
        /** @var string|null */
        return $this->evaluate($this->language);
    }

    /**
     * The browser event that tells the widget of this field to get another token. It is
     * lowercase and has no dots because the views listen to it in an HTML attribute.
     */
    public function getTokenSpentEvent(): string
    {
        $fieldHash = md5($this->getLivewire()->getId() . $this->getStatePath());

        return "captcha-token-spent-{$fieldHash}";
    }

    protected static function manager(): CaptchaManager
    {
        /** @var CaptchaManager */
        return resolve(CaptchaManager::class);
    }

    protected function announceSpentToken(): void
    {
        $this->getLivewire()->dispatch($this->getTokenSpentEvent());
    }
}
