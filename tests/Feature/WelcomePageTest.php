<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    public function test_the_home_page_loads_in_arabic(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('متحف المستقبل');
        $response->assertSee('dir="rtl"', false);
    }
}
