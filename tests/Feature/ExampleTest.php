<?php

namespace Tests\Feature;

<<<<<<< HEAD
// use Illuminate\Foundation\Testing\RefreshDatabase;
=======
>>>>>>> ari
use Tests\TestCase;

class ExampleTest extends TestCase
{
<<<<<<< HEAD
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
=======
    public function test_homepage_redirects_to_supplier_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('supplier.index'));
>>>>>>> ari
    }
}
