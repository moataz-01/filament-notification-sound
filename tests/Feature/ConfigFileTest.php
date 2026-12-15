<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Js;
use Moataz01\FilamentNotificationSound\FilamentNotificationSoundPlugin;

function renderPanelScripts(FilamentNotificationSoundPlugin $plugin): string
{
    $panel = Panel::make()->id('admin')->plugins([$plugin]);

    Filament::setCurrentPanel($panel);
    $panel->boot();

    return FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml();
}

it('uses the config file values when no fluent methods are called', function () {
    config()->set('filament-notification-sound', [
        'enabled' => true,
        'sound_path' => '/sounds/from-config.mp3',
        'show_animation' => false,
        'volume' => 0.3,
        'selectors' => ['.config-badge'],
    ]);

    expect(renderPanelScripts(FilamentNotificationSoundPlugin::make()))
        ->toContain(Js::from([
            'soundPath' => '/sounds/from-config.mp3',
            'showAnimation' => false,
            'volume' => 0.3,
            'selectors' => ['.config-badge'],
        ])->toHtml());
});

it('gives fluent methods priority over the config file', function () {
    config()->set('filament-notification-sound', [
        'enabled' => true,
        'sound_path' => '/sounds/from-config.mp3',
        'show_animation' => true,
        'volume' => 0.3,
        'selectors' => ['.config-badge'],
    ]);

    $plugin = FilamentNotificationSoundPlugin::make()
        ->showAnimation(false)
        ->volume(0.0)
        ->selectors([]);

    expect(renderPanelScripts($plugin))
        ->toContain(Js::from([
            'soundPath' => '/sounds/from-config.mp3',
            'showAnimation' => false,
            'volume' => 0.0,
            'selectors' => [],
        ])->toHtml());
});

it('can be disabled from the config file', function () {
    config()->set('filament-notification-sound.enabled', false);

    expect(renderPanelScripts(FilamentNotificationSoundPlugin::make()))
        ->not->toContain('filamentNotificationSoundConfig');
});

it('can be enabled on a panel when the config file disables it', function () {
    config()->set('filament-notification-sound.enabled', false);

    expect(renderPanelScripts(FilamentNotificationSoundPlugin::make()->enabled()))
        ->toContain('filamentNotificationSoundConfig');
});

it('converts string values from environment variables', function () {
    config()->set('filament-notification-sound.volume', '0.5');
    config()->set('filament-notification-sound.show_animation', '0');

    expect(renderPanelScripts(FilamentNotificationSoundPlugin::make()))
        ->toContain(Js::from([
            'soundPath' => '/sounds/notification.mp3',
            'showAnimation' => false,
            'volume' => 0.5,
            'selectors' => [],
        ])->toHtml());
});
