<?php

namespace SzymonBorowski\ServiceConfig\Enums;

enum FrontendType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Select = 'select';
    case Multiselect = 'multiselect';
    case Password = 'password';

    public function hasOptions(): bool
    {
        return match ($this) {
            self::Select, self::Multiselect => true,
            default => false,
        };
    }
}
