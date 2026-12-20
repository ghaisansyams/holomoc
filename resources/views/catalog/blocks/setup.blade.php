@php use App\Support\Cms; use App\Support\Icon; $parts = $b['items'] ?? []; @endphp
@include('catalog.partials.blk-h', ['idx' => $idx, 'label' => $label, 'title' => $b['title'] ?? '', 'lede' => $b['lede'] ?? ''])
@if (!empty($b['image']))<figure class="su-img rv"><img src="{{ Cms::img($b['image']) }}" alt="{{ __('Set up diagram of :name', ['name' => $product->name]) }}" loading="lazy"></figure>@endif
<ol class="su">
    @foreach ($parts as $i => $part)
        <li class="su-part rv d{{ $i % 3 }}">
            <div class="su-node" aria-hidden="true"><span>{{ Icon::svg($part['icon'] ?: 'cpu', 26) }}</span></div>
            <b>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</b>
            <h3>{{ $part['title'] }}</h3>
            <p>{{ $part['text'] }}</p>
        </li>
    @endforeach
</ol>
