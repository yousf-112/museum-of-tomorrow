<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="متحف المستقبل، مساحة رقمية لاستكشاف ابتكارات غيّرت العالم وأفكار ترسم الغد.">
    <title>متحف المستقبل | Museum of Tomorrow</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="متحف المستقبل، الصفحة الرئيسية">
            <span class="brand-mark" aria-hidden="true">M</span>
            <span class="brand-copy">
                <strong>متحف المستقبل</strong>
                <small>MUSEUM OF TOMORROW</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="التنقل الرئيسي">
            <a href="#about">عن المتحف</a>
            <a href="#status">حالة المشروع</a>
        </nav>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-glow" aria-hidden="true"></div>
            <div class="hero-content">
                <p class="eyebrow"><span></span> رحلة عبر الابتكار والتقنية</p>
                <h1 id="hero-title">من ابتكارات غيّرت العالم،<br><em>إلى أفكار ترسم الغد.</em></h1>
                <p class="hero-description">
                    مساحة رقمية تستكشف حكايات التقنيات التي صنعت حاضرنا،
                    وتفتح نافذة على تصورات مستقبلية متخيلة.
                </p>
                <a class="button button-primary" href="#about">
                    تعرّف على المتحف
                    <span aria-hidden="true">←</span>
                </a>
            </div>

            <div class="hero-orbit" aria-hidden="true">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="orbit-core"><span>M</span></div>
                <span class="orbit-dot dot-one"></span>
                <span class="orbit-dot dot-two"></span>
            </div>
            <div class="hero-index" aria-hidden="true">DIGITAL EXHIBITION / 001</div>
        </section>

        <section class="intro-section" id="about">
            <div class="section-kicker">01 / الفكرة</div>
            <div class="intro-copy">
                <h2>كل ابتكار يحمل<br><span>حكاية تستحق الاكتشاف.</span></h2>
                <p>
                    يجمع متحف المستقبل بين ابتكارات تاريخية تركت أثراً في حياتنا،
                    وتصورات مستقبلية متخيلة تدعونا إلى التفكير فيما قد يأتي.
                    لكل قطعة حكايتها وتطورها وأهميتها.
                </p>
            </div>
        </section>

        <section class="status-section" id="status">
            <div class="status-card">
                <div class="status-icon" aria-hidden="true">✦</div>
                <div>
                    <p class="section-kicker">02 / حالة البناء</p>
                    <h2>قاعات المتحف قيد التجهيز</h2>
                    <p>
                        يجري الآن تأسيس التطبيق وتجهيز قاعدة البيانات.
                        ستظهر المعروضات هنا بعد استكمال ربطها بالبيانات الفعلية.
                    </p>
                </div>
                <span class="status-label"><i></i> قيد التطوير</span>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="footer-brand" href="{{ route('home') }}">متحف المستقبل</a>
        <span>رحلة من ذاكرة الابتكار إلى أفق الغد.</span>
        <span class="footer-en">MUSEUM OF TOMORROW</span>
    </footer>
</body>
</html>
