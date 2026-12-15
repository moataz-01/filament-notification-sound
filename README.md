# Filament Notification Sound

![Filament Notification Sound Banner](art/banner.png)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/moataz-01/filament-notification-sound.svg?style=flat-square)](https://packagist.org/packages/moataz-01/filament-notification-sound)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/moataz-01/filament-notification-sound/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/moataz-01/filament-notification-sound/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/moataz-01/filament-notification-sound/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/moataz-01/filament-notification-sound/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/moataz-01/filament-notification-sound.svg?style=flat-square)](https://packagist.org/packages/moataz-01/filament-notification-sound)

Add sound notifications to your Filament database notifications. This package plays a sound when a new database notification is received in the Filament admin panel, with optional visual animation effects.

## Features

- 🔊 **Sound Notifications** - Play audio when new database notifications arrive
- 🎨 **Visual Animation** - Optional bell shake and "New Notification!" tooltip on the notification button
- 🔔 **Page Title Alert** - Flashes the unread count in the page title until the user clicks, taps or presses a key
- 🎛️ **Volume Control** - Adjustable volume levels (0.0 to 1.0)
- 🎵 **Custom Sounds** - Use your own notification sound files
- ⚙️ **Easy Configuration** - Fluent API for each panel, or a config file for all of them
- 🔇 **Enable/Disable** - Toggle the plugin on/off as needed
- 🌐 **Browser Compatibility** - Handles browser autoplay restrictions automatically
- 🎯 **Filament 4 OR 5 Ready** - Built for the latest Filament version

## Requirements

- PHP 8.2 or higher
- Laravel 12.x
- Filament 4.x || 5.x
- [Database notifications](https://filamentphp.com/docs/notifications/database-notifications) set up in your app

## Installation

You can install the package via composer:

```bash
composer require moataz-01/filament-notification-sound
```

Publish the default sound file to `public/sounds`. You need this step unless you use [your own sound](#custom-sound):

```bash
php artisan vendor:publish --tag="filament-notification-sound-sounds"
```

## Usage

Enable database notifications and register the plugin in your Filament Panel Provider:

```php
use Moataz01\FilamentNotificationSound\FilamentNotificationSoundPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->databaseNotifications()
        ->plugins([
            FilamentNotificationSoundPlugin::make(),
        ]);
}
```

If you have several panels, register the plugin on each one that should play sounds. Panels without it are not affected.

Filament checks for new notifications every 30 seconds by default, so the sound can play up to 30 seconds after a notification is sent. To check more often, set a shorter interval on the panel, for example `->databaseNotificationsPolling('10s')`.

## Configuration

### Fluent Methods

You can configure the plugin on each panel using the fluent methods:

```php
use Moataz01\FilamentNotificationSound\FilamentNotificationSoundPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            FilamentNotificationSoundPlugin::make()
                ->soundPath('/sounds/custom-notification.mp3') // Custom sound path
                ->volume(0.5) // Volume (0.0 to 1.0)
                ->showAnimation(true) // Show the bell shake and tooltip
                ->enabled(true), // Enable/disable the plugin
        ]);
}
```

### Config File

To set defaults for every panel that registers the plugin, publish the config file:

```bash
php artisan vendor:publish --tag="filament-notification-sound-config"
```

You can also set these values in your `.env` file:

```env
FILAMENT_NOTIFICATION_SOUND_ENABLED=true
FILAMENT_NOTIFICATION_SOUND_PATH=/sounds/notification.mp3
FILAMENT_NOTIFICATION_SOUND_ANIMATION=true
FILAMENT_NOTIFICATION_SOUND_VOLUME=1.0
```

Fluent methods take priority over the config file.

## Customization

### Custom Sound

To use a custom sound, place your audio file in the `public` directory (e.g., `public/sounds/my-sound.mp3`) and configure the plugin to use it:

```php
FilamentNotificationSoundPlugin::make()
    ->soundPath('/sounds/my-sound.mp3')
```

### Custom Notification Badge

The plugin finds Filament's own notification button in the topbar or sidebar. If you use a custom badge, pass the CSS selector of the element that contains the unread count:

```php
FilamentNotificationSoundPlugin::make()
    ->selectors(['.my-notification-badge'])
```

Your selectors replace the default ones. The plugin uses the first one that matches an element containing a number.

## Upgrading

After updating the package, publish its latest JavaScript and CSS:

```bash
php artisan filament:assets
```

You can skip this if your `composer.json` runs `php artisan filament:upgrade` after each update, because that command does it for you.

Since v1.0.4, the plugin only loads on panels that register it. If sounds stopped on a panel after updating, [register the plugin](#usage) on that panel.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Moataz](https://github.com/moataz-01)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
