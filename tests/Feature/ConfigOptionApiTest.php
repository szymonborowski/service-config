<?php

namespace SzymonBorowski\ServiceConfig\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use SzymonBorowski\ServiceConfig\Models\ConfigOption;
use SzymonBorowski\ServiceConfig\Tests\TestCase;

class ConfigOptionApiTest extends TestCase
{
    #[Test]
    public function it_lists_options_for_a_group(): void
    {
        ConfigOption::create(['option_group' => 'colors', 'value' => 'red', 'label' => 'Red', 'sort_order' => 1]);
        ConfigOption::create(['option_group' => 'colors', 'value' => 'blue', 'label' => 'Blue', 'sort_order' => 2]);
        ConfigOption::create(['option_group' => 'sizes', 'value' => 'sm', 'label' => 'Small']);

        $response = $this->getJson('/api/config-options/colors');

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['value' => 'red']);
        $response->assertJsonFragment(['value' => 'blue']);
    }

    #[Test]
    public function it_creates_an_option(): void
    {
        $response = $this->postJson('/api/config-options/colors', [
            'value' => 'green',
            'label' => 'Green',
            'sort_order' => 3,
        ]);

        $response->assertCreated();
        $response->assertJsonFragment(['value' => 'green', 'label' => 'Green']);

        $this->assertDatabaseHas('config_options', [
            'option_group' => 'colors',
            'value' => 'green',
        ]);
    }

    #[Test]
    public function it_updates_an_option(): void
    {
        ConfigOption::create(['option_group' => 'colors', 'value' => 'red', 'label' => 'Red']);

        $response = $this->putJson('/api/config-options/colors/red', [
            'value' => 'red',
            'label' => 'Dark Red',
        ]);

        $response->assertOk();
        $response->assertJsonFragment(['label' => 'Dark Red']);
    }

    #[Test]
    public function it_deletes_an_option(): void
    {
        ConfigOption::create(['option_group' => 'colors', 'value' => 'red', 'label' => 'Red']);

        $response = $this->deleteJson('/api/config-options/colors/red');

        $response->assertNoContent();
        $this->assertDatabaseMissing('config_options', [
            'option_group' => 'colors',
            'value' => 'red',
        ]);
    }

    #[Test]
    public function it_validates_required_fields_on_create(): void
    {
        $response = $this->postJson('/api/config-options/colors', []);

        $response->assertUnprocessable();
    }
}
