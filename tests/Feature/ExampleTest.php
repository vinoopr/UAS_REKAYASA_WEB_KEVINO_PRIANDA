<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_public_catalog_has_helpful_message(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada kegiatan yang ditambahkan.');
    }
}
