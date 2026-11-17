<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Throwable;

/** Helpers for the Monday-to-Sunday weeks used by the planner and shopping list. */
class Week
{
    /** Monday of the week in ?week=2026-11-16, or of this week if missing or invalid. */
    public static function start(?string $value): CarbonImmutable
    {
        try {
            $date = $value ? CarbonImmutable::createFromFormat('!Y-m-d', $value) : null;
        } catch (Throwable) {
            $date = null;
        }

        return ($date ?: CarbonImmutable::today())->startOfWeek();
    }

    /** "16 – 22 Nov 2026" */
    public static function label(CarbonImmutable $start): string
    {
        $end = $start->addDays(6);

        return $start->month === $end->month
            ? $start->format('j').' – '.$end->format('j M Y')
            : $start->format('j M').' – '.$end->format('j M Y');
    }
}
