@extends('layouts.app')

@section('title', 'اكتشف المعروضات')
@section('description', 'تجوّل في متحف المستقبل واستكشف الحواسيب والهواتف والروبوتات وتقنيات الواقع الافتراضي وتصورات المدن القادمة.')

@section('content')
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="hero-content">
        <p class="eyebrow"><span></span> أرشيف الابتكار · نافذة إلى الغد</p>
        <h1 id="hero-title">من ابتكارات غيّرت العالم،<br><em>إلى أفكار ترسم الغد.</em></h1>
        <p class="hero-description">اكتشف الحكايات وراء التقنيات التي صنعت حاضرنا، وتأمل تصورات مستقبلية تفتح آفاقاً جديدة للخيال والمعرفة.</p>
        <a class="button button-primary" href="#exhibits">استكشف المعروضات <span aria-hidden="true">←</span></a>
        <div class="hero-meta"><span><i></i> ابتكارات تاريخية</span><span><i></i> تصورات مستقبلية</span></div>
    </div>
    <div class="hero-orbit" aria-hidden="true">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="orbit-core"><span>M</span></div>
        <span class="orbit-dot dot-one"></span><span class="orbit-dot dot-two"></span>
        <span class="orbit-label">TOMORROW / 001</span>
    </div>
    <div class="hero-index" aria-hidden="true">DIGITAL EXHIBITION / {{ str_pad((string) $exhibits->count(), 2, '0', STR_PAD_LEFT) }} ITEMS</div>
</section>

<section class="intro-section section-shell" id="about" aria-labelledby="about-title">
    <div class="section-kicker">01 <span>عن المتحف</span></div>
    <div class="intro-copy">
        <h2 id="about-title">كل ابتكار يحمل<br><span>حكاية تستحق الاكتشاف.</span></h2>
        <p>يجمع متحف المستقبل بين ابتكارات تاريخية تركت أثراً في حياتنا، وتصورات مستقبلية متخيلة تدعونا إلى التفكير فيما قد يأتي. لكل قطعة قصتها وتطورها وأهميتها.</p>
    </div>
</section>

<section class="collection-section section-shell" id="exhibits" aria-labelledby="collection-title">
    <div class="section-heading">
        <div>
            <p class="section-kicker">02 <span>قاعة المعروضات</span></p>
            <h2 id="collection-title">اكتشف ما وراء الابتكار</h2>
            <p class="section-subtitle">اختر قطعة لتقرأ قصتها وتتعرف إلى أثرها في عالمنا.</p>
        </div>
        <div class="collection-count"><strong>{{ $exhibits->count() }}</strong><span>قطع معروضة</span></div>
    </div>

    @if ($exhibits->isEmpty())
        <div class="empty-state">
            <span class="empty-state-mark" aria-hidden="true">✧</span>
            <h3>تُجهّز قاعات المتحف حالياً</h3>
            <p>لم تُضف أي قطعة بعد. ستظهر المعروضات هنا فور إدخالها إلى قاعدة البيانات.</p>
        </div>
    @else
        <div class="exhibits-grid">
            @foreach ($exhibits as $exhibit)
                <article class="exhibit-card">
                    <a class="card-image-link" href="{{ route('exhibits.show', $exhibit->id) }}" aria-label="اكتشف {{ $exhibit->title }}">
                        @if ($exhibit->image_path)
                            @php
                                $imageUrl = str_starts_with($exhibit->image_path, 'http://') || str_starts_with($exhibit->image_path, 'https://')
                                    ? $exhibit->image_path
                                    : asset($exhibit->image_path);
                            @endphp
                            @if (str_starts_with($imageUrl, 'https://commons.wikimedia.org/wiki/Special:FilePath/'))
                                @php $imageUrl .= '?width=500'; @endphp
                            @endif
                            <img class="card-image" src="{{ $imageUrl }}" alt="{{ $exhibit->title }}" loading="lazy" decoding="async">
                        @else
                            <div class="card-image-placeholder" role="img" aria-label="لا تتوفر صورة لـ {{ $exhibit->title }}">
                                <span class="placeholder-glyph" aria-hidden="true">M</span>
                                <span class="placeholder-caption">MUSEUM ARCHIVE</span>
                            </div>
                        @endif
                        <span class="image-index">EXHIBIT / {{ str_pad((string) $exhibit->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </a>
                    @if ($exhibit->image_credit && $exhibit->image_source_url)
                        <div class="card-image-attribution">
                            الصورة:
                            <a href="{{ $exhibit->image_source_url }}" target="_blank" rel="noopener noreferrer">{{ $exhibit->image_credit }}</a>
                            @if ($exhibit->image_license && $exhibit->image_license_url)
                                <span>·</span>
                                <a href="{{ $exhibit->image_license_url }}" target="_blank" rel="noopener noreferrer">{{ $exhibit->image_license }}</a>
                            @endif
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="card-meta">
                            <span class="type-badge {{ $exhibit->exhibit_type === 'speculative' ? 'type-speculative' : 'type-historical' }}">{{ $exhibit->exhibit_type === 'speculative' ? 'تصور مستقبلي' : 'ابتكار تاريخي' }}</span>
                            <span class="card-category">{{ $exhibit->category }}</span>
                        </div>
                        <h3><a href="{{ route('exhibits.show', $exhibit->id) }}">{{ $exhibit->title }}</a></h3>
                        <p class="card-summary">{{ $exhibit->summary }}</p>
                        <a class="card-link" href="{{ route('exhibits.show', $exhibit->id) }}">اكتشف القطعة <span aria-hidden="true">←</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<section class="closing-note section-shell">
    <div class="closing-rule"></div>
    <p>الماضي يشرح كيف وصلنا إلى هنا، والخيال يساعدنا على التساؤل عمّا قد يأتي.</p>
    <span>ENDLESS CURIOSITY · OPEN FUTURES</span>
</section>
@endsection
