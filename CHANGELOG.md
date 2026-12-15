# Changelog

All notable changes to `filament-notification-sound` will be documented in this file.

## v1.0.5 - 2026-12-15

The plugin now reads its config file. Until now, changing a value in `config/filament-notification-sound.php` or its `.env` variables had no effect. Fluent methods such as `->volume(0.5)` still work and take priority.

### Before You Update

Check any values you changed earlier in the published config file or in `.env`, because they now take effect. For example, `FILAMENT_NOTIFICATION_SOUND_ENABLED=false` now turns the sound off.

The README also has new setup and upgrade instructions.

### What's Changed

* fix(ci): repair release, changelog and Dependabot auto-merge workflows by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/30
* chore(deps-dev): bump baseline-browser-mapping from 2.9.19 to 2.11.44 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/27
* chore(deps): bump shivammathur/setup-php from 2.37.2 to 2.40.0 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/20
* chore(deps-dev): bump autoprefixer from 10.4.22 to 10.7.1 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/24
* chore(deps): bump stefanzweifel/git-auto-commit-action from 7.2.0 to 7.3.1 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/21
* chore(deps-dev): bump @tailwindcss/postcss from 4.1.17 to 4.3.5 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/26
* chore(deps-dev): bump postcss-import from 16.1.1 to 17.0.1 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/28
* chore(deps): bump softprops/action-gh-release from 3.0.1 to 3.0.5 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/22
* ci: build assets on every pull request by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/31
* docs: add v1.0.4 changelog entry by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/32
* docs: add v1.0.1 to v1.0.3 changelog entries by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/33
* fix: read options from the config file by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/34

**Full Changelog**: https://github.com/moataz-01/filament-notification-sound/compare/v1.0.4...v1.0.5

## v1.0.4 - 2026-12-15

### What's Changed

* chore: implement automated CI/CD workflows and configure PHPStan igno… by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/10
* Plump security by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/11
* chore(deps): bump softprops/action-gh-release from 2.6.2 to 3.0.1 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/12
* chore(deps): bump dependabot/fetch-metadata from 2.4.0 to 3.1.0 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/13
* chore(deps): bump ramsey/composer-install from 3.2.1 to 4.0.0 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/15
* chore(deps): bump stefanzweifel/git-auto-commit-action from 6.0.1 to 7.2.0 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/16
* chore(dependabot): cover npm ecosystem with 3-day cooldown by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/19
* fix: ignore non-notification icon button badges (#9) by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/18
* fix: scope notification sound assets to registered panels (#8) by @moataz-01 in https://github.com/moataz-01/filament-notification-sound/pull/17
* chore(deps): bump actions/checkout from 4.3.1 to 7.0.1 by @dependabot\[bot\] in https://github.com/moataz-01/filament-notification-sound/pull/23

### New Contributors

* @moataz-01 made their first contribution in https://github.com/moataz-01/filament-notification-sound/pull/10
* @dependabot\[bot\] made their first contribution in https://github.com/moataz-01/filament-notification-sound/pull/12

**Full Changelog**: https://github.com/moataz-01/filament-notification-sound/compare/v1.0.3...v1.0.4

## v1.0.3 - 2026-02-11

### What's Changed

* Now requires PHP 8.2 or higher (previously 8.1)
* Updated the development dependencies and CI workflows

**Full Changelog**: https://github.com/moataz-01/filament-notification-sound/compare/v1.0.2...v1.0.3

## v1.0.2 - 2026-02-10

### What's Changed

* Added support for Filament 5
* Dropped support for Filament 3
* Added a "New Notification!" tooltip on the notification button when a notification arrives
* Added a flashing page title with the unread count, which stops at the next click, key press or touch
* Replaced the pulse animation with a short bell shake

**Full Changelog**: https://github.com/moataz-01/filament-notification-sound/compare/v1.0.1...v1.0.2

## v1.0.1 - 2026-01-22

Fixed error caused by hasViews() when views directory doesn't exist

### What's Changed

* Remove view registration from package configuration by @souzajluiz in https://github.com/moataz-01/filament-notification-sound/pull/3

### New Contributors

* @souzajluiz made their first contribution in https://github.com/moataz-01/filament-notification-sound/pull/3

**Full Changelog**: https://github.com/moataz-01/filament-notification-sound/compare/v1.0.0...v1.0.1

## 1.0.0 - 2025-11-30

- Initial release
- Added sound notifications for Filament database notifications
- Configurable sound path, volume, and animation
