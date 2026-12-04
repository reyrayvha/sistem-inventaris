<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_beranda_tampil(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertSee('Sistem Inventaris');
    }

    public function test_api_health(): void
    {
        $this->getJson('/api/health')->assertOk()->assertJsonPath('data.status', 'ok');
    }
}
