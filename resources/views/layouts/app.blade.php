<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'متحف المستقبل: اكتشف ابتكارات غيّرت العالم وأفكاراً ترسم الغد.')">
    <meta name="theme-color" content="#07111F">
    <title>@yield('title', 'متحف المستقبل') | Museum of Tomorrow</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=20261220-four-features-1">
</head>
<body>
    <a class="skip-link" href="#main-content">انتقل إلى المحتوى الرئيسي</a>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('exhibits.index') }}" aria-label="متحف المستقبل، الصفحة الرئيسية">
                <span class="brand-mark" aria-hidden="true">M</span>
                <span class="brand-copy"><strong>متحف المستقبل</strong><small>MUSEUM OF TOMORROW</small></span>
            </a>
            <nav class="main-nav" aria-label="التنقل الرئيسي">
                <a href="{{ route('exhibits.index') }}">الرئيسية</a>
                <a href="{{ route('exhibits.index') }}#exhibits">المعروضات</a>
                <a href="{{ route('exhibits.index') }}#about">عن المتحف</a>
            </nav>
            <a class="header-cta" href="{{ route('exhibits.index') }}#exhibits">ابدأ الاستكشاف <span aria-hidden="true">↗</span></a>
        </div>
    </header>
    <main id="main-content">@yield('content')</main>
    <footer class="site-footer">
        <div class="footer-inner">
            <a class="footer-brand" href="{{ route('exhibits.index') }}">
                <span class="footer-brand-mark" aria-hidden="true">M</span>
                <span><strong>متحف المستقبل</strong><small>MUSEUM OF TOMORROW</small></span>
            </a>
            <p>رحلة من ذاكرة الابتكار إلى أفق الغد.</p>
            <a class="back-to-top" href="#main-content">العودة إلى الأعلى ↑</a>
        </div>
        <div class="footer-bottom">
            <span>متحف رقمي للمعرفة والخيال التقني</span>
            <span>© {{ date('Y') }} متحف المستقبل — جميع الحقوق محفوظة للمهندس يوسف المصري</span>
        </div>
    </footer>
    <script src="{{ asset('js/museum.js') }}" defer></script>
</body>
</html>
