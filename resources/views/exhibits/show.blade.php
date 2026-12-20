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

@if (is_array($exhibit->timeline) && count($exhibit->timeline) > 0)
<section class="detail-timeline section-shell" aria-labelledby="timeline-title">
    <header class="feature-section-heading">
        <p class="section-kicker">THE JOURNEY <span>· التسلسل الزمني</span></p>
        <h2 id="timeline-title">رحلة القطعة عبر الزمن</h2>
        <p>محطات تساعدك على تتبع الفكرة وتحوّلاتها وتأثيرها.</p>
    </header>
    <ol class="timeline-list">
        @foreach ($exhibit->timeline as $event)
            <li class="timeline-item">
                <span class="timeline-marker" aria-hidden="true"></span>
                <details class="timeline-entry" @if ($loop->first) open @endif>
                    <summary>
                        <span class="timeline-date">{{ $event['date'] }}</span>
                        <span class="timeline-event-title">{{ $event['title'] }}</span>
                        <span class="timeline-toggle" aria-hidden="true">+</span>
                    </summary>
                    <p>{{ $event['description'] }}</p>
                </details>
            </li>
        @endforeach
    </ol>
    @if ($exhibit->exhibit_type === 'speculative')
        <p class="timeline-disclaimer">هذا التسلسل مسار تخيلي للتصميم والتفكير، وليس جدولاً زمنياً لتنبؤات مؤكدة.</p>
    @endif
</section>
@endif

@if (is_array($exhibit->gallery) && count($exhibit->gallery) > 0)
<section class="detail-gallery section-shell" aria-labelledby="gallery-title">
    <header class="feature-section-heading">
        <p class="section-kicker">VISUAL ARCHIVE <span>· الأرشيف البصري</span></p>
        <h2 id="gallery-title">معرض الصور</h2>
        <p>اختر صورة لعرضها بحجم أكبر، مع الاطلاع على مصدرها وترخيصها.</p>
    </header>
    <div class="gallery-grid">
        @foreach ($exhibit->gallery as $image)
            <a class="gallery-thumb"
               href="{{ $image['image_path'] }}"
               target="_blank"
               rel="noopener noreferrer"
               data-gallery-open
               data-gallery-image="{{ $image['image_path'] }}"
               data-gallery-alt="{{ $image['alt'] }}"
               data-gallery-caption="{{ $image['caption'] }}"
               data-gallery-credit="{{ $image['credit'] }}"
               data-gallery-source="{{ $image['source_url'] }}"
               data-gallery-license="{{ $image['license'] }}"
               data-gallery-license-url="{{ $image['license_url'] }}">
                <span class="gallery-thumb-image">
                    <img src="{{ $image['image_path'] }}?width=760" alt="{{ $image['alt'] }}" loading="lazy" decoding="async">
                    <span class="gallery-zoom" aria-hidden="true">تكبير <span>↗</span></span>
                </span>
                <span class="gallery-thumb-caption">{{ $image['caption'] }}</span>
                <span class="gallery-thumb-credit">{{ $image['credit'] }} · {{ $image['license'] }}</span>
            </a>
        @endforeach
    </div>
</section>

<dialog class="gallery-dialog" id="gallery-dialog" aria-labelledby="gallery-dialog-title">
    <div class="gallery-dialog-panel">
        <header class="gallery-dialog-header">
            <div>
                <p class="section-kicker">MUSEUM IMAGE VIEWER</p>
                <h2 id="gallery-dialog-title">عرض الصورة</h2>
            </div>
            <button class="gallery-close" type="button" data-gallery-close aria-label="إغلاق معرض الصور">×</button>
        </header>
        <div class="gallery-dialog-image-wrap">
            <img id="gallery-dialog-image" src="" alt="">
        </div>
        <div class="gallery-dialog-details">
            <p id="gallery-dialog-caption" class="gallery-dialog-caption"></p>
            <p class="gallery-dialog-attribution">
                <span>الصورة:</span> <span id="gallery-dialog-credit"></span>
                <span class="gallery-dialog-separator">·</span>
                <a id="gallery-dialog-source" href="#" target="_blank" rel="noopener noreferrer">صفحة المصدر</a>
                <span class="gallery-dialog-separator">·</span>
                <a id="gallery-dialog-license" href="#" target="_blank" rel="noopener noreferrer">الترخيص</a>
            </p>
        </div>
        <footer class="gallery-dialog-controls">
            <button type="button" data-gallery-prev>الصورة السابقة ←</button>
            <span id="gallery-dialog-counter" aria-live="polite"></span>
            <button type="button" data-gallery-next>→ الصورة التالية</button>
        </footer>
    </div>
</dialog>
@endif

@if ($relatedExhibits->isNotEmpty())
<section class="related-exhibits section-shell" aria-labelledby="related-title">
    <header class="feature-section-heading">
        <p class="section-kicker">KEEP EXPLORING <span>· اكتشف المزيد</span></p>
        <h2 id="related-title">معروضات قد تهمك</h2>
        <p>تابع رحلتك مع ابتكارات وأفكار ترتبط بهذه القطعة.</p>
    </header>
    <div class="related-grid">
        @foreach ($relatedExhibits as $related)
            <a class="related-card" href="{{ route('exhibits.show', $related->id) }}">
                <span class="related-card-image">
                    @if ($related->image_path)
                        @php
                            $relatedImageUrl = str_starts_with($related->image_path, 'http://') || str_starts_with($related->image_path, 'https://')
                                ? $related->image_path
                                : asset($related->image_path);
                        @endphp
                        @if (str_starts_with($relatedImageUrl, 'https://commons.wikimedia.org/wiki/Special:FilePath/'))
                            @php $relatedImageUrl .= '?width=500'; @endphp
                        @endif
                        <img src="{{ $relatedImageUrl }}" alt="{{ $related->title }}" loading="lazy" decoding="async">
                    @else
                        <span class="placeholder-glyph" aria-hidden="true">M</span>
                    @endif
                </span>
                <span class="related-card-copy">
                    <span class="type-badge {{ $related->exhibit_type === 'speculative' ? 'type-speculative' : 'type-historical' }}">
                        {{ $related->exhibit_type === 'speculative' ? 'تصور مستقبلي' : 'ابتكار تاريخي' }}
                    </span>
                    <strong>{{ $related->title }}</strong>
                    @if ($related->image_credit && $related->image_source_url)
                        <small class="related-card-attribution">الصورة: <span>{{ $related->image_credit }}</span> · <a href="{{ $related->image_source_url }}" target="_blank" rel="noopener noreferrer">المصدر</a></small>
                    @endif
                    <span class="related-card-link">اكتشف القطعة ←</span>
                </span>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="detail-return section-shell">
    <a class="button button-primary" href="{{ route('exhibits.index') }}#exhibits">العودة إلى قاعة المعروضات <span aria-hidden="true">←</span></a>
</section>
@endsection
