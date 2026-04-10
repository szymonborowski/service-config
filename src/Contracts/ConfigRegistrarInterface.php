<?php

namespace SzymonBorowski\ServiceConfig\Contracts;

interface ConfigRegistrarInterface
{
    public function register(array $definitions): void;
}
