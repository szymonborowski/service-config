<?php

namespace SzymonBorowski\ServiceConfig\Source;

use SzymonBorowski\ServiceConfig\Contracts\SourceInterface;

class EnableDisable implements SourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '1', 'label' => 'Enabled'],
            ['value' => '0', 'label' => 'Disabled'],
        ];
    }
}
