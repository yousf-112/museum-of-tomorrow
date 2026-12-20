<?php

namespace Tests\Feature;

use App\Models\Exhibit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExhibitPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_and_shows_an_empty_state_without_exhibits(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('متحف المستقبل');
        $response->assertSee('dir="rtl"', false);
        $response->assertSee('تُجهّز قاعات المتحف حالياً');
    }

    public function test_home_page_lists_exhibits_from_the_database(): void
    {
        $exhibit = $this->createExhibit([
            'title' => 'IBM PC 5150',
            'summary' => 'محطة مهمة في تاريخ الحوسبة الشخصية.',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('قاعة المعروضات');
        $response->assertSee('IBM PC 5150');
        $response->assertSee('محطة مهمة في تاريخ الحوسبة الشخصية.');
        $response->assertSee('/exhibits/'.$exhibit->id, false);
    }

    public function test_detail_page_shows_the_selected_exhibit_content_and_related_items(): void
    {
        $selected = $this->createExhibit([
            'title' => 'قطعة الاختبار المختارة',
            'story' => 'هذه قصة القطعة المختارة.',
            'evolution' => 'هذا وصف تطورها.',
            'importance' => 'هذا شرح أهميتها.',
        ]);

        $this->createExhibit(['title' => 'قطعة أخرى لا يجب عرضها']);

        $response = $this->get('/exhibits/'.$selected->id);

        $response->assertOk();
        $response->assertSee('قطعة الاختبار المختارة');
        $response->assertSee('هذه قصة القطعة المختارة.');
        $response->assertSee('هذا وصف تطورها.');
        $response->assertSee('هذا شرح أهميتها.');
        $response->assertSee('قطعة أخرى لا يجب عرضها');
    }

    public function test_missing_exhibit_returns_not_found(): void
    {
        $response = $this->get('/exhibits/9999');

        $response->assertNotFound();
        $response->assertSee('هذه القطعة غير موجودة في المتحف.');
        $response->assertSee('العودة إلى المعروضات');
    }

    public function test_speculative_exhibit_is_clearly_labelled(): void
    {
        $exhibit = $this->createExhibit([
            'title' => 'مدينة مستقبلية متخيلة',
            'exhibit_type' => 'speculative',
        ]);

        $response = $this->get('/exhibits/'.$exhibit->id);

        $response->assertOk();
        $response->assertSee('تصور مستقبلي متخيّل');
        $response->assertSee('هذه القطعة تصور مستقبلي متخيّل');
    }

    public function test_home_page_displays_photo_credit_and_license_with_each_card(): void
    {
        $this->createExhibit([
            'title' => 'قطعة بصورة مرخصة',
            'image_path' => 'https://example.test/exhibit.jpg',
            'image_credit' => 'Museum Photographer',
            'image_source_url' => 'https://example.test/source',
            'image_license' => 'CC BY 4.0',
            'image_license_url' => 'https://creativecommons.org/licenses/by/4.0/',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Museum Photographer');
        $response->assertSee('CC BY 4.0');
        $response->assertSee('https://creativecommons.org/licenses/by/4.0/');
    }

    public function test_image_attribution_is_visible_when_an_exhibit_has_a_photo(): void
    {
        $exhibit = $this->createExhibit([
            'image_path' => 'https://example.test/exhibit.jpg',
            'image_credit' => 'Photographer Name',
            'image_source_url' => 'https://example.test/source',
            'image_license' => 'CC BY 4.0',
            'image_license_url' => 'https://creativecommons.org/licenses/by/4.0/',
        ]);

        $response = $this->get('/exhibits/'.$exhibit->id);

        $response->assertOk();
        $response->assertSee('Photographer Name');
        $response->assertSee('CC BY 4.0');
        $response->assertSee('https://creativecommons.org/licenses/by/4.0/');
    }

    private function createExhibit(array $overrides = []): Exhibit
    {
        return Exhibit::create(array_merge([
            'title' => 'قطعة تجريبية',
            'category' => 'تقنية',
            'summary' => 'ملخص تجريبي للقطعة.',
            'story' => 'قصة تجريبية.',
            'evolution' => 'تطور تجريبي.',
            'importance' => 'أهمية تجريبية.',
            'image_path' => null,
            'image_credit' => null,
            'image_source_url' => null,
            'image_license' => null,
            'image_license_url' => null,
            'exhibit_type' => 'historical',
        ], $overrides));
    }
}
