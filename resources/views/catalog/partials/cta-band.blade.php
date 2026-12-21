@php
    use App\Support\Icon;
    $mail = trim($contact->email ?? '');
@endphp
<div class="band rv">
    <div class="band-copy">
        @if (!empty($eyebrow))<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h2 class="h-2">{{ $title }}</h2>
        @if (!empty($text))<p class="lede">{{ $text }}</p>@endif
    </div>
    <ul class="band-ways">
        <li><a class="way way-p" href="{{ $href ?? route('inquiry') }}"><span class="wi">{{ Icon::svg('mail', 20) }}</span><span class="wt"><b>{{ __($button ?? 'Request a quote') }}</b><small>{{ __('Send the brief, we reply with a concept and a rough budget.') }}</small></span>{{ Icon::svg('arrow', 18) }}</a></li>
        @if ($mail !== '')<li><a class="way" href="mailto:{{ $mail }}"><span class="wi">{{ Icon::svg('mail', 20) }}</span><span class="wt"><b>{{ __('Email us') }}</b><small>{{ $mail }}</small></span>{{ Icon::svg('arrow', 18) }}</a></li>@endif
    </ul>
</div>
