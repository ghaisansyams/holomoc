@extends('layouts.app')
@section('sidebar')
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/menu.css') }}">@endpush
@push('script')<script src="{{ asset('admin-cms/menu.js') }}"></script>@endpush
<li class="sidebar-title">Dashboard</li>
<li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link" title="Dashboard"><i class="bi bi-house-fill"></i><span>Dashboard</span></a>
</li>
<li class="sidebar-title">Website</li>
<li class="wm-wrap">
    <ul class="wm-tree" data-toggle-url="{{ route('admin.menu.toggle') }}">
        @foreach (\App\Support\AdminMenu::tree() as $node)
            @if (isset($node['heading']))
                <li class="wm-heading">{{ $node['heading'] }}</li>
            @else
                @include('admin.partials.menu-node', ['node' => $node])
            @endif
        @endforeach
    </ul>
</li>
<li class="sidebar-title">Website settings</li>
<li class="sidebar-item {{ request()->is('admin/cms/portfolio') ? 'active' : '' }}">
    <a href="{{ route('admin.cms.edit', 'portfolio') }}" class="sidebar-link" title="Portfolio"><i class="bi bi-images"></i><span>Portfolio</span></a>
</li>
<li class="sidebar-item {{ request()->is('admin/cms/pages') ? 'active' : '' }}">
    <a href="{{ route('admin.cms.edit', 'pages') }}" class="sidebar-link" title="All products and Articles page text"><i class="bi bi-card-text"></i><span>All products and Articles text</span></a>
</li>
<li class="sidebar-item {{ request()->is('admin/cms/brand') ? 'active' : '' }}">
    <a href="{{ route('admin.cms.edit', 'brand') }}" class="sidebar-link" title="Logo, colours and footer"><i class="bi bi-palette"></i><span>Logo, colours and footer</span></a>
</li>
<li class="sidebar-item {{ request()->is('admin/cms/nav') ? 'active' : '' }}">
    <a href="{{ route('admin.cms.edit', 'nav') }}" class="sidebar-link" title="Menu order and labels"><i class="bi bi-list-nested"></i><span>Menu order and labels</span></a>
</li>
<li class="sidebar-item {{ Route::is('admin.media.*') ? 'active' : '' }}">
    <a href="{{ route('admin.media.index') }}" class="sidebar-link" title="Media library"><i class="bi bi-folder2-open"></i><span>Media library</span></a>
</li>
@unless (config('holomoc.auto_translate'))
<li class="sidebar-item {{ Route::is('admin.translations.*') ? 'active' : '' }}">
    <a href="{{ route('admin.translations.index') }}" class="sidebar-link" title="Translations"><i class="bi bi-translate"></i><span>Translations</span></a>
</li>
@endunless
<li class="sidebar-item">
    <a href="{{ route('cms-preview', ['mode' => 'on', 'to' => '/']) }}" target="_blank" class="sidebar-link" title="Preview drafts"><i class="bi bi-eye-fill"></i><span>Preview drafts</span></a>
</li>
<li class="sidebar-title">Orders and messages</li>
<li class="sidebar-item {{ Route::is('admin.inquiry.*') ? 'active' : '' }}">
    <a href="{{ route('admin.inquiry.index') }}" class="sidebar-link {{ $inquiryCount > 0 ? 'has-badge' : '' }}" title="Inquiry">
        <span class="sidebar-content"><i class="bi bi-envelope-fill"></i><span>Inquiry</span></span>
        @if ($inquiryCount > 0)<span class="badge bg-danger">{{ $inquiryCount }}</span>@endif
    </a>
</li>
<li class="sidebar-title">Catalog data</li>
<li class="sidebar-item {{ Route::is('admin.section.*') ? 'active' : '' }}">
    <a href="{{ route('admin.section.index') }}" class="sidebar-link" title="Sections"><i class="bi bi-collection-fill"></i><span>Add or order sections</span></a>
</li>
<li class="sidebar-item {{ Route::is('admin.category.*') ? 'active' : '' }}">
    <a href="{{ route('admin.category.index') }}" class="sidebar-link" title="Categories"><i class="bi bi-tag-fill"></i><span>Add or order categories</span></a>
</li>
<li class="sidebar-item {{ Route::is('admin.product.index') ? 'active' : '' }}">
    <a href="{{ route('admin.product.index') }}" class="sidebar-link" title="Products"><i class="bi bi-box"></i><span>Add or delete products</span></a>
</li>
<li class="sidebar-title">Account and setup</li>
<li class="sidebar-item {{ Route::is('admin.user.*') ? 'active' : '' }}">
    <a href="{{ route('admin.user.index') }}" class="sidebar-link" title="User"><i class="bi bi-person-fill"></i><span>User</span></a>
</li>
<li class="sidebar-item {{ Route::is('admin.setting.*') ? 'active' : '' }}">
    <a href="{{ route('admin.setting.index') }}" class="sidebar-link" title="Contact details"><i class="bi bi-telephone-fill"></i><span>Contact details</span></a>
</li>
{{-- Mazer's sidebar script scrolls to .sidebar-item.active and fails when there is none; the menu tree marks its own active row. --}}
<li class="sidebar-item active" hidden aria-hidden="true"></li>
<li class="sidebar-item">
    <a href="{{ route('admin.logout') }}" class="sidebar-link logout" title="Logout"><i class="bi bi-box-arrow-in-left"></i><span>Logout</span></a>
</li>
@endsection
@section('main')
<div id="main" class="p-3 p-md-4 p-lg-5">
  <div class="d-flex justify-content-between py-3 d-block d-xl-none align-items-center">
    <a href="{{ route('index') }}"><img src="{{ asset('holomoc.png') }}" width="150" alt=""></a>
    <a href="#" class="burger-btn d-block d-xl-none">
      <i class="bi bi-justify fs-3 text-white"></i>
    </a>
  </div>
  @yield('content')
  <footer class="mt-auto">
      <div class="footer clearfix mb-0 text-muted">
          <div class="float-start">
              <div>Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reversed.</div>
          </div>
          <div class="float-end">
          </div>
      </div>
  </footer>
</div>
@endsection