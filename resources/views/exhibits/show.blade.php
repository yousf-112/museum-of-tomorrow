@extends('layouts.app')

@section('title', $exhibit->title)
@section('description', $exhibit->summary)

@section('content')
<section class="detail-hero section-shell">
    <a class="back-link" href="{{ route('exhibits.index') }}#exhibits"><span aria-hidden="true">→</span> العودة إلى المعروضات</a>
    <div class="detail-heading">
        <div class="detail-title-group">
            <div class="card-meta">
                <span class="type-badge {{ $exhibit->exhibit_type === 'speculative' ? 'type-speculative' : 'type-historical' }}">{{ $exhibit->exhibit_type === 'speculative' ? 'تصور مستقبلي متخيّل' : 'ابتكار تاريخي' }}</span>
                <span class="card-category">{{ $exhibit->category }}</span>
            </div>
            <p class="section-kicker">EXHIBIT / {{ str_pad((string) $exhibit->id, 3, '0', STR_PAD_LEFT) }}</p>
            <h1>{{ $exhibit->title }}</h1>
            <p class="detail-summary">{{ $exhibit->summary }}</p>
        </div>
        <div class="detail-side-mark" aria-hidden="true"><span>M</span><small>MUSEUM OF TOMORROW</small></div>
    </div>

    @if ($exhibit->exhibit_type === 'speculative')
        <aside class="speculative-notice">
            <span aria-hidden="true">✧</span>
            <p><strong>مساحة للخيال:</strong> هذه القطعة تصور مستقبلي متخيّل لأغراض الاستكشاف، وليست وصفاً لاختراع متحقق أو تنبؤاً مؤكداً بالمستقبل.</p>
        </aside>
    @endif

    <figure class="detail-image-frame">
        <div class="detail-image-stage">
            @if ($exhibit->image_path)
                @php
                    $imageUrl = str_starts_with($exhibit->image_path, 'http://') || str_starts_with($exhibit->image_path, 'https://')
                        ? $exhibit->image_path
                        : asset($exhibit->image_path);
                @endphp
                @if (str_starts_with($imageUrl, 'https://commons.wikimedia.org/wiki/Special:FilePath/'))
                    @php $imageUrl .= '?width=1280'; @endphp
                @endif
                <img src="{{ $imageUrl }}" alt="{{ $exhibit->title }}" class="detail-image" loading="eager" fetchpriority="high" decoding="async">
            @else
                <div class="detail-image-placeholder" role="img" aria-label="لا تتوفر صورة لـ {{ $exhibit->title }}">
                    <span class="placeholder-glyph" aria-hidden="true">M</span><span>صورة القطعة قيد الإضافة</span>
                </div>
            @endif
            <div class="detail-image-overlay" aria-hidden="true">
                <span>MUSEUM OF TOMORROW</span>
                <span>EXHIBIT / {{ str_pad((string) $exhibit->id, 3, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
        @if ($exhibit->image_credit && $exhibit->image_source_url)
            <figcaption class="image-attribution">
                الصورة: <a href="{{ $exhibit->image_source_url }}" target="_blank" rel="noopener noreferrer">{{ $exhibit->image_credit }}</a>
                @if ($exhibit->image_license && $exhibit->image_license_url)
                    <span>·</span><a href="{{ $exhibit->image_license_url }}" target="_blank" rel="noopener noreferrer">ترخيص {{ $exhibit->image_license }}</a>
                @endif
            </figcaption>
        @endif
    </figure>
</section>

<section class="detail-content section-shell" aria-label="معلومات القطعة">
    <header class="detail-content-heading">
        <p class="section-kicker">INSIDE THE EXHIBIT <span>· تفاصيل القطعة</span></p>
        <h2>ثلاث زوايا لاكتشاف الحكاية</h2>
        <p>تعرّف إلى بداية الابتكار، وكيف تطوّر، ولماذا ترك أثره في عالمنا.</p>
    </header>
    <div class="detail-story-list">
    <article class="detail-section">
        <div class="detail-section-label"><span>01</span> القصة</div>
        <div class="detail-section-content"><h2>كيف بدأت الحكاية؟</h2><p>{{ $exhibit->story }}</p></div>
    </article>
    <article class="detail-section">
        <div class="detail-section-label"><span>02</span> التطور</div>
        <div class="detail-section-content"><h2>رحلة من فكرة إلى واقع</h2><p>{{ $exhibit->evolution }}</p></div>
    </article>
    <article class="detail-section">
        <div class="detail-section-label"><span>03</span> الأهمية</div>
        <div class="detail-section-content"><h2>لماذا تستحق مكاناً في المتحف؟</h2><p>{{ $exhibit->importance }}</p></div>
    </article>
    </div>
</section>

<section class="detail-return section-shell">
    <a class="button button-primary" href="{{ route('exhibits.index') }}#exhibits">العودة إلى قاعة المعروضات <span aria-hidden="true">←</span></a>
</section>
@endsection
