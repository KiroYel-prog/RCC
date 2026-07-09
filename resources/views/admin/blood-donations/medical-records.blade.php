@extends('layouts.app')
@section('title', 'Medical Records')
@section('page-title', 'Member Medical Records')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible py-2 mb-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Uploaded Medical Records</h6>
            <a href="{{ route('admin.blood-donations.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to Donations
            </a>
        </div>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Member</th><th>File</th><th>Uploaded</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td>{{ $r->user->name }}<br><small class="text-muted">{{ $r->user->email }}</small></td>
                    <td>
                        <small>{{ $r->original_name }}</small><br>
                        @if($r->file_data)
                        <a href="data:{{ $r->file_data_mime }};base64,{{ $r->file_data }}" download="{{ $r->original_name }}" class="btn btn-xs btn-outline-primary" style="font-size:11px;padding:1px 6px;">
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                        @endif
                    </td>
                    <td>{{ $r->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($r->verified)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if(!$r->verified)
                        <form method="POST" action="{{ route('admin.blood-donations.verify-medical', $r) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-success">Verify</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No medical records uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $records->links() }}
    </div>
</div>
@endsection
