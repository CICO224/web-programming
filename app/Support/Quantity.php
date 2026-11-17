<?php

namespace App\Support;

use App\Enums\Unit;

/**
 * Turns stored amounts into friendly text: 0.5 -> "½", 1.25 -> "1¼",
 * (3, clove) -> "3 cloves". resources/js/app.js has the same logic for
 * the servings scaler, so keep the two in sync.
 */
class Quantity
{
    private const FRACTIONS = [
        '0.25' => '¼',
        '0.33' => '⅓',
        '0.5' => '½',
        '0.67' => '⅔',
        '0.75' => '¾',
    ];

    private const PLURAL_UNITS = [Unit::Clove, Unit::Slice, Unit::Can, Unit::Cup, Unit::Pinch];

    public static function number(float $value): string
    {
        $value = round($value, 2);
        $whole = (int) floor($value);
        $rest = (string) round($value - $whole, 2);

        if (isset(self::FRACTIONS[$rest])) {
            return ($whole ?: '').self::FRACTIONS[$rest];
        }

        // Large amounts like 1500 g read better without decimals.
        return $value >= 10
            ? (string) round($value)
            : rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    public static function format(?float $quantity, ?Unit $unit): string
    {
        if ($quantity === null) {
            return '';
        }

        if ($unit === null) {
            return self::number($quantity);
        }

        $unitText = $unit->value;
        if ($quantity > 1 && in_array($unit, self::PLURAL_UNITS, true)) {
            $unitText .= $unit === Unit::Pinch ? 'es' : 's';
        }

        return self::number($quantity).' '.$unitText;
    }
}
