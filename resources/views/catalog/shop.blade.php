{{-- Games, Equipment and Digital Products share one page. Own items come first; the rest is shown only while the list is short. --}}
@extends('catalog.layout', ['pageType' => 'shop'])
@php use App\Support\Cms; use App\Support\Icon; use Illuminate\Support\Str; @endphp
@section('title', $title)
@section('description', $lede)
@section('crumbs')<a href="{{ route('index') }}" class="hide-m">{{ __('Home') }}</a><span class="sep hide-m">/</span><b>{{ $title }}</b>@endsection

@section('content')
<header class="phead"><div class="wrap">
    <span class="eyebrow rv">{{ $eyebrow }}</span>
    <h1 class="rv d1">{{ $heading }}</h1>
    <p class="lede rv d2">{{ $lede }}</p>
</div></header>
<div class="wrap shop">
    @if ($items->count())
        <div class="grid g3">
            @foreach ($items as $it)
                @php $img = $it->images->first()?->image; @endphp
                <article class="card shop-c rv">
                    <div class="shop-img">@if ($img)<img src="{{ Cms::img($img) }}" alt="{{ $it->name }}" loading="lazy" width="640" height="420">@else<span class="fi">{{ Icon::svg($icon, 30) }}</span>@endif</div>
                    <h3 class="notranslate" translate="no">{{ $it->name }}</h3>
                    <p>{{ Str::limit(trim(strip_tags($it->summary ?? '')), 140) }}</p>
                    <a class="btn btn-g btn-s" href="{{ route('inquiry') }}">{{ __('Ask about this') }}</a>
                </article>
            @endforeach
        </div>
    @endif

    @if (!$items->count() && !empty($kinds))
        <div class="grid g3">
            @foreach ($kinds as [$kicon, $name, $text])
                <article class="card shop-c rv">
                    <span class="fi">{{ Icon::svg($kicon, 22) }}</span>
                    <h3>{{ __($name) }}</h3>
                    <p>{{ __($text) }}</p>
                    <a class="btn btn-g btn-s" href="{{ route('inquiry') }}">{{ __('Ask about this') }}</a>
                </article>
            @endforeach
        </div>
        <p class="muted shop-note">{{ __('The item list is being prepared. Tell us what you need and we will reply with what is available.') }}</p>
    @endif
</div>
@endsection
