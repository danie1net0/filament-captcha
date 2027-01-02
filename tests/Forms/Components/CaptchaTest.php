<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Forms\Components\Captcha;
use Ddr\FilamentCaptcha\Rules\Captcha as CaptchaRule;
use Ddr\FilamentCaptcha\Tests\Fixtures\CaptchaForm;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Js;
use Livewire\{Component, Livewire};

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

    Livewire::test(CaptchaForm::class, ['driver' => 'turnstile'])
        ->set('data.captcha', 'forged-token')
        ->call('submit')
        ->assertHasErrors('data.captcha');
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

test('asks the widget for another token after each verification', function (bool $approved): void {
    Http::fake(['hcaptcha.com/siteverify' => Http::response(['success' => $approved])]);

    $form = Livewire::test(CaptchaForm::class);

    $tokenSpentEvent = 'captcha-token-spent-' . md5($form->id() . 'data.captcha');

    $form->assertSeeHtml("x-on:{$tokenSpentEvent}.window=\"renewToken()\"")
        ->set('data.captcha', 'visitor-token')
        ->assertNotDispatched($tokenSpentEvent)
        ->call('submit')
        ->assertDispatched($tokenSpentEvent);
})->with([true, false]);

test('keeps the token when the form is submitted without one', function (): void {
    $form = Livewire::test(CaptchaForm::class)->call('submit')->assertHasErrors('data.captcha');

    $form->assertNotDispatched('captcha-token-spent-' . md5($form->id() . 'data.captcha'));
});

test('renders a widget that can get another token', function (string $driver, string $renewal): void {
    config()->set("captcha.{$driver}.sitekey", 'test-site-key');

    $form = Livewire::test(CaptchaForm::class, ['driver' => $driver]);

    $form->assertSeeHtml('captcha-token-spent-' . md5($form->id() . 'data.captcha') . '.window="renewToken()"')
        ->assertSeeHtml($renewal);
})->with([
    'hcaptcha' => ['hcaptcha', 'hcaptcha.reset(this.widgetId)'],
    'recaptcha v2' => ['recaptcha_v2', 'grecaptcha.reset(this.widgetId)'],
    'recaptcha v3' => ['recaptcha_v3', 'grecaptcha.execute(this.siteKey, { action: this.action })'],
    'turnstile' => ['turnstile', 'turnstile.reset(this.widgetId)'],
]);

test('asks for the reCAPTCHA v3 token with the action of the driver', function (): void {
    config()->set('captcha.recaptcha_v3.sitekey', 'test-site-key');
    config()->set('captcha.recaptcha_v3.action', 'login');

    Livewire::test(CaptchaForm::class, ['driver' => 'recaptcha_v3'])->assertSeeHtml("action: 'login'");
});

test('renews the reCAPTCHA v3 token before it expires', function (): void {
    config()->set('captcha.recaptcha_v3.sitekey', 'test-site-key');

    Livewire::test(CaptchaForm::class, ['driver' => 'recaptcha_v3'])
        ->assertSeeHtml('setInterval(() => this.renewToken(), 90000)')
        ->assertSeeHtml('clearInterval(this.renewalInterval)');
});

test('has no appearance of its own by default', function (): void {
    $component = Captcha::make('captcha');

    expect($component)
        ->getTheme()->toBeNull()
        ->getSize()->toBeNull()
        ->getLanguage()->toBeNull();
});

test('accepts a fixed or a calculated appearance', function (string|Closure $theme, string|Closure $size, string|Closure $language): void {
    $component = Captcha::make('captcha')->theme($theme)->size($size)->language($language);

    expect($component)
        ->getTheme()->toBe('dark')
        ->getSize()->toBe('compact')
        ->getLanguage()->toBe('pt-BR');
})->with([
    'fixed' => ['dark', 'compact', 'pt-BR'],
    'calculated' => [fn (): Closure => fn (): string => 'dark', fn (): Closure => fn (): string => 'compact', fn (): Closure => fn (): string => 'pt-BR'],
]);

test('sends to the widget only the appearance that was set', function (string $driver, array $appearance, string $expected): void {
    config()->set("captcha.{$driver}.sitekey", 'test-site-key');

    Livewire::test(CaptchaForm::class, ['driver' => $driver, ...$appearance])->assertSeeHtml($expected);
})->with([
    'hcaptcha' => ['hcaptcha', ['theme' => 'dark', 'size' => 'compact', 'language' => 'pt'], '...' . Js::from(['theme' => 'dark', 'size' => 'compact', 'hl' => 'pt'])],
    'hcaptcha without appearance' => ['hcaptcha', [], '...[]'],
    'recaptcha v2' => ['recaptcha_v2', ['theme' => 'dark', 'size' => 'compact'], '...' . Js::from(['theme' => 'dark', 'size' => 'compact'])],
    'recaptcha v2 language' => ['recaptcha_v2', ['language' => 'pt-BR'], "language: 'pt-BR'"],
    'recaptcha v3 language' => ['recaptcha_v3', ['language' => 'pt-BR'], "language: 'pt-BR'"],
    'turnstile' => ['turnstile', ['theme' => 'dark', 'language' => 'pt-BR'], '...' . Js::from(['theme' => 'dark', 'language' => 'pt-BR'])],
]);

test('fakes the verification in the forms', function (): void {
    Http::fake();

    Captcha::fake();

    Livewire::test(CaptchaForm::class)
        ->call('submit')
        ->assertHasErrors('data.captcha')
        ->set('data.captcha', 'any-token')
        ->call('submit')
        ->assertHasNoErrors();

    Captcha::fake(approves: false);

    Livewire::test(CaptchaForm::class)
        ->set('data.captcha', 'any-token')
        ->call('submit')
        ->assertHasErrors('data.captcha');

    Http::assertNothingSent();
});
