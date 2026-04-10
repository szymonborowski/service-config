<?php

namespace SzymonBorowski\ServiceConfig\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use SzymonBorowski\ServiceConfig\Models\ConfigDefinition;
use SzymonBorowski\ServiceConfig\Source\YesNo;
use SzymonBorowski\ServiceConfig\Tests\TestCase;

class ConfigApiTest extends TestCase
{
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
    public function it_lists_all_config_values(): void
    {
        $this->createDefinition();

        $response = $this->getJson('/api/config');

        $response->assertOk();
        $response->assertJsonFragment(['general/site/name' => 'My Site']);
    }

    #[Test]
    public function it_gets_a_single_config_value(): void
    {
        $this->createDefinition();

        $response = $this->getJson('/api/config/general.site.name');

        $response->assertOk();
        $response->assertJson([
            'path' => 'general/site/name',
            'value' => 'My Site',
        ]);
    }

    #[Test]
    public function it_returns_404_for_nonexistent_path(): void
    {
        $response = $this->getJson('/api/config/nonexistent.path');

        $response->assertNotFound();
    }

    #[Test]
    public function it_sets_a_config_value(): void
    {
        $this->createDefinition();

        $response = $this->putJson('/api/config/general.site.name', [
            'value' => 'New Name',
        ]);

        $response->assertCreated();
        $response->assertJson([
            'path' => 'general/site/name',
            'value' => 'New Name',
        ]);
    }

    #[Test]
    public function it_deletes_a_config_value(): void
    {
        $this->createDefinition();

        $this->putJson('/api/config/general.site.name', ['value' => 'Custom']);
        $response = $this->deleteJson('/api/config/general.site.name');

        $response->assertNoContent();

        $this->getJson('/api/config/general.site.name')
            ->assertJson(['value' => 'My Site']);
    }

    #[Test]
    public function it_validates_required_value_on_store(): void
    {
        $this->createDefinition();

        $response = $this->putJson('/api/config/general.site.name', []);

        $response->assertUnprocessable();
    }
}
