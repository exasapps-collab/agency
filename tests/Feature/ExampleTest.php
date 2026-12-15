<?php

namespace Tests\Feature;

use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_loads_successfully(): void
    {
        $this->seed(MasterDataSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('OMNA AGENCY')
            ->assertSee('Cruise Ship')
            ->assertSee('Hospitality')
            ->assertSee('Jl. Bypass Ngurah Rai No. 100')
            ->assertSee('hq@omna-agency.example')
            ->assertSee('+62 361 0000 100');
    }
}
