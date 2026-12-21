@extends('layouts.admin')
@section('title', 'Page header: ' . $row->name)
@push('style')<link rel="stylesheet" href="{{ asset('admin-cms/cms.css') }}">@endpush
@section('content')
<div class="page-title mb-3">
    <h3>{{ $row->name }}</h3>
    <p class="text-subtitle text-muted">The intro text and the picture at the top of the {{ $type }} page.</p>
</div>
@if (session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
<section class="section"><div class="card"><div class="card-body">
<form method="post" action="{{ route('admin.header.update', [$type, $row->id]) }}" id="headerForm">
    @csrf
    <div class="mb-3">
        <label class="form-label" for="description">Intro text</label>
        <textarea class="form-control" id="description" name="description" rows="4" maxlength="1000">{{ old('description', $row->getRawOriginal('description')) }}</textarea>
        <div class="form-text">Shown under the title. The Indonesian version is written under Translations.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Picture</label>
        <input type="hidden" name="image" id="image" value="{{ old('image', $row->image) }}">
        <div id="imageBox" class="d-flex align-items-center gap-3">
            <img id="imagePreview" src="{{ $image }}" alt="" style="width:160px;height:100px;object-fit:cover;border-radius:12px;background:#222;{{ $image ? '' : 'display:none' }}">
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" id="pickImage">Choose picture</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearImage">Remove</button>
            </div>
        </div>
        <div class="form-text">Optional. A wide photo works best.</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save</button>
        <a class="btn btn-outline-secondary" href="{{ $url }}" target="_blank" rel="noopener">View the page</a>
    </div>
</form>
</div></div></section>
@endsection
@push('script')
<script src="{{ asset('admin-cms/media.js') }}"></script>
<script>
(function () {
  var f = document.getElementById('image'), p = document.getElementById('imagePreview');
  document.getElementById('pickImage').addEventListener('click', function () {
    CmsMedia.pick(function (m) { f.value = m.path || m.url || ''; p.src = m.url || m.path || ''; p.style.display = ''; }, { type: 'image' });
  });
  document.getElementById('clearImage').addEventListener('click', function () { f.value = ''; p.removeAttribute('src'); p.style.display = 'none'; });
})();
</script>
@endpush
