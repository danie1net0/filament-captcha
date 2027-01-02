<?php

declare(strict_types=1);

namespace Ddr\FilamentCaptcha\Tests\Fixtures;

use Ddr\FilamentCaptcha\Forms\Components\Captcha;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;

/**
 * Livewire component with a captcha field, written with the API shared by all supported Filament versions.
 */
class CaptchaForm extends Component implements HasForms
{
    use InteractsWithForms;

    /** @var array<string, mixed> */
    public array $data = [];

    public string $driver = 'hcaptcha';

    public ?string $theme = null;

    public ?string $size = null;

    public ?string $language = null;

    public function submit(): void
    {
        $this->form->getState();
    }

    public function render(): string
    {
        return '<div>{{ $this->form }}</div>';
    }

    /** @return array<int, Captcha> */
    protected function getFormSchema(): array
    {
        return [
            Captcha::make('captcha')
                ->driver($this->driver)
                ->theme($this->theme)
                ->size($this->size)
                ->language($this->language),
        ];
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }
}
