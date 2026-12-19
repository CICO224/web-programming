<?php

namespace App\Enums;

enum MealType: string
{
    case Lunch = 'lunch';
    case Dinner = 'dinner';

    public function label(): string
    {
        return __(ucfirst($this->value));
    }
}
