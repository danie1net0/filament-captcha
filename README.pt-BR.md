# Filament Captcha

[![Latest Version](https://img.shields.io/packagist/v/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![Total Downloads](https://img.shields.io/packagist/dt/ddr/filament-captcha.svg?style=flat-square)](https://packagist.org/packages/ddr/filament-captcha)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3Atests+branch%3Amaster)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/danie1net0/filament-captcha/code-style.yml?branch=master&label=code%20style&style=flat-square)](https://github.com/danie1net0/filament-captcha/actions?query=workflow%3A"code-style"+branch%3Amaster)
[![License](https://img.shields.io/github/license/danie1net0/filament-captcha.svg?style=flat-square)](https://github.com/danie1net0/filament-captcha/blob/master/LICENSE)

**Idiomas:** [English](README.md) | Português

Captcha para formulários do Filament com vários provedores: hCaptcha, reCAPTCHA v2, reCAPTCHA v3 e Cloudflare Turnstile.

📖 **[Leia a documentação](https://danie1net0.github.io/filament-captcha/pt-BR/)**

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

O widget pede o token com a ação `submit`, e um token emitido para outra ação é recusado. Para usar outro nome, defina `RECAPTCHA_V3_ACTION`. Se você publicou a view do reCAPTCHA v3 e mudou a ação nela, defina o mesmo nome aqui.

### Cloudflare Turnstile

```env
CAPTCHA_DRIVER=turnstile
TURNSTILE_SITEKEY=your-site-key
TURNSTILE_SECRET=your-secret-key
```

Obtenha as chaves no [painel do Cloudflare Turnstile](https://dash.cloudflare.com/?to=/:account/turnstile).

### Tempo limite

`CAPTCHA_TIMEOUT` limita quantos segundos o servidor espera pelo provedor (padrão: 5). Depois disso, o captcha é recusado.

Se você publicou o `config/captcha.php` antes de essas opções existirem, acrescente `timeout` (e `action`, no reCAPTCHA v3) ao seu driver para mudá-las. Sem elas, valem os padrões.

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

### Aparência

```php
Captcha::make('captcha')
    ->theme('dark')
    ->size('compact')
    ->language('pt-BR')
```

Os valores vão para o provedor como estão, e cada método também aceita uma closure. O que você não definir segue o padrão do provedor.

| Opção      | hCaptcha            | reCAPTCHA v2        | reCAPTCHA v3      | Turnstile                       |
| ---------- | ------------------- | ------------------- | ----------------- | ------------------------------- |
| `theme`    | `light`, `dark`     | `light`, `dark`     | -                 | `auto`, `light`, `dark`         |
| `size`     | `normal`, `compact` | `normal`, `compact` | -                 | `normal`, `flexible`, `compact` |
| `language` | ✅                  | ✅ Página inteira   | ✅ Página inteira | ✅                              |

O Google define o idioma ao carregar o script, então o primeiro campo reCAPTCHA da página decide o idioma dos demais.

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

#### Autenticação em duas etapas

Com a autenticação em duas etapas do Filament 4 e 5, o formulário de login é validado de novo junto com o código, e o token do captcha já foi usado na primeira etapa. Dispense o captcha na segunda, ou quem usa duas etapas não consegue entrar:

```php
Captcha::make('captcha')
    ->hiddenLabel()
    ->hidden(fn (): bool => $this->isSubmittingMultiFactorChallenge()),
```

O Filament só considera que é a segunda etapa enquanto os dados do login forem os já aprovados; se o e-mail ou a senha mudar, o captcha volta a ser exigido.

### Regra de validação

A regra de validação também funciona sozinha:

```php
use Ddr\FilamentCaptcha\Rules\Captcha;

$request->validate([
    'captcha' => ['required', new Captcha('hcaptcha')],
]);
```

### Renovação do token

Os provedores aceitam cada token uma única vez. Depois de cada verificação, o campo obtém outro token, e o visitante pode enviar o formulário de novo: o hCaptcha e o reCAPTCHA v2 voltam a ficar desmarcados; o Turnstile e o reCAPTCHA v3 se renovam sozinhos. O token do reCAPTCHA v3, que vence em dois minutos, também é renovado enquanto a página está aberta.

Views publicadas antes desse comportamento não renovam o token: publique-as de novo.

### Testar os seus formulários

`Captcha::fake()` substitui todos os drivers, e nenhuma requisição é enviada ao provedor. O campo continua obrigatório, e qualquer valor é aceito:

```php
use Ddr\FilamentCaptcha\Forms\Components\Captcha;

Captcha::fake();

Livewire::test(Login::class)
    ->fillForm(['email' => $user->email, 'password' => 'password', 'captcha' => 'any-token'])
    ->call('authenticate')
    ->assertHasNoFormErrors();
```

Use `Captcha::fake(approves: false)` para testar um captcha recusado. Para simular a regra de validação sem o campo, chame `resolve(CaptchaManager::class)->fake()`.

## Modo de desenvolvimento

O campo muda de comportamento conforme as credenciais configuradas:

- **Sem site key**: o campo fica oculto e a validação é ignorada, e o formulário funciona sem configurar o captcha.
- **Com site key e sem secret key**: o widget aparece, mas a verificação no servidor é ignorada. Útil para testar a interface localmente. Em produção, cada verificação ignorada registra um aviso no log.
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

Para obter outro token depois de cada verificação, escute o evento do campo na view:

```blade
<div
  wire:ignore
  x-on:{{ $getTokenSpentEvent() }}.window="renewToken()"
  x-data="{/* ... */}"
></div>
```

## Comparação entre provedores

| Característica       | hCaptcha         | reCAPTCHA v2            | reCAPTCHA v3            | Turnstile                           |
| -------------------- | ---------------- | ----------------------- | ----------------------- | ----------------------------------- |
| Interação do usuário | Caixa de seleção | Caixa de seleção        | Nenhuma                 | Em geral, nenhuma                   |
| Desafio de imagens   | Sim              | Sim                     | Não                     | Não                                 |
| Por pontuação        | Não              | Não                     | Sim                     | Não                                 |
| Plano gratuito       | Plano Basic      | 10.000 conferências/mês | 10.000 conferências/mês | Conferências ilimitadas, 20 widgets |

O limite do reCAPTCHA soma a v2 e a v3, na organização toda. Os planos mudam: [Escolher um provedor](https://danie1net0.github.io/filament-captcha/pt-BR/docs/providers/choosing) aponta para a página de cada um.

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
