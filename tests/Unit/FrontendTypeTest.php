<?php

namespace SzymonBorowski\ServiceConfig\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SzymonBorowski\ServiceConfig\Enums\FrontendType;

class FrontendTypeTest extends TestCase
{
    #[Test]
    #[DataProvider('hasOptionsProvider')]
    public function it_correctly_reports_has_options(FrontendType $type, bool $expected): void
    {
        $this->assertSame($expected, $type->hasOptions());
    }

    public static function hasOptionsProvider(): array
    {
        return [
            'text' => [FrontendType::Text, false],
            'textarea' => [FrontendType::Textarea, false],
            'password' => [FrontendType::Password, false],
            'select' => [FrontendType::Select, true],
            'multiselect' => [FrontendType::Multiselect, true],
        ];
    }
}
