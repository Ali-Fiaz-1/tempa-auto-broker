@extends('layouts.dashboard')
@section('title', 'Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="dash-form" style="max-width:680px">
    @csrf @method('PATCH')
    <div class="dash-panel">
        <h2>Business information</h2>
        <p class="muted" style="font-size:.85rem;margin-bottom:12px">Shown across the public site. Leave blank to fall back to the values in <span class="mono">config/broker.php</span>.</p>
        <div class="field-grid">
            <div class="field"><label>Business name</label><input type="text" name="business_name" value="{{ $settings['business_name'] ?? '' }}" placeholder="{{ config('broker.business.name') }}"></div>
            <div class="field"><label>Phone</label><input type="text" name="business_phone" value="{{ $settings['business_phone'] ?? '' }}" placeholder="{{ config('broker.business.phone') }}"></div>
            <div class="field"><label>Email</label><input type="text" name="business_email" value="{{ $settings['business_email'] ?? '' }}" placeholder="{{ config('broker.business.email') }}"></div>
            <div class="field"><label>Alt email</label><input type="text" name="business_email_alt" value="{{ $settings['business_email_alt'] ?? '' }}" placeholder="{{ config('broker.business.email_alt') }}"></div>
            <div class="field"><label>Address</label><input type="text" name="business_address" value="{{ $settings['business_address'] ?? '' }}" placeholder="{{ config('broker.business.address') }}"></div>
            <div class="field"><label>Hours</label><input type="text" name="business_hours" value="{{ $settings['business_hours'] ?? '' }}" placeholder="{{ config('broker.business.hours') }}"></div>
            <div class="field"><label>Years in business</label><input type="text" name="business_years" value="{{ $settings['business_years'] ?? '' }}" placeholder="{{ config('broker.business.years') }}"></div>
        </div>
    </div>
    <div class="dash-panel">
        <h2>Social &amp; hero</h2>
        <div class="field-grid">
            <div class="field"><label>Facebook URL</label><input type="text" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}"></div>
            <div class="field"><label>Instagram URL</label><input type="text" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}"></div>
        </div>
        <div class="field" style="margin-top:12px"><label>Hero headline</label><input type="text" name="hero_headline" value="{{ $settings['hero_headline'] ?? '' }}"></div>
        <div class="field" style="margin-top:12px"><label>Hero subline</label><textarea name="hero_subline" rows="2">{{ $settings['hero_subline'] ?? '' }}</textarea></div>
    </div>
    <div class="dash-actions"><button class="btn">Save settings</button></div>
</form>
@endsection
