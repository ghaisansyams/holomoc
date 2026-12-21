@php
    $kids = $node['children'] ?? [];
    $t = $node['toggle'] ?? null;
    $off = $t && !$t['visible'];
    $icon = $node['icon'] ? \App\Support\Icon::svg($node['icon'], 19) : null;
@endphp
<li class="wm-node {{ !empty($node['open']) ? 'open' : '' }} {{ !empty($node['active']) ? 'active' : '' }} {{ $off ? 'wm-off' : '' }}">
    <div class="wm-row">
        @if ($node['url'])
            <a class="wm-name" href="{{ $node['url'] }}" title="{{ $node['label'] }}">{{ $icon }}<span>{{ $node['label'] }}</span></a>
        @elseif ($kids)
            <button type="button" class="wm-name wm-open" title="{{ $node['label'] }}" aria-expanded="{{ !empty($node['open']) ? 'true' : 'false' }}">{{ $icon }}<span>{{ $node['label'] }}</span></button>
        @else
            <span class="wm-name" title="{{ $node['label'] }}">{{ $icon }}<span>{{ $node['label'] }}</span></span>
        @endif
        @if ($t)
            <button type="button" class="wm-eye" data-type="{{ $t['type'] }}" data-ref="{{ $t['ref'] }}" data-visible="{{ $t['visible'] ? 1 : 0 }}"
                    title="{{ $t['visible'] ? 'Shown on the website. Click to hide.' : 'Hidden on the website. Click to show.' }}"
                    aria-label="{{ $t['visible'] ? 'Hide ' : 'Show ' }}{{ $node['label'] }}"><i class="bi {{ $t['visible'] ? 'bi-eye' : 'bi-eye-slash' }}"></i></button>
        @endif
        @if ($kids)
            <button type="button" class="wm-caret" aria-label="Open or close {{ $node['label'] }}" aria-expanded="{{ !empty($node['open']) ? 'true' : 'false' }}"><i class="bi bi-chevron-down"></i></button>
        @endif
    </div>
    @if ($kids)
        <ul class="wm-sub">
            @foreach ($kids as $kid)
                @include('admin.partials.menu-node', ['node' => $kid])
            @endforeach
        </ul>
    @endif
</li>
