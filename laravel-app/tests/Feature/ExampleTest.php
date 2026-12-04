<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_displays_the_otogap_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('OtoGap');
        $response->assertSee('Temukan Bengkel Terbaik');
    }
}
