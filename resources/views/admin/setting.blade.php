@extends('layouts.admin')
@section('title', 'Contact details')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12">
            <h3>Contact details</h3>
            <p class="text-muted mb-0">Shown in the site footer and on the Contact page.</p>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-body">
            @if (session('saved'))
                <div class="alert alert-success">{{ session('saved') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.setting.update', $setting->id) }}" style="max-width:640px">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $setting->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group mb-3">
                    <label for="phone_number">Phone or WhatsApp number</label>
                    <input id="phone_number" type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number', $setting->phone_number) }}" placeholder="62816712339" required>
                    <small class="text-muted">Digits with country code. The WhatsApp button uses this number.</small>
                    @error('phone_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="form-group mb-4">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="4" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $setting->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
</section>
@endsection
