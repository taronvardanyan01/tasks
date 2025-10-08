<?php

namespace App\Enums;

enum UserPosition: string
{
    case MANAGER = 'manager';
    case DEVELOPER = 'developer';
    case TESTER = 'tester';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::MANAGER => 'Manager',
            self::DEVELOPER => 'Developer', 
            self::TESTER => 'Tester',
        };
    }
}