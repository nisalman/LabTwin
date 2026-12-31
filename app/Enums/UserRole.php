<?php

namespace App\Enums;

/** Stored in users.type. */
enum UserRole: int
{
    case User = 0;
    case Admin = 1;
    case Manager = 2;

    /** @return list<array{value: int, label: string}> */
    public static function options(): array
    {
        return array_map(fn (self $role) => ['value' => $role->value, 'label' => $role->name], self::cases());
    }
}
