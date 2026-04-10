<?php

namespace SzymonBorowski\ServiceConfig\Source;

use SzymonBorowski\ServiceConfig\Contracts\SourceInterface;

class YesNo implements SourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '1', 'label' => 'Yes'],
            ['value' => '0', 'label' => 'No'],
        ];
    }
}
