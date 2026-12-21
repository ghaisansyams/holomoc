@extends('layouts.admin')
@section('title', 'Website')
@section('content')
@php
    $menu = collect(\App\Support\AdminMenu::tree());
    $editLinks = function (array $n) {
        $links = [];
        if (!empty($n['url'])) $links[] = ['Edit', $n['url']];
        foreach ($n['children'] ?? [] as $c) if (!empty($c['url']) && !str_starts_with($c['id'], 'category:') && !str_starts_with($c['id'], 'product:')) $links[] = [$c['label'], $c['url']];
        return $links;
    };
@endphp
<div class="page-title mb-3"><h3>Website</h3><p class="text-subtitle text-muted">The left menu of the website, in the same order. Open a page to change its text, pictures and videos, or use the eye to hide it from the menu.</p></div>
<section class="section"><div class="card"><div class="card-body p-0"><div class="table-responsive">
<table class="table mb-0 align-middle wm-table">
    <thead><tr><th>Page</th><th>On the website</th><th class="text-end">Edit</th></tr></thead>
    <tbody>
    @foreach ($menu as $n)
        @if (isset($n['heading']))
            <tr class="table-active"><td colspan="3" class="small text-uppercase text-muted">{{ $n['heading'] }}</td></tr>
        @else
            @php $t = $n['toggle'] ?? null; $count = collect($n['children'])->flatMap(fn ($c) => $c['children'] ?: [$c])->count(); @endphp
            <tr>
                <td><strong>{{ $n['label'] }}</strong>@if (str_starts_with($n['id'], 'section:'))<div class="small text-muted">{{ $count }} {{ $count === 1 ? 'item' : 'items' }} inside. Open the section in the left menu to edit each one.</div>@endif</td>
                <td>@if (!$t)<span class="badge bg-light-secondary">Always</span>@elseif ($t['visible'])<span class="badge bg-success">Shown</span>@else<span class="badge bg-warning text-dark">Hidden</span>@endif</td>
                <td class="text-end">
                    @foreach ($editLinks($n) as [$label, $url])<a class="btn btn-sm btn-outline-primary mb-1" href="{{ $url }}">{{ $label }}</a> @endforeach
                </td>
            </tr>
        @endif
    @endforeach
    </tbody>
</table>
</div></div></div></section>
<h5 class="mt-4 mb-3">Other content</h5>
<section class="section"><div class="row">
@foreach (collect($docs)->only(['portfolio', 'pages', 'brand', 'nav']) as $key => [$name, $blurb])
    @php $row = $rows[$key] ?? null; $dirty = $row?->hasUnpublishedChanges(); @endphp
    <div class="col-12 col-md-6 col-xl-3"><div class="card h-100"><div class="card-body d-flex flex-column">
        <h6 class="card-title">{{ $name }}</h6>
        <p class="text-muted small">{{ $blurb }}</p>
        <p class="small mb-3">
            @if (!$row || (!$row->published && !$row->draft))<span class="dot"></span>Using built-in defaults
            @elseif ($dirty)<span class="dot dirty"></span>Unpublished changes
            @elseif ($row->published)<span class="dot live"></span>Published {{ $row->published_at?->diffForHumans() }}
            @else<span class="dot"></span>Draft only @endif
        </p>
        <div class="d-flex gap-2 mt-auto flex-wrap">
            <a class="btn btn-sm btn-primary" href="{{ route('admin.cms.edit', $key) }}">Edit in English</a>
            @unless (config('holomoc.auto_translate'))<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.cms.edit', [$key, 'lang' => 'id']) }}">Edit in Indonesian</a>@endunless
        </div>
    </div></div></div>
@endforeach
</div></section>
@endsection
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
