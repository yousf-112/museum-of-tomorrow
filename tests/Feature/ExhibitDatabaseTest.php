<?php

namespace Tests\Feature;

use App\Models\Exhibit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExhibitDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_store_a_historical_exhibit(): void
    {
        $exhibit = Exhibit::create([
            'title' => 'الحاسوب الشخصي',
            'category' => 'الحوسبة',
            'summary' => 'قطعة تاريخية تجريبية للتحقق من تخزين البيانات.',
            'story' => 'نص اختباري يوضح خلفية القطعة.',
            'evolution' => 'نص اختباري يوضح تطور القطعة.',
            'importance' => 'نص اختباري يوضح أهمية القطعة.',
            'image_path' => null,
            'exhibit_type' => 'historical',
        ]);

        $this->assertDatabaseHas('exhibits', [
            'id' => $exhibit->id,
            'title' => 'الحاسوب الشخصي',
            'exhibit_type' => 'historical',
        ]);
    }

    public function test_it_can_store_a_speculative_exhibit(): void
    {
        $exhibit = Exhibit::create([
            'title' => 'مدينة مستقبلية مستدامة',
            'category' => 'المدن المستقبلية',
            'summary' => 'تصور افتراضي يستخدم في اختبار نوع القطعة.',
            'story' => 'هذا محتوى اختباري وليس حقيقة علمية.',
            'evolution' => 'هذا محتوى اختباري وليس حقيقة علمية.',
            'importance' => 'هذا محتوى اختباري وليس حقيقة علمية.',
            'image_path' => null,
            'exhibit_type' => 'speculative',
        ]);

        $this->assertDatabaseHas('exhibits', [
            'id' => $exhibit->id,
            'exhibit_type' => 'speculative',
        ]);
    }
}
