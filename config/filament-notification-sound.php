<?php

/*
 * Defaults for every panel that registers the plugin. Fluent methods called on
 * the plugin, such as ->volume(0.5), take priority over these values.
 */
return [
    /*
     * Enable or disable notification sounds
     */
    'enabled' => env('FILAMENT_NOTIFICATION_SOUND_ENABLED', true),
    /*
     * Path to the notification sound file
     */
    'sound_path' => env('FILAMENT_NOTIFICATION_SOUND_PATH', '/sounds/notification.mp3'),
    /*
     * Enable or disable notification badge animation
     */
    'show_animation' => env('FILAMENT_NOTIFICATION_SOUND_ANIMATION', true),
    /*
     * Volume level (0.0 to 1.0)
     */
    'volume' => env('FILAMENT_NOTIFICATION_SOUND_VOLUME', 1.0),
    /*
     * Custom selectors for notification badge detection
     * Leave empty to use defaults
     */
    'selectors' => [],
];
