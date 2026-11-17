<?php

namespace App\Enums;

enum Role: string
{
    case User = 'user';
    case Admin = 'admin';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
