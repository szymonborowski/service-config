<?php

namespace SzymonBorowski\ServiceConfig\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SzymonBorowski\ServiceConfig\Enums\BackendType;

class BackendTypeTest extends TestCase
{
    #[Test]
    #[DataProvider('castProvider')]
    public function it_casts_values_correctly(BackendType $type, mixed $input, mixed $expected): void
    {
        $this->assertSame($expected, $type->cast($input));
    }

    public static function castProvider(): array
    {
        return [
            'bool true string' => [BackendType::Bool, '1', true],
            'bool false string' => [BackendType::Bool, '0', false],
            'bool true word' => [BackendType::Bool, 'true', true],
            'bool false word' => [BackendType::Bool, 'false', false],
            'int from string' => [BackendType::Int, '42', 42],
            'int from float string' => [BackendType::Int, '3.7', 3],
            'decimal from string' => [BackendType::Decimal, '3.14', 3.14],
            'decimal from int string' => [BackendType::Decimal, '5', 5.0],
            'text passthrough' => [BackendType::Text, 'hello', 'hello'],
            'text from number' => [BackendType::Text, '123', '123'],
        ];
    }

    #[Test]
    public function all_cases_have_string_values(): void
    {
        foreach (BackendType::cases() as $case) {
            $this->assertIsString($case->value);
        }
    }
}
