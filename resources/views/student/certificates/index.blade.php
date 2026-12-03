@extends('layouts.app')

@section('title', 'My certificates')

@section('content')
<div class="page-head">
    <div>
        <h1>My certificates</h1>
        <p class="page-sub">QR-verified credentials. Share the verification link — anyone can validate it publicly.</p>
    </div>
</div>

@if($certificates->isEmpty())
    <div class="card">
        <x-empty-state icon="award" title="No certificates yet"
            text="Complete a course (100% of lessons) and pass its exam — your certificate is issued automatically."
            actionUrl="{{ route('student.learning.index') }}" actionLabel="Go to my learning"/>
    </div>
@else
    <div class="grid grid-3 gap-4">
        @foreach($certificates as $cert)
            <div class="card card-hover" style="padding:24px;text-align:center">
                <div class="verify-seal {{ $cert->isActive() ? 'ok' : 'bad' }}" style="width:64px;height:64px;margin-bottom:14px">
                    <svg class="icon" style="width:30px;height:30px"><use href="#i-{{ $cert->isActive() ? 'award' : 'slash' }}"/></svg>
                </div>
                <div class="fw-7 clamp-2" style="color:var(--text)">{{ $cert->course->title }}</div>
                <div class="text-xs mono text-muted mt-1">{{ $cert->certificate_number }}</div>
                <div class="mt-2"><x-status-badge :status="$cert->status"/></div>
                <div class="text-xs text-faint mt-2">Issued {{ $cert->issued_at?->format('M j, Y') }}</div>
                <div class="btn-group mt-4" style="justify-content:center">
                    <a href="{{ route('student.certificates.show', $cert) }}" class="btn btn-secondary btn-sm"><svg class="icon icon-sm"><use href="#i-eye"/></svg> View</a>
                    <a href="{{ url('/verify/'.$cert->uuid) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><svg class="icon icon-sm"><use href="#i-qr"/></svg> Verify</a>
                </div>
            </div>
        @endforeach
    </div>
    {{ $certificates->links() }}
@endif
@endsection