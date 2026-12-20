@php
    use App\Support\Cms; use App\Support\Icon; use App\Support\Microsite;
    $layout = $b['layout'] ?? 'stack';
    $img = Cms::img($b['image'] ?? '', $product->coverUrl('wide'));
    $video = Cms::video($b['video_url'] ?? '');
    $hl = array_values(array_filter($b['highlights'] ?? [], fn ($h) => trim($h['value'] ?? '') !== ''));
    $hook = trim($b['hook'] ?? '');
    $points = $b['points'] ?? [];
    $shots = $product->images->toBase()->map(fn ($i) => Cms::img($i->image))->prepend($img)->unique()->values();
@endphp
<div class="hero-{{ $layout }}">
<div class="hero-text">
    <div style="display:flex;gap:8px;flex-wrap:wrap" class="rv"><span class="chip">{{ $section->name }}</span><span class="chip">{{ $category->name }}</span></div>
    <h1 class="rv d1">{{ $b['title'] ?: $product->name }}</h1>
    @if (!empty($b['tagline']))<p class="tagline rv d1">{{ $b['tagline'] }}</p>@elseif ($product->tagline)<p class="tagline rv d1">{{ $product->tagline }}</p>@endif
    <p class="lede rv d2">{{ $b['text'] ?: $product->summary }}</p>
    @if ($layout !== 'overlay')
    <div class="hero-more rv d2">
        @if ($hook)<p class="hook">{{ $hook }}</p>@endif
        @if ($points)<ol class="points">@foreach ($points as $i => $pt)<li><span class="pt-n">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span><span class="pt-t">{{ $pt }}</span></li>@endforeach</ol>@endif
    </div>
    @endif
    <div class="cta rv d2">
        <a class="btn btn-p" href="{{ route('inquiry', ['product' => $product->slug]) }}">{{ __($b['cta_label'] ?: 'Request a quote') }} {{ Icon::svg('arrow', 18) }}</a>
    </div>
</div>
<div class="keycol rv d3">
<div class="keyvis">
    <img data-main src="{{ $img }}" alt="{{ __('Key visual of :name', ['name' => $product->name]) }}" width="1600" height="900" fetchpriority="high">
    @if ($video)<button class="playbtn" data-video="{{ $video['src'] }}" data-kind="{{ $video['kind'] }}" aria-label="{{ __('Play video') }}">{{ Icon::svg('play', 26) }}</button>@endif
</div>
@if ($shots->count() > 1)
<div class="thumbs" role="group" aria-label="{{ __('Photos') }}">
    @foreach ($shots as $i => $src)<button type="button" data-thumb="{{ $src }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ __('Photo') }} {{ $i + 1 }}"><img src="{{ $src }}" alt="" width="96" height="72" loading="lazy"></button>@endforeach
</div>
@endif
</div>
</div>
@if ($hl)
<div class="hl rv">@foreach ($hl as $h)<div class="card"><b>{{ $h['value'] }}</b><span>{{ $h['label'] }}</span></div>@endforeach</div>
@endif
@if (!empty($b['badges']))<div class="badges rv">@foreach ($b['badges'] as $x)<span class="chip">{{ Icon::svg('check', 14) }}{{ $x }}</span>@endforeach</div>@endif

@pushOnce('data', 'thumbs-js')
<script>
document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-thumb]'); if (!t) return;
    var col = t.closest('.keycol');
    col.querySelector('[data-main]').src = t.dataset.thumb;
    col.querySelectorAll('[data-thumb]').forEach(function (x) { x.setAttribute('aria-pressed', x === t ? 'true' : 'false'); });
});
</script>
@endPushOnce
