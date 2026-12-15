<?php

namespace Moataz01\FilamentNotificationSound;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Concerns\EvaluatesClosures;
use Filament\Support\Facades\FilamentAsset;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class FilamentNotificationSoundPlugin implements Plugin
{
    use EvaluatesClosures;

    // Options left as null fall back to the config file.
    protected string | Closure | null $soundPath = null;

    protected bool | Closure | null $enabled = null;

    protected bool | Closure | null $showAnimation = null;

    protected float | Closure | null $volume = null;

    protected array | Closure | null $selectors = null;

    public function getId(): string
    {
        return 'filament-notification-sound';
    }

    public function register(Panel $panel): void
    {
        if (! $this->resolveOption($this->enabled, 'enabled')) {
            return;
        }

        $panelId = $panel->getId();

        $panel->renderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => $this->isCurrentPanel($panelId)
                ? $this->renderStyles()
                : '',
        );

        $panel->renderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => $this->isCurrentPanel($panelId)
                ? $this->renderScripts()
                : '',
        );
    }

    protected function resolveOption(mixed $value, string $configKey): mixed
    {
        return $this->evaluate($value) ?? config("filament-notification-sound.{$configKey}");
    }

    protected function isCurrentPanel(string $panelId): bool
    {
        $currentPanel = filament()->getCurrentPanel();

        return $currentPanel === null || $currentPanel->getId() === $panelId;
    }

    protected function renderStyles(): string
    {
        return collect(FilamentAsset::getStyles([FilamentNotificationSoundServiceProvider::$name]))
            ->map(fn (Css $asset): string => $asset->getHtml()->toHtml())
            ->implode("\n");
    }

    protected function renderScripts(): string
    {
        $configScript = Blade::render(
            '<script>window.filamentNotificationSoundConfig = @js($config)</script>',
            [
                'config' => [
                    'soundPath' => $this->resolveOption($this->soundPath, 'sound_path'),
                    'showAnimation' => (bool) $this->resolveOption($this->showAnimation, 'show_animation'),
                    'volume' => (float) $this->resolveOption($this->volume, 'volume'),
                    'selectors' => $this->resolveOption($this->selectors, 'selectors'),
                ],
            ]
        );

        $assetScripts = collect(FilamentAsset::getScripts([FilamentNotificationSoundServiceProvider::$name]))
            ->map(fn (Js $asset): string => $asset->getHtml()->toHtml())
            ->implode("\n");

        return implode("\n", array_filter([
            $configScript,
            $assetScripts,
        ]));
    }

    public function boot(Panel $panel): void
    {
        // Plugin boot logic (if needed)
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static */
        return filament(app(static::class)->getId());
    }

    // Fluent configuration methods
    public function soundPath(string | Closure $path): static
    {
        $this->soundPath = $path;

        return $this;
    }

    public function enabled(bool | Closure $condition = true): static
    {
        $this->enabled = $condition;

        return $this;
    }

    public function showAnimation(bool | Closure $show = true): static
    {
        $this->showAnimation = $show;

        return $this;
    }

    public function volume(float | Closure $volume): static
    {
        $this->volume = $volume;

        return $this;
    }

    public function selectors(array | Closure $selectors): static
    {
        $this->selectors = $selectors;

        return $this;
    }
}
