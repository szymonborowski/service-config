<?php

namespace SzymonBorowski\ServiceConfig\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\Source\YesNo;
use SzymonBorowski\ServiceConfig\Tests\TestCase;

class ConfigDefinitionApiTest extends TestCase
{
    #[Test]
    public function it_lists_all_definitions(): void
    {
        ConfigDefinition::create([
            'path' => 'general/site/name',
            'label' => 'Site Name',
            'backend_type' => 'text',
            'frontend_type' => 'text',
        ]);
        ConfigDefinition::create([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
        ]);

        $response = $this->getJson('/api/config-definitions');

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['path' => 'general/site/name']);
        $response->assertJsonFragment(['path' => 'general/site/active']);
    }

    #[Test]
    public function it_shows_a_single_definition_with_options(): void
    {
        ConfigDefinition::create([
            'path' => 'general/site/active',
            'label' => 'Active',
            'backend_type' => 'bool',
            'frontend_type' => 'select',
            'source' => YesNo::class,
        ]);

        $response = $this->getJson('/api/config-definitions/general.site.active');

        $response->assertOk();
        $response->assertJsonFragment(['path' => 'general/site/active']);
        $response->assertJsonFragment(['backend_type' => 'bool']);
        $response->assertJsonCount(2, 'options');
    }

    #[Test]
    public function it_returns_404_for_nonexistent_definition(): void
    {
        $response = $this->getJson('/api/config-definitions/nonexistent.path');

        $response->assertNotFound();
    }
}
