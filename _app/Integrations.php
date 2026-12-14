<?php
declare(strict_types=1);

final class Integrations
{
    /** Paste trusted provider code in the appropriate slot. Each runs once per page. */
    public static function advertising(string $slot): void
    {
        if ($slot === 'head') {
            // Echo the ad network's loader here.
        }
        if ($slot === 'before-services') {
            // Echo the ad unit here. Empty slots occupy no space.
        }
    }

    /** Echo your widget snippet here. Optionally set window.openSiteChat to open it from Help. */
    public static function chat(): void
    {
    }
}
