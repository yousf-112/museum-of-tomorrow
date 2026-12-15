# إنشاء قاعدة بيانات المعروضات
## متحف المستقبل | Museum of Tomorrow

**المرحلة:** Phase 4 – Database  
**الحالة:** مكتملة في CI. نجحت اختبارات SQLite، كما نُفذت Migration على MySQL 8.0 بنجاح.

## 1. قاعدة البيانات

اسم قاعدة بيانات التطوير المحلية:

`museum_of_tomorrow`

إعدادات الاتصال الافتراضية موجودة في `.env.example`، ويمكن تعديلها محلياً في ملف `.env` بعد إنشائه. لا ترفع `.env` إلى المستودع.

## 2. جدول المعروضات

أنشأ ملف Migration جدول `exhibits` بالحقول التالية:

| الحقل | نوع البيانات | الوصف |
|---|---|---|
| `id` | BIGINT / auto increment | المفتاح الأساسي. |
| `title` | VARCHAR(255) | عنوان القطعة. |
| `category` | VARCHAR(100) | التصنيف الموضوعي. |
| `summary` | VARCHAR(255) | النبذة المختصرة. |
| `story` | TEXT | قصة القطعة. |
| `evolution` | TEXT | مراحل تطورها. |
| `importance` | TEXT | أهميتها وتأثيرها. |
| `image_path` | VARCHAR(255), nullable | مسار الصورة. |
| `exhibit_type` | VARCHAR(30) | `historical` أو `speculative`. |
| `created_at` | TIMESTAMP | وقت إنشاء السجل. |
| `updated_at` | TIMESTAMP | وقت آخر تحديث. |

تمت إضافة فهرس على `category` و`exhibit_type` لتسهيل عمليات التصفية المستقبلية دون إضافة واجهة فلاتر في هذه المرحلة.

## 3. Model

المسار:

`app/Models/Exhibit.php`

يرتبط Model باسم `Exhibit` تلقائياً بجدول `exhibits` وفق اصطلاح Laravel. وتُحدد الحقول المسموح بتعبئتها صراحةً داخل `$fillable`. لا يضاف `id` إلى القائمة لأن قاعدة البيانات تولّده.

## 4. تنفيذ Migration محلياً

بعد إنشاء قاعدة البيانات وضبط `.env`:

```bash
php artisan migrate
```

للتحقق من حالة ملفات Migration:

```bash
php artisan migrate:status
```

## 5. التراجع عن Migration

يستخدم الأمر التالي للتراجع عن آخر مجموعة Migration:

```bash
php artisan migrate:rollback
```

لا تستخدم `php artisan migrate:fresh` على قاعدة بيانات تحتوي على سجلات تريد الاحتفاظ بها؛ إذ يحذف الجداول ويعيد إنشاءها.

## 6. الاختبارات الآلية

تستخدم اختبارات Model قاعدة SQLite داخل الذاكرة عبر `phpunit.xml`، وتتحقق من:

- تنفيذ Migration بنجاح.
- إنشاء سجل تاريخي.
- إنشاء سجل من نوع تصور مستقبلي.
- حفظ قيم الحقول الأساسية في قاعدة البيانات.

كما يحتوي GitHub Actions على مهمتين منفصلتين: اختبارات Model وMigration على SQLite، ومهمة مستقلة لتشغيل Migration والتحقق من حالتها على MySQL 8.0. نجحت المهمتان في التشغيل المرتبط بالنسخة الحالية.

رابط نتيجة GitHub Actions: https://github.com/yousf-112/museum-of-tomorrow/actions/runs/49584777329

## 7. بيانات المعروضات

لم تُضف سجلات محتوى نهائية أو بيانات تاريخية غير موثقة في هذه المرحلة. ستُعد محتويات القطع لاحقاً مع مراجعة المصادر، وسيُميز المحتوى الافتراضي بوضوح عن التاريخ الفعلي.

---

**نهاية وثيقة قاعدة بيانات المعروضات.**
