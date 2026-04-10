<?php

namespace SzymonBorowski\ServiceConfig\Contracts;

interface SourceInterface
{
    /** @return array<array{value: string, label: string}> */
    public function toOptionArray(): array;
}
