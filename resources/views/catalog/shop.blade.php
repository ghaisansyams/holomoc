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

    @if (!empty($demos))
        <h2 class="h-2 shop-h">{{ __('Try a game') }}</h2>
        <p class="muted shop-note">{{ __('Sample games by independent open source authors, shown while the Holomoc collection is being prepared. They are not made by Holomoc.') }}</p>
        <div class="grid g3">
            @foreach ($demos as $g)
                <article class="card shop-c rv">
                    <div class="shop-img"><img src="{{ asset('revamp/games/' . $g['image']) }}" alt="" loading="lazy" width="640" height="480"></div>
                    <h3 class="notranslate" translate="no">{{ $g['name'] }}</h3>
                    <p>{{ __($g['text']) }}</p>
                    <p class="shop-by">{{ __('By') }} <a href="{{ $g['source'] }}" target="_blank" rel="noopener" class="notranslate" translate="no">{{ $g['author'] }}</a>, {{ $g['license'] }}</p>
                    <button type="button" class="btn btn-p btn-s" data-play="{{ $g['url'] }}" data-name="{{ $g['name'] }}">{{ __('Play') }} {{ Icon::svg('play', 16) }}</button>
                </article>
            @endforeach
        </div>
        <dialog class="play" data-player aria-label="{{ __('Game') }}">
            <div class="play-h"><b></b><button type="button" class="iconbtn" data-player-close aria-label="{{ __('Close') }}">{{ Icon::svg('x', 18) }}</button></div>
            <div class="play-f"></div>
        </dialog>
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

@if (!empty($demos))
@pushOnce('data', 'player-js')
<script>
(function () {
    var box = document.querySelector('[data-player]'); if (!box || !box.showModal) return;
    var stage = box.querySelector('.play-f');
    document.querySelectorAll('[data-play]').forEach(function (b) {
        b.addEventListener('click', function () {
            var f = document.createElement('iframe');
            f.src = b.dataset.play; f.title = b.dataset.name; f.allow = 'fullscreen';
            f.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-pointer-lock');
            box.querySelector('b').textContent = b.dataset.name;
            stage.replaceChildren(f); box.showModal(); f.focus();
        });
    });
    box.querySelector('[data-player-close]').addEventListener('click', function () { box.close(); });
    box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
    box.addEventListener('close', function () { stage.replaceChildren(); });
})();
</script>
@endPushOnce
@endif
