@extends('layouts.dashboard')
@section('title', 'Business profile')

@section('content')
<form method="POST" action="{{ route('dealer.profile.update') }}" enctype="multipart/form-data" class="dash-form" style="max-width:760px">
    @csrf @method('PATCH')

    <div class="dash-panel">
        <h2>Business details</h2>
        <div class="field-grid">
            <div class="field"><label>Business name *</label><input type="text" name="business_name" required value="{{ old('business_name', $dealer->business_name) }}"></div>
            <div class="field"><label>Contact name</label><input type="text" name="contact_name" value="{{ old('contact_name', $dealer->contact_name) }}"></div>
            <div class="field"><label>Phone</label><input type="text" name="phone" value="{{ old('phone', $dealer->phone) }}"></div>
            <div class="field"><label>WhatsApp</label><input type="text" name="whatsapp" value="{{ old('whatsapp', $dealer->whatsapp) }}"></div>
            <div class="field"><label>Public email</label><input type="email" name="public_email" value="{{ old('public_email', $dealer->public_email) }}"></div>
            <div class="field"><label>Dealer licence #</label><input type="text" name="license_no" value="{{ old('license_no', $dealer->license_no) }}"></div>
        </div>
    </div>

    <div class="dash-panel">
        <h2>Location</h2>
        <div class="field-grid">
            <div class="field"><label>Address</label><input type="text" name="address" value="{{ old('address', $dealer->address) }}"></div>
            <div class="field"><label>City</label><input type="text" name="city" value="{{ old('city', $dealer->city) }}"></div>
            <div class="field"><label>State</label><input type="text" name="state" value="{{ old('state', $dealer->state) }}"></div>
            <div class="field"><label>ZIP</label><input type="text" name="zip" value="{{ old('zip', $dealer->zip) }}"></div>
        </div>
    </div>

    <div class="dash-panel">
        <h2>About &amp; logo</h2>
        <div class="field"><label>Bio (internal. Buyers never see dealer details)</label><textarea name="bio" rows="4">{{ old('bio', $dealer->bio) }}</textarea></div>
        <div class="field" style="margin-top:12px"><label>Logo</label><input type="file" name="logo" accept="image/*"></div>
        @if($dealer->logo_path)<img src="{{ \Storage::url($dealer->logo_path) }}" alt="" class="thumb" style="width:80px;height:56px;margin-top:10px">@endif
    </div>

    <div class="dash-actions">
        <button class="btn">Save profile</button>
        <span class="badge badge--{{ $dealer->status }}">{{ ucfirst($dealer->status) }}</span>
    </div>
</form>
@endsection
