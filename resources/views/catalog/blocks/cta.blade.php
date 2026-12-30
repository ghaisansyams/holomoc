@push('closing')
@include('catalog.partials.cta-band', ['eyebrow' => __('Ready when you are'), 'title' => $b['title'], 'text' => $b['text'] ?? '', 'button' => $b['button'] ?: null, 'href' => $b['href'] ?: route('inquiry', ['product' => $product->slug])])
@endpush
