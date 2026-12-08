<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_shows_the_cad_pricing_bands(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('$399 CAD / month')
            ->assertSee('up to 2,000 sq ft')
            ->assertSee('$599 CAD / month')
            ->assertSee('2,001-5,000 sq ft')
            ->assertSee('over 5,000 sq ft')
            ->assertDontSee('USD');
    }

    public function test_unknown_pages_show_the_aesort_branded_not_found_title(): void
    {
        $this->get('/page-does-not-exist-qa')
            ->assertNotFound()
            ->assertSee('<title>404 - Page Not Found | Aesort</title>', false)
            ->assertDontSee('MG Mould ERP');
    }
}
