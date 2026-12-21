@extends('layouts.admin')
@section('title', 'Dashboard')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}"><link rel="stylesheet" href="{{ asset('admin-cms/dash.css') }}?v={{ filemtime(public_path('admin-cms/dash.css')) }}">@endpush
@section('content')
<div class="page-title mb-3"><h3>Dashboard</h3><p class="text-subtitle text-muted">Live numbers from the database.</p></div>
<section class="section">
    <div class="row dcards">
        @php
            // each card gets its own little stack of layers, drawn in CSS and tilted into 3D
            $scenes = [
                'products' => [['0px','0px','0px','74px','74px','14px','.45'], ['0px','0px','22px','74px','74px','14px','.7'], ['0px','0px','44px','74px','74px','14px','1']],
                'categories' => [['-22px','-22px','0px','40px','40px','10px','.55'], ['24px','-22px','14px','40px','40px','10px','.75'], ['-22px','24px','28px','40px','40px','10px','.9'], ['24px','24px','8px','40px','40px','10px','1']],
                'articles' => [['-16px','8px','0px','58px','78px','8px','.45'], ['0px','0px','20px','58px','78px','8px','.7'], ['16px','-8px','40px','58px','78px','8px','1']],
                'media' => [['0px','0px','0px','90px','62px','10px','.5'], ['-8px','6px','24px','90px','62px','10px','.8'], ['22px','-14px','52px','30px','30px','50%','1']],
                'inquiries' => [['-6px','8px','0px','84px','54px','16px','.55'], ['12px','-10px','26px','58px','38px','14px','1']],
            ];
            $cards = [
                ['products', 'Products', $stats['products'], route('admin.product.index'), $stats['published'] . ' published · ' . $stats['drafts'] . ' draft'],
                ['categories', 'Categories', $stats['categories'], route('admin.category.index'), $stats['sections'] . ' sections'],
                ['articles', 'Articles', $stats['articles'], route('admin.article.index'), $stats['articles_published'] . ' published'],
                ['media', 'Media files', $stats['media'], route('admin.media.index'), 'in the library'],
                ['inquiries', 'Inquiries', $stats['inquiries'], route('admin.inquiry.index'), $stats['inquiries_new'] > 0 ? $stats['inquiries_new'] . ' new' : 'all read'],
            ];
        @endphp
        @foreach ($cards as [$kind, $label, $n, $url, $sub])
            <div class="col-6 col-lg-4 col-xl mb-3">
                <a href="{{ $url }}" class="dcard" style="--i: {{ $loop->index }}">
                    <span class="dc-label">{{ $label }}</span>
                    <span class="dc-num" data-to="{{ $n }}">{{ $n }}</span>
                    <span class="dc-sub">{{ $sub }}</span>
                    <span class="dc-scene" aria-hidden="true"><span class="dc-iso">
                        @foreach ($scenes[$kind] as [$x, $y, $z, $w, $h, $r, $o])<i style="--x:{{ $x }};--y:{{ $y }};--z:{{ $z }};--w:{{ $w }};--h:{{ $h }};--r:{{ $r }};--o:{{ $o }}"></i>@endforeach
                    </span></span>
                </a>
            </div>
        @endforeach
    </div>
    <div class="row dpanels">
        <div class="col-12 col-xl-7 mb-3">
            <div class="dpanel h-100">
                <div class="dp-head"><h5>Recent updates</h5><span class="dp-count">{{ count($recent) }}</span></div>
                @forelse ($recent as $r)
                    <a href="{{ $r['url'] }}" class="dp-row" style="--i: {{ $loop->index }}">
                        <span class="dp-dot {{ $r['draft'] ? 'is-draft' : '' }}" aria-hidden="true"></span>
                        <span class="dp-main">
                            <span class="dp-title">{{ $r['title'] }}</span>
                            <span class="dp-meta">{{ $r['type'] }}@if ($r['draft']) <b class="dp-chip">Unpublished</b>@endif</span>
                        </span>
                        <time class="dp-time">{{ $r['at']?->diffForHumans() }}</time>
                    </a>
                @empty
                    <p class="dp-empty">Nothing has been created yet. Start with <a href="{{ route('admin.product.index') }}">a product</a> or <a href="{{ route('admin.cms.edit', 'home') }}">the homepage</a>.</p>
                @endforelse
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="dpanel mb-3">
                <div class="dp-head"><h5>Latest inquiries</h5>@if ($stats['inquiries_new'] > 0)<span class="dp-count is-new">{{ $stats['inquiries_new'] }} new</span>@endif</div>
                @forelse ($latest as $q)
                    <a href="{{ route('admin.inquiry.index') }}" class="dp-row" style="--i: {{ $loop->index }}">
                        <span class="dp-dot {{ $q->mark ? 'is-read' : '' }}" aria-hidden="true"></span>
                        <span class="dp-main">
                            <span class="dp-title">{{ $q->name }}</span>
                            <span class="dp-meta dp-clip">{{ $q->product?->name ?: 'General inquiry' }} · {{ \Illuminate\Support\Str::limit($q->message, 60) }}</span>
                        </span>
                        <time class="dp-time">{{ $q->created_at?->diffForHumans(null, true, true) }}</time>
                    </a>
                @empty
                    <p class="dp-empty">No inquiries yet. Messages from the Get in touch form will show up here.</p>
                @endforelse
                @if ($stats['inquiries'] > 5)<a class="dp-more" href="{{ route('admin.inquiry.index') }}">See all {{ $stats['inquiries'] }} inquiries</a>@endif
            </div>
            <div class="dpanel">
                <div class="dp-head"><h5>To do</h5></div>
                @forelse ($todo as $a)
                    <a href="{{ $a['url'] }}" class="dp-att" style="--i: {{ $loop->index }}">
                        <span class="dp-n"><i class="bi {{ $a['icon'] }}"></i></span>
                        <span class="dp-main">
                            <span class="dp-title">{{ $a['n'] }} {{ $a['n'] == 1 ? $a['one'] : $a['many'] }}</span>
                            <span class="dp-meta">{{ $a['hint'] }}</span>
                        </span>
                    </a>
                @empty
                    <p class="dp-empty">Nothing is waiting. Everything you edited is live.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')<script src="{{ asset('admin-cms/dash.js') }}?v={{ filemtime(public_path('admin-cms/dash.js')) }}"></script>@endpush
