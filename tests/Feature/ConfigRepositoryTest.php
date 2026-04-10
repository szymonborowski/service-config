<?php

namespace SzymonBorowski\ServiceConfig\Tests\Feature;

use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\Test;
use SzymonBorowski\ServiceConfig\Contracts\ConfigRepositoryInterface;
use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\Models\ConfigOption;
use SzymonBorowski\ServiceConfig\Source\YesNo;
use SzymonBorowski\ServiceConfig\Tests\TestCase;

class ConfigRepositoryTest extends TestCase
{
    private ConfigRepositoryInterface $config;

    protected function setUp(): void
    {
        parent::setUp();
        $this->config = app(ConfigRepositoryInterface::class);
    }

    private function createDefinition(array $overrides = []): ConfigDefinition
    {
        return ConfigDefinition::create([
            'path' => 'general/site/name',
            'label' => 'Site Name',
            'backend_type' => 'text',
            'frontend_type' => 'text',
            'default_value' => 'My Site',
            ...$overrides,
        ]);
    }

    #[Test]
    public function it_returns_default_when_no_value_set(): void
    {
        $this->createDefinition();

        $this->assertSame('My Site', $this->config->get('general/site/name'));
    }

    #[Test]
    public function it_returns_fallback_when_no_definition_exists(): void
    {
        $this->assertSame('fallback', $this->config->get('nonexistent/path', 'fallback'));
    }

    #[Test]
    public function it_sets_and_gets_a_value(): void
    {
        $this->createDefinition();

        $this->config->set('general/site/name', 'New Name');

        $this->assertSame('New Name', $this->config->get('general/site/name'));
    }

    #[Test]
    public function it_updates_existing_value(): void
    {
        $this->createDefinition();

        $this->config->set('general/site/name', 'First');
        $this->config->set('general/site/name', 'Second');

        $this->assertSame('Second', $this->config->get('general/site/name'));
    }

    #[Test]
    public function it_casts_boolean_values(): void
    {
        $this->createDefinition([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
            'default_value' => null,
        ]);

        $this->config->set('general/site/active', '1');

        $this->assertTrue($this->config->get('general/site/active'));
    }

    #[Test]
    public function it_casts_integer_values(): void
    {
        $this->createDefinition([
            'path' => 'general/site/max_posts',
            'label' => 'Max Posts',
            'backend_type' => 'int',
            'default_value' => null,
        ]);

        $this->config->set('general/site/max_posts', '25');

        $this->assertSame(25, $this->config->get('general/site/max_posts'));
    }

    #[Test]
    public function it_casts_decimal_values(): void
    {
        $this->createDefinition([
            'path' => 'general/site/rate',
            'label' => 'Rate',
            'backend_type' => 'decimal',
            'default_value' => null,
        ]);

        $this->config->set('general/site/rate', '3.14');

        $this->assertSame(3.14, $this->config->get('general/site/rate'));
    }

    #[Test]
    public function it_handles_multiselect_values(): void
    {
        ConfigOption::create(['option_group' => 'tags', 'value' => 'php', 'label' => 'PHP']);
        ConfigOption::create(['option_group' => 'tags', 'value' => 'js', 'label' => 'JavaScript']);
        ConfigOption::create(['option_group' => 'tags', 'value' => 'go', 'label' => 'Go']);

        $this->createDefinition([
            'path' => 'blog/post/tags',
            'label' => 'Tags',
            'backend_type' => 'text',
            'frontend_type' => 'multiselect',
            'source' => 'option_group:tags',
            'default_value' => null,
        ]);

        $this->config->set('blog/post/tags', ['php', 'js']);

        $this->assertSame(['php', 'js'], $this->config->get('blog/post/tags'));
    }

    #[Test]
    public function it_deletes_a_value_and_reverts_to_default(): void
    {
        $this->createDefinition();

        $this->config->set('general/site/name', 'Custom');
        $this->assertSame('Custom', $this->config->get('general/site/name'));

        $this->config->delete('general/site/name');
        $this->assertSame('My Site', $this->config->get('general/site/name'));
    }

    #[Test]
    public function it_returns_all_values(): void
    {
        $this->createDefinition();
        $this->createDefinition([
            'path' => 'general/site/desc',
            'label' => 'Description',
            'default_value' => 'Default desc',
        ]);

        $this->config->set('general/site/name', 'Test');

        $all = $this->config->all();

        $this->assertSame('Test', $all['general/site/name']);
        $this->assertSame('Default desc', $all['general/site/desc']);
    }

    #[Test]
    public function it_returns_definition(): void
    {
        $this->createDefinition();

        $definition = $this->config->getDefinition('general/site/name');

        $this->assertNotNull($definition);
        $this->assertSame('general/site/name', $definition->path);
        $this->assertSame('Site Name', $definition->label);
    }

    #[Test]
    public function it_returns_options_for_select_field(): void
    {
        $this->createDefinition([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
        ]);

        $options = $this->config->getOptions('general/site/active');

        $this->assertCount(2, $options);
    }

    #[Test]
    public function it_returns_empty_options_for_text_field(): void
    {
        $this->createDefinition();

        $this->assertSame([], $this->config->getOptions('general/site/name'));
    }

    #[Test]
    public function it_returns_meta_with_value_definition_and_options(): void
    {
        $this->createDefinition([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
            'default_value' => '1',
        ]);

        $meta = $this->config->getWithMeta('general/site/active');

        $this->assertArrayHasKey('value', $meta);
        $this->assertArrayHasKey('definition', $meta);
        $this->assertArrayHasKey('options', $meta);
        $this->assertTrue($meta['value']);
        $this->assertCount(2, $meta['options']);
    }

    #[Test]
    public function it_validates_against_definition_rules(): void
    {
        $this->createDefinition([
            'path' => 'general/site/email',
            'label' => 'Email',
            'validation_rules' => ['required', 'email'],
        ]);

        $this->expectException(ValidationException::class);

        $this->config->set('general/site/email', 'not-an-email');
    }

    #[Test]
    public function it_validates_select_value_against_options(): void
    {
        $this->createDefinition([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
        ]);

        $this->expectException(ValidationException::class);

        $this->config->set('general/site/active', 'invalid');
    }
}
