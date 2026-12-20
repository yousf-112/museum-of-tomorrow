<?php

namespace Tests\Feature;

use App\Models\Exhibit;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExhibitExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_exhibits_have_timeline_and_gallery_content(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('exhibits', 6);

        $web = Exhibit::query()
            ->where('title', 'الشبكة العنكبوتية العالمية (World Wide Web)')
            ->firstOrFail();

        $this->assertIsArray($web->timeline);
        $this->assertNotEmpty($web->timeline);
        $this->assertIsArray($web->gallery);
        $this->assertNotEmpty($web->gallery);
        $this->assertSame('First_Web_Server.jpg', basename(parse_url($web->gallery[0]['image_path'], PHP_URL_PATH)));
    }

    public function test_detail_page_renders_timeline_gallery_and_related_exhibits(): void
    {
        $this->seed(DatabaseSeeder::class);

        $web = Exhibit::query()
            ->where('title', 'الشبكة العنكبوتية العالمية (World Wide Web)')
            ->firstOrFail();

        $response = $this->get('/exhibits/'.$web->id);

        $response->assertOk();
        $response->assertSee('رحلة القطعة عبر الزمن');
        $response->assertSee('معرض الصور');
        $response->assertSee('30 أبريل 1993');
        $response->assertSee('First_Web_Server.jpg');
        $response->assertSee('معروضات قد تهمك');
        $response->assertSee('IBM PC 5150 والحاسوب الشخصي');
        $response->assertSee('تطور الهواتف المحمولة');
        $response->assertSee('data-gallery-open', false);
        $response->assertSee('gallery-dialog', false);
    }

    public function test_detail_page_still_works_when_timeline_and_gallery_are_empty(): void
    {
        $exhibit = Exhibit::create([
            'title' => 'قطعة بلا معرض',
            'category' => 'اختبار',
            'summary' => 'ملخص.',
            'story' => 'قصة.',
            'evolution' => 'تطور.',
            'importance' => 'أهمية.',
            'exhibit_type' => 'historical',
            'timeline' => null,
            'gallery' => null,
        ]);

        $response = $this->get('/exhibits/'.$exhibit->id);

        $response->assertOk();
        $response->assertSee('قطعة بلا معرض');
        $response->assertDontSee('رحلة القطعة عبر الزمن');
        $response->assertDontSee('معرض الصور');
    }
}
