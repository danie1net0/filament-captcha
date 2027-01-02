<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Forms\Components;

use Ddr\FilamentCaptcha\CaptchaManager;
use Ddr\FilamentCaptcha\Drivers\CaptchaDriver;
use Ddr\FilamentCaptcha\Rules\Captcha as CaptchaRule;
use Filament\Forms\Components\Field;

class Captcha extends Field
{
    protected string $view = 'filament-captcha::forms.components.captcha';

    protected ?string $driver = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated(false);

        $this->visible(fn (): bool => $this->getSiteKey() !== null);

        $this->required(fn (): bool => $this->getSiteKey() !== null);

        $this->rules([fn (): CaptchaRule => new CaptchaRule($this->driver, $this->announceSpentToken(...))]);

        $this->extraFieldWrapperAttributes(['style' => 'place-items: center']);
    }

    public function driver(string $driver): static
    {
        $this->driver = $driver;

        return $this;
    }

    public function getDriver(): CaptchaDriver
    {
        /** @var CaptchaManager $manager */
        $manager = resolve(CaptchaManager::class);

        return $manager->driver($this->driver);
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

    /**
     * The browser event that tells the widget of this field to get another token. It is
     * lowercase and has no dots because the views listen to it in an HTML attribute.
     */
    public function getTokenSpentEvent(): string
    {
        $fieldHash = md5($this->getLivewire()->getId() . $this->getStatePath());

        return "captcha-token-spent-{$fieldHash}";
    }

    protected function announceSpentToken(): void
    {
        $this->getLivewire()->dispatch($this->getTokenSpentEvent());
    }
}
