<?php

namespace Database\\Seeders;

use App\\Models\\Exhibit;
use Illuminate\\Database\\Seeder;

class WorldWideWebExhibitSeeder extends Seeder
{
    public function run(): void
    {
        $attributes = [
            'title' => 'الشبكة العنكبوتية العالمية (World Wide Web)',
            'category' => 'الإنترنت والويب',
            'summary' => 'نظام معلومات مترابط أتاح الوصول إلى الصفحات والوثائق عبر الروابط التشعبية، وأصبح من أهم طرق مشاركة المعرفة على الإنترنت.',
            'story' => 'في مارس 1989، قدّم العالم البريطاني تيم بيرنرز-لي، أثناء عمله في CERN، مقترحاً لنظام يساعد الباحثين على تبادل المعلومات بين الحواسيب والمؤسسات المختلفة باستخدام الروابط التشعبية. وفي نوفمبر 1990، صيغ المقترح بصورة أكثر تحديداً بالتعاون مع زميله روبرت كايو. وبحلول نهاية عام 1990، كانت أول نسخة من المتصفح والخادم تعمل على حاسوب NeXT في CERN، واستضاف الخادم الموقع الأول info.cern.ch.',
            'evolution' => 'اعتمد الويب على مجموعة من التقنيات المترابطة: HTML لوصف بنية صفحات الويب، وHTTP لتبادل طلبات وموارد الصفحات، وURL لتحديد عناوين الموارد. وفي عام 1991 بدأ إتاحة المتصفح الأبسط Line Mode Browser لمجموعة أوسع من الحواسيب. وفي 30 أبريل 1993، أتاح CERN برمجيات الويب في المجال العام، فازداد انتشارها وتطورت المتصفحات من صفحات نصية بسيطة إلى مواقع متعددة الوسائط وتطبيقات تفاعلية تعمل على الحواسيب والهواتف.',
            'importance' => 'غيّرت الشبكة العنكبوتية طريقة الوصول إلى المعرفة ونشر المعلومات والتواصل والعمل والتعلم. ومن المهم التمييز بينها وبين الإنترنت: فالإنترنت هو البنية التي تربط الشبكات والأجهزة، أما الويب فهو أحد أنظمة المعلومات التي تعمل فوق هذه البنية ويستخدم الصفحات والروابط والمتصفحات. لذلك تمثل هذه القطعة خطوة محورية في انتقال الحوسبة من أجهزة منفردة إلى فضاء عالمي مترابط للمعلومات.',
            'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/CERN_NEXT_Server_2010-07-01.jpg',
            'image_credit' => 'Henry Mühlpfordt',
            'image_source_url' => 'https://commons.wikimedia.org/wiki/File:CERN_NEXT_Server_2010-07-01.jpg',
            'image_license' => 'CC BY-SA 3.0',
            'image_license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
            'exhibit_type' => 'historical',
        ];

        Exhibit::firstOrCreate(
            ['title' => $attributes['title']],
            $attributes
        );
    }
}
