@extends('layouts.app')
@section('title', 'My Certificates')
@section('page-title', 'My Certificates')

@section('content')
<div class="card">
    <div class="card-body">
        @if($certificates->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-award fs-1"></i>
                <p class="mt-2">No certificates yet. Attend events to earn certificates!</p>
                <a href="{{ route('member.events.index') }}" class="btn btn-dark btn-sm">Browse Events</a>
            </div>
        @else
            <div class="row g-3">
                @foreach($certificates as $cert)
                <div class="col-md-4">
                    <div class="card border h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3" style="font-size:3rem;color:#e94560"><i class="bi bi-award-fill"></i></div>
                            <h6 class="fw-bold">{{ $cert->event?->title ?? $cert->event_title ?? 'Certificate' }}</h6>
                            <p class="text-muted small">{{ $cert->event?->starts_at?->format('F d, Y') ?? ($cert->event_date ? \Carbon\Carbon::parse($cert->event_date)->format('F d, Y') : '—') }}</p>
                            <p class="text-muted small">Issued: {{ $cert->created_at->format('M d, Y') }}</p>
                            <a href="{{ route('member.certificates.download', $cert) }}" class="btn btn-dark btn-sm w-100">
                                <i class="bi bi-download me-1"></i>Download PDF
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
