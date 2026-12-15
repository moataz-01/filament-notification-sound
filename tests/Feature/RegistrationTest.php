<?php

use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Js;
use Moataz01\FilamentNotificationSound\FilamentNotificationSoundPlugin;
use Moataz01\FilamentNotificationSound\FilamentNotificationSoundServiceProvider;

it('can register plugin', function () {
    $plugin = FilamentNotificationSoundPlugin::make();

    expect($plugin)
        ->toBeInstanceOf(FilamentNotificationSoundPlugin::class)
        ->getId()->toBe('filament-notification-sound');
});

it('can configure plugin', function () {
    $plugin = FilamentNotificationSoundPlugin::make()
        ->soundPath('/custom/sound.mp3')
        ->volume(0.5)
        ->showAnimation(false);

    // We can't easily access protected properties, but we can verify the object is returned
    expect($plugin)->toBeInstanceOf(FilamentNotificationSoundPlugin::class);
});

it('registers assets as loaded on request so they are publishable without auto-injecting globally', function () {
    $package = FilamentNotificationSoundServiceProvider::$name;

    $scripts = FilamentAsset::getScripts([$package]);
    $styles = FilamentAsset::getStyles([$package]);

    expect($scripts)->toHaveCount(1)
        ->and($scripts[0]->isLoadedOnRequest())->toBeTrue()
        ->and($styles)->toHaveCount(1)
        ->and($styles[0]->isLoadedOnRequest())->toBeTrue();

    expect(FilamentAsset::renderScripts([$package]))
        ->not->toContain('filament-notification-sound.js');

    expect(FilamentAsset::renderStyles([$package]))
        ->not->toContain('filament-notification-sound.css');
});

it('does not render assets or config on panels without the plugin', function () {
    $panel = Panel::make()->id('unregistered');

    Filament::setCurrentPanel($panel);
    $panel->boot();

    expect(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml())
        ->not->toContain('filament-notification-sound.css');

    expect(FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml())
        ->not->toContain('filamentNotificationSoundConfig')
        ->not->toContain('filament-notification-sound.js');
});

it('renders styles, config, and script in order on panels with the plugin', function () {
    $panel = Panel::make()
        ->id('admin')
        ->plugins([
            FilamentNotificationSoundPlugin::make()
                ->soundPath('/sounds/custom.mp3')
                ->volume(0.4)
                ->showAnimation(false)
                ->selectors(['.custom-badge']),
        ]);

    Filament::setCurrentPanel($panel);
    $panel->boot();

    $stylesHtml = FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml();
    $bodyEndHtml = FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml();

    expect($stylesHtml)->toContain('filament-notification-sound.css');

    $expectedConfig = Js::from([
        'soundPath' => '/sounds/custom.mp3',
        'showAnimation' => false,
        'volume' => 0.4,
        'selectors' => ['.custom-badge'],
    ])->toHtml();

    expect($bodyEndHtml)
        ->toContain('window.filamentNotificationSoundConfig = ' . $expectedConfig)
        ->toContain('filament-notification-sound.js');

    expect(strpos($bodyEndHtml, 'window.filamentNotificationSoundConfig'))
        ->toBeLessThan(strpos($bodyEndHtml, 'filament-notification-sound.js'));
});

it('does not render assets or config when the plugin is disabled on a panel', function () {
    $panel = Panel::make()
        ->id('disabled')
        ->plugins([
            FilamentNotificationSoundPlugin::make()->enabled(false),
        ]);

    Filament::setCurrentPanel($panel);
    $panel->boot();

    expect(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml())
        ->not->toContain('filament-notification-sound.css');

    expect(FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml())
        ->not->toContain('filamentNotificationSoundConfig')
        ->not->toContain('filament-notification-sound.js');
});

it('isolates assets and config between panels in the same process', function () {
    $adminPanel = Panel::make()
        ->id('admin')
        ->plugins([
            FilamentNotificationSoundPlugin::make()
                ->soundPath('/sounds/admin.mp3'),
        ]);

    $secondaryPanel = Panel::make()
        ->id('secondary');

    $thirdPanel = Panel::make()
        ->id('third')
        ->plugins([
            FilamentNotificationSoundPlugin::make()
                ->soundPath('/sounds/third.mp3'),
        ]);

    Filament::setCurrentPanel($adminPanel);
    $adminPanel->boot();

    $adminConfig = Js::from([
        'soundPath' => '/sounds/admin.mp3',
        'showAnimation' => true,
        'volume' => 1.0,
        'selectors' => [],
    ])->toHtml();

    $thirdConfig = Js::from([
        'soundPath' => '/sounds/third.mp3',
        'showAnimation' => true,
        'volume' => 1.0,
        'selectors' => [],
    ])->toHtml();

    expect(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml())
        ->toContain('filament-notification-sound.css');
    expect(FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml())
        ->toContain($adminConfig)
        ->not->toContain($thirdConfig);

    Filament::setCurrentPanel($secondaryPanel);
    $secondaryPanel->boot();

    expect(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml())
        ->not->toContain('filament-notification-sound.css');
    expect(FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml())
        ->not->toContain('filamentNotificationSoundConfig')
        ->not->toContain('filament-notification-sound.js');

    Filament::setCurrentPanel($thirdPanel);
    $thirdPanel->boot();

    $thirdBodyEnd = FilamentView::renderHook(PanelsRenderHook::BODY_END)->toHtml();

    expect(FilamentView::renderHook(PanelsRenderHook::STYLES_AFTER)->toHtml())
        ->toContain('filament-notification-sound.css');
    expect($thirdBodyEnd)
        ->toContain($thirdConfig)
        ->not->toContain($adminConfig)
        ->and(substr_count($thirdBodyEnd, 'filament-notification-sound.js'))->toBe(1);
});
