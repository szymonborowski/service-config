<?php

namespace SzymonBorowski\ServiceConfig\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use SzymonBorowski\ServiceConfig\Contracts\SourceInterface;
use SzymonBorowski\ServiceConfig\Models\ConfigOption;
use SzymonBorowski\ServiceConfig\Source\EnableDisable;
use SzymonBorowski\ServiceConfig\Source\YesNo;
use SzymonBorowski\ServiceConfig\SourceResolver;
use SzymonBorowski\ServiceConfig\Tests\TestCase;

class SourceResolverTest extends TestCase
{
    private SourceResolver $resolver;

    protected function setUp(): void
    {
        parent::setUp();
        $this->resolver = app(SourceResolver::class);
    }

    #[Test]
    public function it_returns_empty_array_for_null_source(): void
    {
        $this->assertSame([], $this->resolver->resolve(null));
    }

    #[Test]
    public function it_resolves_fqcn_source_class(): void
    {
        $options = $this->resolver->resolve(YesNo::class);

        $this->assertCount(2, $options);
        $this->assertSame('1', $options[0]['value']);
        $this->assertSame('Yes', $options[0]['label']);
        $this->assertSame('0', $options[1]['value']);
        $this->assertSame('No', $options[1]['label']);
    }

    #[Test]
    public function it_resolves_enable_disable_source(): void
    {
        $options = $this->resolver->resolve(EnableDisable::class);

        $this->assertCount(2, $options);
        $this->assertSame('Enabled', $options[0]['label']);
        $this->assertSame('Disabled', $options[1]['label']);
    }

    #[Test]
    public function it_resolves_option_group_from_database(): void
    {
        ConfigOption::create(['option_group' => 'colors', 'value' => 'red', 'label' => 'Red', 'sort_order' => 1]);
        ConfigOption::create(['option_group' => 'colors', 'value' => 'blue', 'label' => 'Blue', 'sort_order' => 2]);
        ConfigOption::create(['option_group' => 'colors', 'value' => 'green', 'label' => 'Green', 'sort_order' => 3, 'is_active' => false]);

        $options = $this->resolver->resolve('option_group:colors');

        $this->assertCount(2, $options);
        $this->assertSame('red', $options[0]['value']);
        $this->assertSame('blue', $options[1]['value']);
    }

    #[Test]
    public function it_returns_empty_array_for_nonexistent_option_group(): void
    {
        $this->assertSame([], $this->resolver->resolve('option_group:nonexistent'));
    }

    #[Test]
    public function it_throws_for_invalid_source_class(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->resolver->resolve(\stdClass::class);
    }
}
