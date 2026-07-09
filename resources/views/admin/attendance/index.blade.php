@extends('layouts.app')
@section('title', 'Attendance - ' . $event->title)
@section('page-title', 'Attendance: ' . $event->title)

@section('content')

{{-- Event Info + Template Status --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge bg-secondary fs-6"><i class="bi bi-calendar me-1"></i>{{ $event->starts_at->format('M d, Y h:i A') }}</span>
                    @if($event->location)
                        <span class="badge bg-light text-dark fs-6"><i class="bi bi-geo-alt me-1"></i>{{ $event->location }}</span>
                    @endif
                    <span class="badge bg-info text-dark fs-6"><i class="bi bi-people me-1"></i>{{ $registrations->count() }} Registered</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card {{ $event->certificate_template ? 'border-success' : 'border-warning' }}">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                @if($event->certificate_template)
                    <img src="{{ route('storage.file', $event->certificate_template) }}"
                         style="width:60px;height:45px;object-fit:cover;border-radius:4px;" alt="Template">
                    <div>
                        <div class="small fw-bold text-success"><i class="bi bi-check-circle-fill me-1"></i>Template Ready</div>
                        <a href="{{ route('admin.events.edit', $event) }}" class="small text-muted">Replace</a>
                    </div>
                @else
                    <div class="text-warning fs-2"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    <div>
                        <div class="small fw-bold text-warning">No Certificate Template</div>
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning btn-sm mt-1">
                            <i class="bi bi-upload me-1"></i>Upload Template
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Attendance Form --}}
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.attendance.mark', $event) }}">
            @csrf

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Registered Members</h6>
                    <p class="text-muted small mb-0">Check the members who attended this event. Certificates will be automatically generated for attendees.</p>
                </div>
                @if(!$registrations->isEmpty())
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-award me-1"></i>Save Attendance & Generate Certificates
                </button>
                @endif
            </div>

            @if($registrations->isEmpty())
                <div class="text-center text-muted py-5">
                    <i class="bi bi-people fs-1"></i>
                    <p class="mt-2">No registered members for this event.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width:50px;">
                                    <input type="checkbox" id="checkAll" class="form-check-input" title="Select All">
                                </th>
                                <th>Member</th>
                                <th>Username / Email</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Certificate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $reg)
                            <tr>
                                <td>
                                    <input type="checkbox" name="attended[]" value="{{ $reg->id }}"
                                        class="form-check-input attendee-check"
                                        {{ $reg->status === 'attended' ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $reg->user->name }}</div>
                                </td>
                                <td class="text-muted small">{{ $reg->user->email }}</td>
                                <td class="text-muted small">{{ $reg->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($reg->status === 'attended')
                                        <span class="badge bg-success"><i class="bi bi-check me-1"></i>Attended</span>
                                    @elseif($reg->status === 'absent')
                                        <span class="badge bg-danger"><i class="bi bi-x me-1"></i>Absent</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Registered</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $cert = \App\Models\Certificate::where('user_id', $reg->user_id)
                                                    ->where('event_id', $reg->event_id)->first();
                                    @endphp
                                    @if($cert)
                                        <a href="{{ route('admin.certificates.download', $cert) }}"
                                           class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-download me-1"></i>Download
                                        </a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        <span id="checkedCount">0</span> selected
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-award me-1"></i>Save Attendance & Generate Certificates
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>

<script>
const checkAll = document.getElementById('checkAll');
const checks   = document.querySelectorAll('.attendee-check');
const counter  = document.getElementById('checkedCount');

function updateCount() {
    counter.textContent = document.querySelectorAll('.attendee-check:checked').length;
}

checkAll?.addEventListener('change', function() {
    checks.forEach(c => c.checked = this.checked);
    updateCount();
});

checks.forEach(c => c.addEventListener('change', updateCount));
updateCount();
</script>
@endsection
