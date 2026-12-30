@push('closing')
    @include('catalog.partials.cta-band', ['eyebrow' => __($eyebrow ?? 'Next step'), 'title' => __($title ?? 'Have a venue in mind?'), 'text' => __($text ?? 'Tell us about the space, the audience and the goal. We will come back with a concept, a rough budget and a timeline.'), 'button' => $button ?? null])
@endpush
