<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Forms\Components\Captcha;
use Ddr\FilamentCaptcha\Rules\Captcha as CaptchaRule;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\{Http, Validator};
use Livewire\Component;

test('component is required by default', function (): void {
    $component = Captcha::make('captcha');

    expect($component->isRequired())->toBeTrue();
});

test('component is not dehydrated', function (): void {
    $component = Captcha::make('captcha');

    expect($component->isDehydrated())->toBeFalse();
});

test('returns site key from default driver', function (): void {
    $component = Captcha::make('captcha');

    expect($component->getSiteKey())->toBe('test-site-key');
});

test('returns site key from specific driver', function (): void {
    config()->set('captcha.recaptcha_v2.sitekey', 'recaptcha-site-key');

    $component = Captcha::make('captcha')->driver('recaptcha_v2');

    expect($component->getSiteKey())->toBe('recaptcha-site-key');
});

test('returns null when site key is not configured', function (): void {
    config()->set('captcha.hcaptcha.sitekey');

    $component = Captcha::make('captcha');

    expect($component->getSiteKey())->toBeNull();
});

test('is hidden when site key is not configured', function (): void {
    config()->set('captcha.hcaptcha.sitekey');

    $component = Captcha::make('captcha');

    expect($component->isVisible())->toBeFalse();
});

test('is not required when site key is not configured', function (): void {
    config()->set('captcha.hcaptcha.sitekey');

    $component = Captcha::make('captcha');

    expect($component->isRequired())->toBeFalse();
});

test('is visible when site key is configured', function (): void {
    $component = Captcha::make('captcha');

    expect($component->isVisible())->toBeTrue();
});

test('returns script url from driver', function (): void {
    $component = Captcha::make('captcha');

    expect($component->getScriptUrl())->toBe('https://js.hcaptcha.com/1/api.js?render=explicit');
});

test('returns driver view', function (): void {
    $component = Captcha::make('captcha');

    expect($component->getDriverView())->toBe('filament-captcha::drivers.hcaptcha');
});

test('can set custom driver', function (): void {
    config()->set('captcha.turnstile.sitekey', 'turnstile-site-key');

    $component = Captcha::make('captcha')->driver('turnstile');

    expect($component->getSiteKey())->toBe('turnstile-site-key')
        ->and($component->getDriverView())->toBe('filament-captcha::drivers.turnstile');
});

test('validates with the captcha rule', function (): void {
    $rules = collect(Captcha::make('captcha')->getValidationRules());

    expect($rules->whereInstanceOf(CaptchaRule::class))->toHaveCount(1);
});

test('validates with the chosen driver instead of the default one', function (): void {
    Http::fake([
        'challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false]),
    ]);

    config()->set('captcha.hcaptcha.sitekey');
    config()->set('captcha.turnstile.sitekey', 'turnstile-site-key');
    config()->set('captcha.turnstile.secret', 'turnstile-secret');

    $component = Captcha::make('captcha')->driver('turnstile');

    $validator = Validator::make(['captcha' => 'forged-token'], ['captcha' => $component->getValidationRules()]);

    expect($validator->fails())->toBeTrue();
});

test('centers the widget in the form', function (): void {
    $component = Captcha::make('captcha');

    expect($component->getExtraFieldWrapperAttributes())->toBe(['style' => 'place-items: center']);
});

test('keeps the field hint', function (): void {
    $livewire = new class() extends Component implements HasSchemas {
        use InteractsWithSchemas;
    };

    $component = Captcha::make('captcha')->hint('Need help?')->container(Schema::make($livewire));

    expect($component->getChildSchema(Captcha::AFTER_LABEL_SCHEMA_KEY)?->getComponents())->toHaveCount(1);
})->skip(! class_exists(Schema::class), 'Filament 3 renders the hint without the field setup.');
