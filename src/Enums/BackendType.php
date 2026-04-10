<?php

namespace SzymonBorowski\ServiceConfig\Enums;

enum BackendType: string
{
    case Bool = 'bool';
    case Int = 'int';
    case Decimal = 'decimal';
    case Text = 'text';

    public function cast(mixed $value): mixed
    {
        return match ($this) {
            self::Bool => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            self::Int => (int) $value,
            self::Decimal => (float) $value,
            self::Text => (string) $value,
        };
    }
}
