@extends('layouts.dashboard')
@section('title', 'Message from '.$message->name)

@section('content')
<div class="dash-panel" style="max-width:640px">
    <p class="muted mono" style="font-size:.8rem">
        {{ $message->name }} &lt;{{ $message->email }}&gt;{{ $message->phone ? ', '.$message->phone : '' }}<br>
        {{ $message->created_at->format('M j, Y g:i a') }}
    </p>
    <h2 style="margin:14px 0 10px">{{ $message->subject ?: 'No subject' }}</h2>
    <p style="white-space:pre-wrap">{{ $message->message }}</p>
    <div class="dash-actions" style="margin-top:20px">
        <a href="mailto:{{ $message->email }}" class="btn btn--sm">Reply by email</a>
        <a href="{{ route('admin.contact.index') }}" class="btn btn--ghost btn--sm">Back</a>
    </div>
</div>
@endsection
