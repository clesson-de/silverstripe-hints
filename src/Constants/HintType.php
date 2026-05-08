<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Hints\Constants;

/**
 * Defines the available alert types for the HintField.
 *
 * @package Clesson\Silverstripe\Hints
 * @subpackage Constants
 */
class HintType
{
    /** @var string Informational hint (blue). */
    public const INFO = 'info';

    /** @var string Warning hint (yellow). */
    public const WARNING = 'warning';

    /** @var string Danger/error hint (red). */
    public const DANGER = 'danger';

    /** @var string Success hint (green). */
    public const SUCCESS = 'success';

    /**
     * Returns all available hint types mapped to their translated labels.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::INFO    => _t(__CLASS__ . '.INFO', 'Info'),
            self::WARNING => _t(__CLASS__ . '.WARNING', 'Warning'),
            self::DANGER  => _t(__CLASS__ . '.DANGER', 'Danger'),
            self::SUCCESS => _t(__CLASS__ . '.SUCCESS', 'Success'),
        ];
    }

    /**
     * Returns the translated label for a given hint type value.
     * Falls back to the raw value if no label is found.
     *
     * @param mixed $value
     * @return string
     */
    public static function label(mixed $value): string
    {
        $options = self::options();

        return isset($options[$value]) ? $options[$value] : (string) $value;
    }
}

