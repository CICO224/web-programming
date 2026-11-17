<?php

namespace App\Enums;

/**
 * Units an ingredient amount can be measured in.
 *
 * Keeping units in a fixed list (instead of free text) is what lets the
 * shopping list add amounts together, e.g. 200 g + 300 g = 500 g.
 */
enum Unit: string
{
    case Gram = 'g';
    case Kilogram = 'kg';
    case Milliliter = 'ml';
    case Liter = 'l';
    case Teaspoon = 'tsp';
    case Tablespoon = 'tbsp';
    case Cup = 'cup';
    case Piece = 'pcs';
    case Clove = 'clove';
    case Slice = 'slice';
    case Can = 'can';
    case Pinch = 'pinch';

    public function label(): string
    {
        return match ($this) {
            self::Gram => 'gram (g)',
            self::Kilogram => 'kilogram (kg)',
            self::Milliliter => 'milliliter (ml)',
            self::Liter => 'liter (l)',
            self::Teaspoon => 'teaspoon (tsp)',
            self::Tablespoon => 'tablespoon (tbsp)',
            self::Cup => 'cup',
            self::Piece => 'piece (pcs)',
            self::Clove => 'clove',
            self::Slice => 'slice',
            self::Can => 'can',
            self::Pinch => 'pinch',
        };
    }

    /**
     * The base unit and multiplier, so kg can be added to g and l to ml.
     *
     * @return array{0: self, 1: int}
     */
    public function toBase(): array
    {
        return match ($this) {
            self::Kilogram => [self::Gram, 1000],
            self::Liter => [self::Milliliter, 1000],
            default => [$this, 1],
        };
    }
}
