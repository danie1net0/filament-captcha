<?php

declare(strict_types=1);

use Ddr\FilamentCaptcha\Drivers\FakeDriver;

test('has a site key, so the field is displayed and validated', function (): void {
    expect((new FakeDriver([]))->getSiteKey())->toBe('fake-site-key');
});

test('answers as told, whatever the token', function (bool $approves): void {
    expect((new FakeDriver(['approves' => $approves]))->verify('any-token'))->toBe($approves);
})->with([true, false]);

test('renders an empty widget, without the script of a provider', function (): void {
    $driver = new FakeDriver([]);

    expect($driver->getScriptUrl())->toBe('')
        ->and(view($driver->getView())->render())->toBe("<div wire:ignore></div>\n");
});
