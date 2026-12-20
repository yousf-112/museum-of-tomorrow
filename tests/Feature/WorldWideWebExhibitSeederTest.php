<?php

namespace Tests\\Feature;

use Database\\Seeders\\WorldWideWebExhibitSeeder;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class WorldWideWebExhibitSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_adds_the_world_wide_web_exhibit_without_duplicates(): void
    {
        $this->seed(WorldWideWebExhibitSeeder::class);

        $this->assertDatabaseHas('exhibits', [
            'title' => 'الشبكة العنكبوتية العالمية (World Wide Web)',
            'category' => 'الإنترنت والويب',
            'exhibit_type' => 'historical',
            'image_credit' => 'Henry Mühlpfordt',
            'image_license' => 'CC BY-SA 3.0',
        ]);

        $this->assertDatabaseCount('exhibits', 1);

        $this->seed(WorldWideWebExhibitSeeder::class);

        $this->assertDatabaseCount('exhibits', 1);
    }
}
