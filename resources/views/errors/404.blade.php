@extends('layouts.app')

@section('title', '404 - القطعة غير موجودة')
@section('description', 'لم نعثر على القطعة المطلوبة في متحف المستقبل.')

@section('content')
<section class="not-found section-shell" aria-labelledby="not-found-title">
    <p class="not-found-code">ERROR / 404</p>
    <div class="not-found-symbol" aria-hidden="true">M</div>
    <h1 id="not-found-title">هذه القطعة غير موجودة في المتحف.</h1>
    <p>ربما تغيّر الرابط، أو أن هذه القطعة لم تُضف بعد إلى قاعات العرض.</p>
    <a class="button button-primary" href="{{ route('exhibits.index') }}#exhibits">
        العودة إلى المعروضات <span aria-hidden="true">←</span>
    </a>
</section>
@endsection
