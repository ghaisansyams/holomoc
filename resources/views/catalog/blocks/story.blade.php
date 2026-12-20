@php use App\Support\Cms; $img = !empty($b['image']) ? Cms::img($b['image']) : null; $split = ($b['layout'] ?? '') === 'split' && $img; $video = Cms::video($b['video_url'] ?? ''); @endphp
<div class="{{ $split ? 'story-split' : '' }}">
    <div>
        @include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
        @if (!empty($b['body']))@include('catalog.partials.rich', ['html' => $b['body']])@endif
    </div>
    @if ($img)<figure class="story-img rv"><img src="{{ $img }}" alt="" loading="lazy" width="1200" height="800"></figure>@endif
</div>
@if (!empty($b['steps']))
<div class="steps">@foreach ($b['steps'] as $i => $st)<div class="step rv d{{ $i % 4 }}"><h3>{{ $st['title'] }}</h3><p>{{ $st['text'] }}</p></div>@endforeach</div>
@endif
@if ($video)
<div class="story-video rv">
    @if ($video['kind'] === 'iframe')
        <iframe src="{{ str_replace('autoplay=1', 'autoplay=0', $video['src']) }}" title="{{ __('Video of :name', ['name' => $product->name]) }}" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
    @else
        <video src="{{ $video['src'] }}" controls playsinline preload="metadata"></video>
    @endif
</div>
@endif
