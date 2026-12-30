@php
    use App\Support\Icon; use App\Support\Cms;
    $mail = trim($contact->email ?? '');
    $f = $brand['footer'] ?? [];
    $quoteLabel = $button ?? ($f['quote_button'] ?? '') ?: 'Request a quote';
    $mailLabel = ($f['email_button'] ?? '') ?: 'Email us';
@endphp
<div class="closer-cta rv">
    @if (!empty($eyebrow))<span class="eyebrow">{{ $eyebrow }}</span>@endif
    <h2 class="closer-h">{{ Cms::accentTitle($title) }}</h2>
    @if (!empty($text))<p class="closer-t">{{ $text }}</p>@endif
    <div class="closer-btns">
        <a class="btn btn-p" href="{{ $href ?? route('inquiry') }}">{{ __($quoteLabel) }}</a>
        @if ($mail !== '')<a class="btn btn-g" href="mailto:{{ $mail }}">{{ __($mailLabel) }}<span class="closer-mail">{{ $mail }}</span></a>@endif
    </div>
</div>
