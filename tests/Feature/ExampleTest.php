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

    public function test_cv_page_renders_without_a_server_error(): void
    {
        $response = $this->get('/cv');

        $response->assertOk();
        $response->assertSee('Profile Summary');
        $response->assertSee('Experience');
        $response->assertSee('January 18, 2007');
        $response->assertSee('Cambodian');
        $response->assertSee('Female');
    }
}
