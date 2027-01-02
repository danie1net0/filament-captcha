# Filament Captcha

[![Latest Version](https://img.shields.io/packagist/v/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![Total Downloads](https://img.shields.io/packagist/dt/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3Atests+branch%3Amaster)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/code-style.yml?branch=master&label=code%20style&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3A"code-style"+branch%3Amaster)
[![License](https://img.shields.io/github/license/danie1net0/filament-captcha.svg?style=flat-square)](https://github.com/danie1net0/filament-captcha/blob/master/LICENSE)

**Languages:** English | [Português](README.pt-BR.md)

Multi-provider captcha integration for Filament forms, supporting hCaptcha, reCAPTCHA v2, reCAPTCHA v3, and Cloudflare Turnstile.

📖 **[Read the documentation](https://danie1net0.github.io/filament-captcha/)**

## Features

- 🔒 Multiple captcha providers (hCaptcha, reCAPTCHA v2, reCAPTCHA v3, Turnstile)
- 🎨 Seamless integration with Filament forms
- ⚙️ Driver-based architecture for easy extension
- 🧪 Comprehensive test coverage
- 📦 Compatible with Filament v3, v4 and v5
- 🔧 Development mode support

## Requirements

- PHP ^8.3
- Laravel 12.21+ or 13
- Filament 3, 4 or 5

## Installation

```bash
composer require ddr/filament-captcha
```

Publish the configuration file (optional):

```bash
php artisan vendor:publish --tag="filament-captcha-config"
```

## Configuration

Add the following environment variables to your `.env` file based on your chosen provider:

### hCaptcha

```env
CAPTCHA_DRIVER=hcaptcha
HCAPTCHA_SITEKEY=your-site-key
HCAPTCHA_SECRET=your-secret-key
```

Get your keys at [hCaptcha Dashboard](https://dashboard.hcaptcha.com/).

### Google reCAPTCHA v2

```env
CAPTCHA_DRIVER=recaptcha_v2
RECAPTCHA_V2_SITEKEY=your-site-key
RECAPTCHA_V2_SECRET=your-secret-key
```

Get your keys at [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin).

### Google reCAPTCHA v3

```env
CAPTCHA_DRIVER=recaptcha_v3
RECAPTCHA_V3_SITEKEY=your-site-key
RECAPTCHA_V3_SECRET=your-secret-key
RECAPTCHA_V3_SCORE=0.5
```

Get your keys at [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin).

The `RECAPTCHA_V3_SCORE` determines the minimum score required to pass validation (0.0 - 1.0, default: 0.5). An empty or non-numeric value falls back to the default.

The widget asks for the token with the action `submit`, and a token issued for any other action is rejected. Set `RECAPTCHA_V3_ACTION` to use another name. If you published the reCAPTCHA v3 view and changed the action there, set the same name here.

### Cloudflare Turnstile

```env
CAPTCHA_DRIVER=turnstile
TURNSTILE_SITEKEY=your-site-key
TURNSTILE_SECRET=your-secret-key
```

Get your keys at [Cloudflare Turnstile Dashboard](https://dash.cloudflare.com/?to=/:account/turnstile).

### Timeout

`CAPTCHA_TIMEOUT` limits how many seconds the server waits for the provider (default: 5). After that, the captcha is rejected.

If you published `config/captcha.php` before these options existed, add `timeout` (and `action`, for reCAPTCHA v3) to your driver to change them. Without them, the defaults apply.

## Usage

### In Filament Forms

```php
use Ddr\FilamentCaptcha\Forms\Components\Captcha;

public function form(Form $form): Form
{
    return $form
        ->schema([
            // ... other fields
            Captcha::make('captcha'),
        ]);
}
```

### Specifying a Driver

You can override the default driver:

```php
Captcha::make('captcha')->driver('recaptcha_v2')
```

### Appearance

```php
Captcha::make('captcha')
    ->theme('dark')
    ->size('compact')
    ->language('pt-BR')
```

The values go to the provider as they are, and each method also accepts a closure. Whatever you leave out follows the provider's default.

| Option     | hCaptcha            | reCAPTCHA v2        | reCAPTCHA v3  | Turnstile                       |
| ---------- | ------------------- | ------------------- | ------------- | ------------------------------- |
| `theme`    | `light`, `dark`     | `light`, `dark`     | -             | `auto`, `light`, `dark`         |
| `size`     | `normal`, `compact` | `normal`, `compact` | -             | `normal`, `flexible`, `compact` |
| `language` | ✅                  | ✅ Whole page       | ✅ Whole page | ✅                              |

Google sets the language when its script loads, so the first reCAPTCHA field of the page decides it for the others.

### Custom Login Page

Create a custom login page extending Filament's base login:

```php
<?php

namespace App\Filament\Pages\Auth;

use Ddr\FilamentCaptcha\Forms\Components\Captcha;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Schema;

class Login extends BaseLogin
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                Captcha::make('captcha')->hiddenLabel(),
            ]);
    }
}
```

Then register it in your `AdminPanelProvider`:

```php
->login(\App\Filament\Pages\Auth\Login::class)
```

#### Multi-factor authentication

With the multi-factor authentication of Filament 4 and 5, the login form is validated again along with the code, and the captcha token was already used in the first step. Skip the captcha in the second one, or users with multi-factor authentication cannot sign in:

```php
Captcha::make('captcha')
    ->hiddenLabel()
    ->hidden(fn (): bool => $this->isSubmittingMultiFactorChallenge()),
```

Filament only considers it the second step while the login data is the one already approved, so a changed email or password requires the captcha again.

### Validation Rule

You can use the captcha validation rule independently:

```php
use Ddr\FilamentCaptcha\Rules\Captcha;

$request->validate([
    'captcha' => ['required', new Captcha('hcaptcha')],
]);
```

### Token Renewal

Providers accept each token only once. After every verification, the field gets another token, so the visitor can submit the form again: hCaptcha and reCAPTCHA v2 go back to the unchecked state, while Turnstile and reCAPTCHA v3 renew on their own. The reCAPTCHA v3 token, which expires in two minutes, is also renewed while the page is open.

Views published before this behavior existed do not renew the token: publish them again.

### Testing Your Forms

`Captcha::fake()` replaces every driver, so no request is sent to the provider. The field is still required, and any value passes:

```php
use Ddr\FilamentCaptcha\Forms\Components\Captcha;

Captcha::fake();

Livewire::test(Login::class)
    ->fillForm(['email' => $user->email, 'password' => 'password', 'captcha' => 'any-token'])
    ->call('authenticate')
    ->assertHasNoFormErrors();
```

Use `Captcha::fake(approves: false)` to test a rejected captcha. To fake the validation rule without the field, call `resolve(CaptchaManager::class)->fake()`.

## Development Mode

The captcha field adapts its behavior based on which credentials are configured:

- **No site key configured**: the field is completely hidden and validation is skipped, allowing forms to work without any captcha setup.
- **Site key configured, no secret key**: the widget is displayed but server-side verification is skipped. Useful for testing the UI locally. In production, each skipped verification logs a warning.
- **Both keys configured**: full captcha flow with server-side verification (production). If the provider cannot be reached, the captcha is rejected and the exception is reported to your application's exception handler.

## Customization

### Publishing Assets

You can publish and customize the package's configuration, views, and translations:

```bash
# Publish configuration file
php artisan vendor:publish --tag="filament-captcha-config"

# Publish views
php artisan vendor:publish --tag="filament-captcha-views"

# Publish translations
php artisan vendor:publish --tag="filament-captcha-translations"
```

### Customizing Views

After publishing views, they will be available in `resources/views/vendor/filament-captcha/`. You can customize:

- **Driver-specific widgets**: `resources/views/vendor/filament-captcha/drivers/*.blade.php`
- **Main component**: `resources/views/vendor/filament-captcha/forms/components/captcha.blade.php`

Laravel will automatically use your published views instead of the package defaults.

### Customizing Configuration

After publishing the config file, you can customize driver settings, verify URLs, and other options in `config/captcha.php`.

### Custom Drivers

Extend `SiteVerifyDriver` when the provider follows the same verification protocol as the built-in ones (a POST with `secret`, `response` and `remoteip`, answered with `success`). For any other protocol, extend `CaptchaDriver` and write `verify()` yourself.

```php
namespace App\Captcha;

use Ddr\FilamentCaptcha\Drivers\SiteVerifyDriver;

class AcmeCaptchaDriver extends SiteVerifyDriver
{
    public function getScriptUrl(): string
    {
        return 'https://captcha.example.com/api.js';
    }

    public function getView(): string
    {
        return 'captcha.acme';
    }

    protected function defaultVerifyUrl(): string
    {
        return 'https://captcha.example.com/siteverify';
    }
}
```

Register it in the `boot()` method of a service provider. The callback receives the settings under `captcha.{name}`:

```php
use App\Captcha\AcmeCaptchaDriver;
use Ddr\FilamentCaptcha\CaptchaManager;
use Ddr\FilamentCaptcha\Drivers\CaptchaDriver;

public function boot(): void
{
    resolve(CaptchaManager::class)->extend(
        'acme',
        fn (array $config): CaptchaDriver => new AcmeCaptchaDriver($config),
    );
}
```

Add the settings to the published `config/captcha.php`:

```php
'acme' => [
    'sitekey' => env('ACME_CAPTCHA_SITEKEY'),
    'secret' => env('ACME_CAPTCHA_SECRET'),
],
```

Then select it with `CAPTCHA_DRIVER=acme` or `->driver('acme')`. The view renders the widget and writes the token to the field state; use the package's `resources/views/drivers/*.blade.php` as a starting point. Registering a built-in name, such as `hcaptcha`, replaces that driver.

To get another token after each verification, listen to the field's event in the view:

```blade
<div
  wire:ignore
  x-on:{{ $getTokenSpentEvent() }}.window="renewToken()"
  x-data="{/* ... */}"
></div>
```

## Provider Comparison

| Feature          | hCaptcha   | reCAPTCHA v2        | reCAPTCHA v3        | Turnstile                    |
| ---------------- | ---------- | ------------------- | ------------------- | ---------------------------- |
| User interaction | Checkbox   | Checkbox            | None                | Usually none                 |
| Image challenges | Yes        | Yes                 | No                  | No                           |
| Score-based      | No         | No                  | Yes                 | No                           |
| Free plan        | Basic plan | 10,000 checks/month | 10,000 checks/month | Unlimited checks, 20 widgets |

The reCAPTCHA limit counts v2 and v3 together, for the whole organization. Plans change: [Choosing a provider](https://danie1net0.github.io/filament-captcha/docs/providers/choosing) links to the pages of each one.

## Testing

```bash
composer test          # Run tests
composer lint          # Check code style
composer lint:fix      # Fix code style
composer analyse       # Run static analysis
composer test:coverage # Check line and branch coverage (PHP 8.4+)
composer test:mutation # Run mutation tests (needs PCOV or Xdebug)
composer check         # Run all checks
```

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
