<?php

namespace Database\Seeders;

use App\Models\Exhibit;
use Illuminate\Database\Seeder;

class ExhibitEnhancementsSeeder extends Seeder
{
    public function run(): void
    {
        $content = [
            'IBM PC 5150 والحاسوب الشخصي' => [
                'timeline' => [
                    [
                        'date' => '12 أغسطس 1981',
                        'title' => 'إعلان IBM PC 5150',
                        'description' => 'أعلنت IBM عن حاسوبها الشخصي Model 5150 بمعالج Intel 8088، في محطة ساعدت على ترسيخ منصة PC في سوق الحوسبة.',
                    ],
                    [
                        'date' => '1983',
                        'title' => 'ظهور أول نسخة متوافقة تجارياً',
                        'description' => 'قدمت Compaq أحد أوائل الحواسيب المتوافقة مع بنية IBM PC، وبدأت منظومة الأجهزة المتوافقة بالتوسع.',
                    ],
                    [
                        'date' => '1984',
                        'title' => 'تطور عائلة IBM PC',
                        'description' => 'ظهرت أجهزة لاحقة مثل IBM PC/AT، مع تحسينات في المعالجة والذاكرة والتخزين.',
                    ],
                    [
                        'date' => 'اليوم',
                        'title' => 'منصة الحوسبة الشخصية الحديثة',
                        'description' => 'تطورت الحواسيب الشخصية إلى أجهزة متنوعة تستخدم في العمل والتعليم والإبداع والاتصال.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/IBM_PC_5150.jpg',
                        'alt' => 'حاسوب IBM PC 5150 مع شاشة أحادية اللون ولوحة مفاتيح',
                        'caption' => 'حاسوب IBM PC 5150',
                        'credit' => 'Boffy b',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:IBM_PC_5150.jpg',
                        'license' => 'CC BY-SA 3.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Ibm5150mobo1984black.jpg',
                        'alt' => 'اللوحة الأم لحاسوب IBM PC من عام 1984',
                        'caption' => 'اللوحة الأم لحاسوب IBM PC، 1984',
                        'credit' => 'Oligopolism',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Ibm5150mobo1984black.jpg',
                        'license' => 'CC0 1.0',
                        'license_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                    ],
                ],
            ],
            'تطور الهواتف المحمولة' => [
                'timeline' => [
                    [
                        'date' => '3 أبريل 1973',
                        'title' => 'أول عرض عملي لهاتف خلوي محمول',
                        'description' => 'أجرى مارتن كوبر من Motorola مكالمة هاتفية باستخدام نموذج محمول باليد، في خطوة بارزة بتاريخ الاتصالات المحمولة.',
                    ],
                    [
                        'date' => '1983',
                        'title' => 'اعتماد DynaTAC 8000X',
                        'description' => 'حصل هاتف Motorola DynaTAC 8000X على الموافقة التنظيمية الأمريكية، بعد سنوات من التطوير.',
                    ],
                    [
                        'date' => '1984',
                        'title' => 'بداية الإتاحة التجارية',
                        'description' => 'دخل DynaTAC 8000X مرحلة البيع التجاري، وكان جهازاً كبيراً ومكلفاً مقارنة بالهواتف الحديثة.',
                    ],
                    [
                        'date' => '1989',
                        'title' => 'ظهور MicroTAC',
                        'description' => 'قدمت Motorola تصميماً أصغر وأكثر قابلية للحمل، عكس استمرار تصغير الأجهزة وتحسين سهولة الاستخدام.',
                    ],
                    [
                        'date' => '2007 وما بعده',
                        'title' => 'عصر الهواتف الذكية',
                        'description' => 'جمعت الهواتف الذكية الاتصال والإنترنت والتصوير والتطبيقات في أجهزة متعددة الاستخدامات.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/DynaTAC8000X.jpg',
                        'alt' => 'هاتف Motorola DynaTAC 8000X من عام 1984',
                        'caption' => 'Motorola DynaTAC 8000X، 1984',
                        'credit' => 'Redrum0486',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:DynaTAC8000X.jpg',
                        'license' => 'CC BY-SA 3.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/MicroTAC.jpg',
                        'alt' => 'هاتف Motorola MicroTAC 9800X من عام 1989',
                        'caption' => 'Motorola MicroTAC 9800X، 1989',
                        'credit' => 'Redrum0486',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:MicroTAC.jpg',
                        'license' => 'CC BY-SA 3.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                    ],
                ],
            ],
            'Unimate والروبوتات الصناعية' => [
                'timeline' => [
                    [
                        'date' => '1954',
                        'title' => 'فكرة الذراع القابل للبرمجة',
                        'description' => 'عمل جورج ديفول على مفهوم نقل المواد آلياً وفق تسلسل أوامر مبرمج، وهو أساس مهم في تطوير الروبوتات الصناعية.',
                    ],
                    [
                        'date' => '1961',
                        'title' => 'بدء عمل Unimate في مصنع General Motors',
                        'description' => 'بدأ Unimate العمل في بيئة صناعية، ونفذ مهاماً متكررة في مناولة القطع المعدنية المصبوبة.',
                    ],
                    [
                        'date' => '1983',
                        'title' => 'جيل Unimate 500 PUMA',
                        'description' => 'ظهرت أجيال لاحقة من الروبوتات الصناعية، ومنها Unimate 500 PUMA المعروض في مجموعات متحفية.',
                    ],
                    [
                        'date' => 'اليوم',
                        'title' => 'روبوتات أكثر حساسية ومرونة',
                        'description' => 'تستخدم المصانع روبوتات مدعومة بالحساسات والرؤية الحاسوبية والتحكم الدقيق في مهام متنوعة.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Unimate_500_PUMA_Deutsches_Museum.jpg',
                        'alt' => 'روبوت Unimate 500 PUMA مع وحدة التحكم في المتحف الألماني',
                        'caption' => 'روبوت Unimate 500 PUMA، 1983',
                        'credit' => 'Theoprakt',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Unimate_500_PUMA_Deutsches_Museum.jpg',
                        'license' => 'CC BY-SA 3.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Modern_industrial_robot_in_action_during_a_technology_exhibition_in_a_large_hall.jpg',
                        'alt' => 'ذراع روبوت صناعي حديث يعمل في معرض تقني',
                        'caption' => 'ذراع روبوت صناعي حديث — صورة توضيحية',
                        'credit' => 'Shixart1985',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Modern_industrial_robot_in_action_during_a_technology_exhibition_in_a_large_hall.jpg',
                        'license' => 'CC BY 2.0',
                        'license_url' => 'https://creativecommons.org/licenses/by/2.0/',
                    ],
                ],
            ],
            'بدايات الواقع الافتراضي' => [
                'timeline' => [
                    [
                        'date' => 'أواخر الخمسينيات',
                        'title' => 'تجربة Sensorama',
                        'description' => 'طور مورتون هايليغ نموذج Sensorama الذي جمع الصورة والصوت ومؤثرات حسية في محاولة لخلق تجربة مشاهدة غامرة.',
                    ],
                    [
                        'date' => '1968',
                        'title' => 'شاشة Sword of Damocles',
                        'description' => 'طور إيفان سذرلاند وبوب سبراول نموذجاً مبكراً لشاشة مجسمة مثبتة على الرأس تعرض مشاهد حاسوبية تتغير مع حركة المستخدم.',
                    ],
                    [
                        'date' => '1985',
                        'title' => 'نموذج NASA VIVED',
                        'description' => 'طورت NASA نماذج مبكرة لواجهات عرض غامرة موجهة لمحاكاة ما قد يراه الطيار أثناء الطيران.',
                    ],
                    [
                        'date' => '2010s',
                        'title' => 'عودة الواقع الافتراضي للمستهلك',
                        'description' => 'أصبحت الشاشات والمستشعرات وأجهزة التتبع أكثر قدرة، وظهرت أجهزة تجارية حديثة للاستخدام الشخصي.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/NASA_VIVED_Virtual_Reality_Headset_Prototype_-_1985.jpg',
                        'alt' => 'نموذج مبكر لسماعة واقع افتراضي طورتها NASA في ثمانينيات القرن العشرين',
                        'caption' => 'نموذج NASA VIVED، 1985',
                        'credit' => 'Ryan Somma',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:NASA_VIVED_Virtual_Reality_Headset_Prototype_-_1985.jpg',
                        'license' => 'CC BY-SA 2.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/2.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Oculus-Rift-CV1-Headset-Front.jpg',
                        'alt' => 'سماعة Oculus Rift CV1 للواقع الافتراضي من عام 2016',
                        'caption' => 'Oculus Rift CV1، 2016',
                        'credit' => 'Evan-Amos',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Oculus-Rift-CV1-Headset-Front.jpg',
                        'license' => 'Public domain',
                        'license_url' => 'https://creativecommons.org/publicdomain/mark/1.0/',
                    ],
                ],
            ],
            'مدينة مستقبلية مستدامة' => [
                'timeline' => [
                    [
                        'date' => 'الفكرة الأساسية',
                        'title' => 'مدينة تضع الإنسان والبيئة في المركز',
                        'description' => 'تصور تخيلي لمدينة تمزج المساحات العامة والخضراء مع سهولة الوصول إلى الخدمات اليومية.',
                    ],
                    [
                        'date' => 'مسار الطاقة',
                        'title' => 'مبانٍ أكثر كفاءة ومصادر متجددة',
                        'description' => 'تصور لاستخدام الطاقة الشمسية وتحسين كفاءة المباني وإدارة استهلاك الطاقة؛ وهو سيناريو تصميمي وليس جدولاً زمنياً متوقعاً.',
                    ],
                    [
                        'date' => 'مسار التنقل',
                        'title' => 'تنقل مترابط وأقل اعتماداً على السيارات',
                        'description' => 'تصور يوازن بين النقل العام والمشي والدراجات ومسارات آمنة ومتصلة.',
                    ],
                    [
                        'date' => 'مسار الموارد',
                        'title' => 'إدارة أفضل للمياه والنفايات',
                        'description' => 'تصور لاقتصاد دائري وإعادة الاستخدام وإدارة مسؤولة للموارد، دون الادعاء بأنه مستقبل مؤكد.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Berlin_Friedrichstra%C3%9Fe_Utopia_2048_small_file.jpg',
                        'alt' => 'تصور جوي لبرلين مستقبلية مستدامة مع الأشجار والطاقة الشمسية',
                        'caption' => 'تصور برلين المستدامة 2048',
                        'credit' => 'Aerroscape & Lino Zeddies',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Berlin_Friedrichstra%C3%9Fe_Utopia_2048_small_file.jpg',
                        'license' => 'CC BY-SA 4.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/4.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Sustainable_City.jpg',
                        'alt' => 'مشهد لمدينة ستوكهولم الخضراء مع حركة مرور أقل',
                        'caption' => 'مثال بصري لمدينة خضراء — ستوكهولم',
                        'credit' => 'La Citta Vita',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Sustainable_City.jpg',
                        'license' => 'CC BY-SA 2.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/2.0/',
                    ],
                ],
            ],
            'الشبكة العنكبوتية العالمية (World Wide Web)' => [
                'timeline' => [
                    [
                        'date' => 'مارس 1989',
                        'title' => 'مقترح الويب في CERN',
                        'description' => 'قدم تيم بيرنرز-لي مقترحاً لنظام معلومات مترابط يعتمد على النص التشعبي لتسهيل مشاركة المعلومات بين الباحثين.',
                    ],
                    [
                        'date' => 'نوفمبر 1990',
                        'title' => 'صياغة مشروع WorldWideWeb',
                        'description' => 'صاغ بيرنرز-لي وروبرت كايو المقترح بصورة أكثر تحديداً، وبدأت مكونات HTML وHTTP وعناوين URL تتشكل.',
                    ],
                    [
                        'date' => 'نهاية 1990',
                        'title' => 'أول خادم ومتصفح وموقع',
                        'description' => 'عمل أول خادم ويب ومتصفح على حاسوب NeXT في CERN، واستضاف الموقع الأول info.cern.ch.',
                    ],
                    [
                        'date' => '30 أبريل 1993',
                        'title' => 'إتاحة برمجيات الويب للعامة',
                        'description' => 'أعلن CERN وضع برمجيات الويب في المجال العام، مما ساعد على انتشارها وتطويرها على نطاق واسع.',
                    ],
                ],
                'gallery' => [
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/First_Web_Server.jpg',
                        'alt' => 'حاسوب NeXT المستخدم بوصفه أول خادم ويب في العالم',
                        'caption' => 'محطة NeXT المستخدمة كأول خادم ويب',
                        'credit' => 'Coolcaesar',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:First_Web_Server.jpg',
                        'license' => 'CC BY-SA 3.0',
                        'license_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                    ],
                    [
                        'image_path' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Tim_Berners-Lee%27s_computer_at_CERN.jpg',
                        'alt' => 'الحاسوب الذي استخدمه تيم بيرنرز-لي في CERN لتطوير الشبكة العنكبوتية',
                        'caption' => 'حاسوب تيم بيرنرز-لي في CERN',
                        'credit' => 'Robert Scoble',
                        'source_url' => 'https://commons.wikimedia.org/wiki/File:Tim_Berners-Lee%27s_computer_at_CERN.jpg',
                        'license' => 'CC BY 2.0',
                        'license_url' => 'https://creativecommons.org/licenses/by/2.0/',
                    ],
                ],
            ],
        ];

        foreach ($content as $title => $attributes) {
            $exhibit = Exhibit::query()->where('title', $title)->firstOrFail();
            $exhibit->fill($attributes);
            $exhibit->save();
        }
    }
}
