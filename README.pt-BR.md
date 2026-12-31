# Filament Captcha

[![Latest Version](https://img.shields.io/packagist/v/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![Total Downloads](https://img.shields.io/packagist/dt/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3Atests+branch%3Amaster)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/code-style.yml?branch=master&label=code%20style&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3A"code-style"+branch%3Amaster)
[![License](https://img.shields.io/github/license/danie1net0/filament-captcha.svg?style=flat-square)](https://github.com/danie1net0/filament-captcha/blob/master/LICENSE)

**Idiomas:** [English](README.md) | Português

Captcha para formulários do Filament com vários provedores: hCaptcha, reCAPTCHA v2, reCAPTCHA v3 e Cloudflare Turnstile.

## Recursos

- 🔒 Vários provedores de captcha (hCaptcha, reCAPTCHA v2, reCAPTCHA v3, Turnstile)
- 🎨 Integração direta com os formulários do Filament
- ⚙️ Arquitetura baseada em drivers, fácil de estender
- 🧪 Cobertura de testes completa
- 📦 Compatível com o Filament v3, v4 e v5
- 🔧 Modo de desenvolvimento

## Requisitos

- PHP ^8.3
- Laravel 12.21+ ou 13
- Filament 3, 4 ou 5

## Instalação

```bash
composer require ddr/filament-captcha
```

Publique o arquivo de configuração (opcional):

```bash
php artisan vendor:publish --tag="filament-captcha-config"
```

## Configuração

Adicione ao `.env` as variáveis do provedor escolhido:

### hCaptcha

```env
CAPTCHA_DRIVER=hcaptcha
HCAPTCHA_SITEKEY=your-site-key
HCAPTCHA_SECRET=your-secret-key
```

Obtenha as chaves no [painel do hCaptcha](https://dashboard.hcaptcha.com/).

### Google reCAPTCHA v2

```env
CAPTCHA_DRIVER=recaptcha_v2
RECAPTCHA_V2_SITEKEY=your-site-key
RECAPTCHA_V2_SECRET=your-secret-key
```

Obtenha as chaves no [console do Google reCAPTCHA](https://www.google.com/recaptcha/admin).

### Google reCAPTCHA v3

```env
CAPTCHA_DRIVER=recaptcha_v3
RECAPTCHA_V3_SITEKEY=your-site-key
RECAPTCHA_V3_SECRET=your-secret-key
RECAPTCHA_V3_SCORE=0.5
```

Obtenha as chaves no [console do Google reCAPTCHA](https://www.google.com/recaptcha/admin).

`RECAPTCHA_V3_SCORE` define a pontuação mínima para passar na validação (de 0.0 a 1.0; padrão: 0.5). Um valor vazio ou não numérico é substituído pelo padrão.

### Cloudflare Turnstile

```env
CAPTCHA_DRIVER=turnstile
TURNSTILE_SITEKEY=your-site-key
TURNSTILE_SECRET=your-secret-key
```

Obtenha as chaves no [painel do Cloudflare Turnstile](https://dash.cloudflare.com/?to=/:account/turnstile).

## Uso

### Em formulários do Filament

```php
use Ddr\FilamentCaptcha\Forms\Components\Captcha;

public function form(Form $form): Form
{
    return $form
        ->schema([
            // ... outros campos
            Captcha::make('captcha'),
        ]);
}
```

### Escolher o driver

Para usar um driver diferente do padrão:

```php
Captcha::make('captcha')->driver('recaptcha_v2')
```

### Página de login personalizada

Crie uma página de login que estenda a do Filament:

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

Depois, registre a página no `AdminPanelProvider`:

```php
->login(\App\Filament\Pages\Auth\Login::class)
```

### Regra de validação

A regra de validação também funciona sozinha:

```php
use Ddr\FilamentCaptcha\Rules\Captcha;

$request->validate([
    'captcha' => ['required', new Captcha('hcaptcha')],
]);
```

## Modo de desenvolvimento

O campo muda de comportamento conforme as credenciais configuradas:

- **Sem site key**: o campo fica oculto e a validação é ignorada, e o formulário funciona sem configurar o captcha.
- **Com site key e sem secret key**: o widget aparece, mas a verificação no servidor é ignorada. Útil para testar a interface localmente.
- **Com as duas chaves**: fluxo completo, com verificação no servidor (produção). Se o provedor não responder, o captcha é recusado e a exceção é registrada pelo tratamento de exceções da aplicação.

## Personalização

### Publicar os arquivos

Você pode publicar e personalizar a configuração, as views e as traduções do pacote:

```bash
# Publica o arquivo de configuração
php artisan vendor:publish --tag="filament-captcha-config"

# Publica as views
php artisan vendor:publish --tag="filament-captcha-views"

# Publica as traduções
php artisan vendor:publish --tag="filament-captcha-translations"
```

### Personalizar as views

Depois de publicadas, as views ficam em `resources/views/vendor/filament-captcha/`. Você pode personalizar:

- **Widget de cada driver**: `resources/views/vendor/filament-captcha/drivers/*.blade.php`
- **Componente principal**: `resources/views/vendor/filament-captcha/forms/components/captcha.blade.php`

O Laravel passa a usar as views publicadas no lugar das originais do pacote.

### Personalizar a configuração

Depois de publicar a configuração, ajuste os drivers, as URLs de verificação e as demais opções em `config/captcha.php`.

### Criar um driver próprio

Estenda `SiteVerifyDriver` quando o provedor seguir o mesmo protocolo de verificação dos drivers do pacote (um POST com `secret`, `response` e `remoteip`, respondido com `success`). Para outro protocolo, estenda `CaptchaDriver` e escreva o `verify()`.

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

Registre o driver no método `boot()` de um service provider. A função recebe a configuração de `captcha.{nome}`:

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

Acrescente a configuração ao `config/captcha.php` publicado:

```php
'acme' => [
    'sitekey' => env('ACME_CAPTCHA_SITEKEY'),
    'secret' => env('ACME_CAPTCHA_SECRET'),
],
```

Depois, escolha o driver com `CAPTCHA_DRIVER=acme` ou `->driver('acme')`. A view desenha o widget e grava o token no estado do campo; use as views `resources/views/drivers/*.blade.php` do pacote como ponto de partida. Registrar um nome que já existe, como `hcaptcha`, substitui aquele driver.

## Comparação entre provedores

| Característica   | hCaptcha     | reCAPTCHA v2       | reCAPTCHA v3       | Turnstile    |
| ---------------- | ------------ | ------------------ | ------------------ | ------------ |
| Foco em privacidade | ✅           | ❌                 | ❌                 | ✅           |
| Interação do usuário | ✅ Caixa de seleção  | ✅ Caixa de seleção        | ❌ Invisível       | ⚡ Inteligente     |
| Por pontuação    | ❌           | ❌                 | ✅                 | ❌           |
| Plano gratuito   | ✅ Ilimitado | ✅ 1M/mês        | ✅ 1M/mês        | ✅ Ilimitado |
| Conforme o GDPR  | ✅           | ⚠️ Exige configuração | ⚠️ Exige configuração | ✅           |

## Testes

```bash
composer test          # Roda os testes
composer lint          # Verifica o estilo do código
composer lint:fix      # Corrige o estilo do código
composer analyse       # Roda a análise estática
composer test:coverage # Mede linhas e branches (PHP 8.4+)
composer test:mutation # Roda a mutação (exige PCOV ou Xdebug)
composer check         # Roda todas as checagens
```

## Licença

Licença MIT. Veja o [arquivo de licença](LICENSE).
