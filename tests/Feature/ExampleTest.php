<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Menjalankan migration sebelum pengujian.
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        // Mengakses halaman utama.
        $response = $this->get('/');

        // Memastikan halaman berhasil dibuka.
        $response->assertStatus(200);
    }
}
