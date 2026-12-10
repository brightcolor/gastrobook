<?php

declare(strict_types=1);

namespace App\Support;

use App\Mail\Layout\MailTheme;

/**
 * Farben der Tische in den Tischplänen aus config/swayy.php, jeweils mit der
 * Schriftfarbe, die auf der Fläche am besten lesbar ist.
 */
final class TableColors
{
    private const DARK_TEXT = '#1c1917';

    private const LIGHT_TEXT = '#ffffff';

    private const STATES = ['free', 'occupied', 'unsuitable', 'unavailable', 'no_show'];

    /**
     * @return array<string, array{background: string, text: string}>
     */
    public static function all(): array
    {
        $colors = [];
        foreach (self::STATES as $state) {
            $background = (string) config("swayy.ui.table_{$state}_color");
            $colors[$state] = [
                'background' => $background,
                'text' => MailTheme::contrast($background, self::LIGHT_TEXT) >= MailTheme::contrast($background, self::DARK_TEXT)
                    ? self::LIGHT_TEXT
                    : self::DARK_TEXT,
            ];
        }

        return $colors;
    }
}
