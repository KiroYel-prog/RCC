@extends('layouts.app')
@section('title', 'Blood Donor Booklet')
@section('page-title', 'Blood Donor Booklet')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible py-2 mb-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible py-2 mb-3">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@if(!$unlocked)
{{-- LOCKED STATE --}}
<div class="card text-center py-5">
    <div class="card-body">
        @if($medical && $medical->extraction_status === 'failed')
        <div style="font-size:4rem;color:#dc3545;"><i class="bi bi-file-earmark-x-fill"></i></div>
        <h4 class="fw-bold mt-3">Verification Failed</h4>
        <div class="alert alert-danger d-inline-block mt-2 mb-3 text-start" style="max-width:450px;">
            <i class="bi bi-exclamation-triangle me-1"></i>{{ $medical->extraction_notes }}
        </div>
        <p class="text-muted mb-3">Please upload a clearer or valid medical record.</p>
        <form method="POST" action="{{ route('member.booklet.reset-medical') }}" class="mb-3">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Clear & Start Over
            </button>
        </form>
        @else
        <div style="font-size:4rem;color:#dc3545;"><i class="bi bi-lock-fill"></i></div>
        <h4 class="fw-bold mt-3">Booklet Locked</h4>
        <p class="text-muted mb-4">Upload your medical record to unlock your Blood Donor Booklet.<br>
        <small class="text-muted">The system will automatically verify and extract your medical information.</small></p>
        @endif
        <form method="POST" action="{{ route('member.booklet.upload-medical') }}" enctype="multipart/form-data" class="d-inline-block text-start" style="max-width:480px;width:100%;">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Medical Record <span class="text-muted small">(PDF, JPG, PNG — max 5MB)</span></label>
                <input type="file" name="medical_record" id="medicalFileInput" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                @error('medical_record')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div id="ocrStatus" class="mt-2 d-none">
                    <div class="d-flex align-items-center gap-2 text-muted small">
                        <div class="spinner-border spinner-border-sm text-danger"></div>
                        <span id="ocrStatusText">Reading document...</span>
                    </div>
                </div>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Blood Type <span class="text-danger">*</span></label>
                    <select name="blood_type" id="field_blood_type" class="form-select form-select-sm" required>
                        <option value="">— Select —</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                        <option value="{{ $bt }}">{{ $bt }}</option>
                        @endforeach
                    </select>
                    @error('blood_type')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Hemoglobin <span class="text-danger">*</span></label>
                    <input type="text" name="hemoglobin" id="field_hemoglobin" class="form-control form-control-sm" placeholder="e.g. 14.5 g/dL" required>
                    @error('hemoglobin')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Blood Pressure <span class="text-danger">*</span></label>
                    <input type="text" name="blood_pressure" id="field_blood_pressure" class="form-control form-control-sm" placeholder="e.g. 120/80 mmHg" required>
                    @error('blood_pressure')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Weight <span class="text-danger">*</span></label>
                    <input type="text" name="weight" id="field_weight" class="form-control form-control-sm" placeholder="e.g. 65 kg" required>
                    @error('weight')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Exam Date <span class="text-danger">*</span></label>
                    <input type="date" name="exam_date" id="field_exam_date" class="form-control form-control-sm" required>
                    @error('exam_date')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Doctor's Name <span class="text-danger">*</span></label>
                    <input type="text" name="doctor_name" id="field_doctor_name" class="form-control form-control-sm" placeholder="Dr. Juan Dela Cruz" required>
                    @error('doctor_name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-danger w-100 mt-2"><i class="bi bi-upload me-1"></i>Upload & Unlock Booklet</button>
        </form>
    </div>
</div>

@else
{{-- UNLOCKED STATE --}}
<div class="row g-4">

    {{-- Donor Info Card --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div style="font-size:3rem;color:#dc3545;"><i class="bi bi-droplet-fill"></i></div>
                <h5 class="fw-bold mt-2">{{ $user->name }}</h5>
                <p class="text-muted small mb-1">{{ $user->email }}</p>
                @if($user->phone)<p class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</p>@endif
                @if($user->birthdate)<p class="text-muted small mb-1"><i class="bi bi-calendar me-1"></i>{{ $user->birthdate->format('F d, Y') }}</p>@endif
                @if($user->address)<p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $user->address }}</p>@endif

                <hr>
                <div class="d-flex justify-content-around text-center">
                    <div>
                        <div class="fw-bold fs-4 text-danger">{{ $donations->where('status','completed')->count() }}</div>
                        <div class="text-muted small">Total Donations</div>
                    </div>
                    <div>
                        @if($nextEligible)
                            <div class="fw-bold fs-6 {{ $nextEligible->isPast() ? 'text-success' : 'text-warning' }}">
                                {{ $nextEligible->isPast() ? 'Eligible Now' : $nextEligible->format('M d, Y') }}
                            </div>
                        @else
                            <div class="fw-bold text-success">Eligible Now</div>
                        @endif
                        <div class="text-muted small">Next Donation</div>
                    </div>
                </div>

                <hr>
                <div class="text-start small">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">Medical Info</span>
                        @if($medical->extraction_status === 'success')
                            <span class="badge bg-success"><i class="bi bi-check me-1"></i>Verified</span>
                        @elseif($medical->extraction_status === 'failed')
                            <span class="badge bg-danger">Failed</span>
                        @else
                            <span class="badge bg-warning text-dark">Processing</span>
                        @endif
                    </div>
                    @if($medical->extraction_status === 'success')
                    <table class="table table-sm mb-0" style="font-size:12px;">
                        <tr><td class="text-muted">Blood Type</td><td class="fw-bold text-danger">{{ $medical->blood_type ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Hemoglobin</td><td>{{ $medical->hemoglobin ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Blood Pressure</td><td>{{ $medical->blood_pressure ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Weight</td><td>{{ $medical->weight ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Exam Date</td><td>{{ $medical->exam_date?->format('M d, Y') ?? '—' }}</td></tr>
                        <tr><td class="text-muted">Doctor</td><td>{{ $medical->doctor_name ?? '—' }}</td></tr>
                    </table>
                    @elseif($medical->extraction_status === 'failed')
                    <div class="alert alert-danger py-1 px-2 small mb-0">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ $medical->extraction_notes }}
                    </div>
                    @endif
                </div>

                <div class="mt-3 d-grid gap-2">
                    <a href="{{ route('member.booklet.download') }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-download me-1"></i>Download PDF Booklet
                    </a>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#updateMedicalModal">
                        <i class="bi bi-arrow-repeat me-1"></i>Update Medical Record
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Donation History --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar3 me-1"></i>Donation History</h6>
                @if($donations->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="bi bi-droplet fs-2"></i><br>No donation records yet.
                </div>
                @else
                <div id="donationCalendar"></div>
                @endif
            </div>
        </div>
    </div>

</div>
@endif

{{-- Update Medical Record Modal --}}
@if($unlocked)
<div class="modal fade" id="updateMedicalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-medical me-1"></i>Update Medical Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('member.booklet.upload-medical') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Medical Record File <span class="text-danger">*</span></label>
                        <input type="file" name="medical_record" id="updateMedicalFile" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div id="updateOcrStatus" class="mt-1 d-none">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <div class="spinner-border spinner-border-sm text-danger"></div>
                                <span id="updateOcrText">Reading document...</span>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Blood Type <span class="text-danger">*</span></label>
                            <select name="blood_type" id="update_blood_type" class="form-select form-select-sm" required>
                                <option value="">— Select —</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}" {{ $medical->blood_type === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Hemoglobin <span class="text-danger">*</span></label>
                            <input type="text" name="hemoglobin" id="update_hemoglobin" class="form-control form-control-sm" value="{{ $medical->hemoglobin }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Blood Pressure <span class="text-danger">*</span></label>
                            <input type="text" name="blood_pressure" id="update_blood_pressure" class="form-control form-control-sm" value="{{ $medical->blood_pressure }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Weight <span class="text-danger">*</span></label>
                            <input type="text" name="weight" id="update_weight" class="form-control form-control-sm" value="{{ $medical->weight }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Exam Date <span class="text-danger">*</span></label>
                            <input type="date" name="exam_date" id="update_exam_date" class="form-control form-control-sm" value="{{ $medical->exam_date?->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Doctor's Name <span class="text-danger">*</span></label>
                            <input type="text" name="doctor_name" id="update_doctor_name" class="form-control form-control-sm" value="{{ $medical->doctor_name }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if(!$unlocked)
@push('scripts')<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
@endpush
@push('scripts')
<script>
// OCR for initial upload form
document.getElementById('medicalFileInput').addEventListener('change', async function() {
    var file = this.files[0];
    if (!file) return;

    var status    = document.getElementById('ocrStatus');
    var statusTxt = document.getElementById('ocrStatusText');
    status.classList.remove('d-none');
    statusTxt.textContent = 'Reading document with OCR... (this may take 10-30 seconds)';

    try {
        var worker = await Tesseract.createWorker('eng');
        var result = await worker.recognize(file);
        await worker.terminate();

        var text = result.data.text;
        statusTxt.textContent = 'OCR complete! Filling in fields...';

        // Parse and auto-fill
        autoFill(text);

        setTimeout(function() { status.classList.add('d-none'); }, 2000);
    } catch(e) {
        statusTxt.textContent = 'OCR failed — please fill in manually.';
        setTimeout(function() { status.classList.add('d-none'); }, 3000);
    }
});

function autoFill(text) {
    // Blood type
    var btMatch = text.match(/\b(blood\s*type|blood\s*group)[:\s]*([ABO]{1,2}[+-])/i)
                || text.match(/\b(A|B|AB|O)[+-]\b/);
    if (btMatch) {
        var bt = (btMatch[2] || btMatch[0]).trim().toUpperCase();
        var sel = document.getElementById('field_blood_type');
        for (var i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value === bt) { sel.selectedIndex = i; break; }
        }
    }

    // Hemoglobin
    var hgbMatch = text.match(/\b(hemoglobin|hgb|hb)[:\s]*(\d{1,2}\.?\d*)\s*(g\/dl|g\/dL)?/i)
                 || text.match(/\b(\d{1,2}\.\d)\s*g\/dL/i);
    if (hgbMatch) {
        document.getElementById('field_hemoglobin').value = (hgbMatch[2] || hgbMatch[1]) + ' g/dL';
    }

    // Blood pressure
    var bpMatch = text.match(/\b(blood\s*pressure|bp)[:\s]*(\d{2,3}\/\d{2,3})/i)
               || text.match(/\b(\d{2,3}\/\d{2,3})\s*(mmhg)?/i);
    if (bpMatch) {
        document.getElementById('field_blood_pressure').value = (bpMatch[2] || bpMatch[1]) + ' mmHg';
    }

    // Weight
    var wtMatch = text.match(/\b(weight|wt)[:\s]*(\d{2,3}\.?\d*)\s*(kg|lbs)?/i)
               || text.match(/\b(\d{2,3})\s*kg\b/i);
    if (wtMatch) {
        document.getElementById('field_weight').value = (wtMatch[2] || wtMatch[1]) + ' ' + (wtMatch[3] || 'kg');
    }

    // Exam date
    var dateMatch = text.match(/\b(\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})\b/)
                 || text.match(/\b(january|february|march|april|may|june|july|august|september|october|november|december)\s+\d{1,2},?\s+\d{4}/i);
    if (dateMatch) {
        try {
            var d = new Date(dateMatch[1] || dateMatch[0]);
            if (!isNaN(d)) {
                document.getElementById('field_exam_date').value = d.toISOString().split('T')[0];
            }
        } catch(e) {}
    }

    // Doctor name
    var drMatch = text.match(/\b(dr\.?|doctor)\s+([A-Z][a-z]+(?:\s+[A-Z][a-z]+){1,3})/i)
               || text.match(/([A-Z][a-z]+(?:\s+[A-Z][a-z]+){1,3}),?\s*M\.?D\.?/i);
    if (drMatch) {
        document.getElementById('field_doctor_name').value = 'Dr. ' + (drMatch[2] || drMatch[1]).trim();
    }
}
</script>
@endpush
@endif

@if($unlocked)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script>
// OCR for update modal
document.getElementById('updateMedicalFile').addEventListener('change', async function() {
    var file = this.files[0];
    if (!file) return;
    var status = document.getElementById('updateOcrStatus');
    var txt    = document.getElementById('updateOcrText');
    status.classList.remove('d-none');
    txt.textContent = 'Reading document... (10-30 seconds)';
    try {
        var worker = await Tesseract.createWorker('eng');
        var result = await worker.recognize(file);
        await worker.terminate();
        var text = result.data.text;
        txt.textContent = 'Done! Fields updated.';

        // Blood type
        var btMatch = text.match(/\b(blood\s*type|blood\s*group)[:\s]*([ABO]{1,2}[+-])/i) || text.match(/\b(A|B|AB|O)[+-]\b/);
        if (btMatch) {
            var bt = (btMatch[2] || btMatch[0]).trim().toUpperCase();
            var sel = document.getElementById('update_blood_type');
            for (var i = 0; i < sel.options.length; i++) { if (sel.options[i].value === bt) { sel.selectedIndex = i; break; } }
        }
        var hgb = text.match(/\b(hemoglobin|hgb|hb)[:\s]*(\d{1,2}\.?\d*)/i) || text.match(/\b(\d{1,2}\.\d)\s*g\/dL/i);
        if (hgb) document.getElementById('update_hemoglobin').value = (hgb[2] || hgb[1]) + ' g/dL';
        var bp = text.match(/\b(blood\s*pressure|bp)[:\s]*(\d{2,3}\/\d{2,3})/i) || text.match(/\b(\d{2,3}\/\d{2,3})/);
        if (bp) document.getElementById('update_blood_pressure').value = (bp[2] || bp[1]) + ' mmHg';
        var wt = text.match(/\b(weight|wt)[:\s]*(\d{2,3}\.?\d*)\s*(kg|lbs)?/i) || text.match(/\b(\d{2,3})\s*kg\b/i);
        if (wt) document.getElementById('update_weight').value = (wt[2] || wt[1]) + ' ' + (wt[3] || 'kg');
        var dt = text.match(/\b(\d{1,2}[\/\-]\d{1,2}[\/\-]\d{4})\b/);
        if (dt) { try { var d = new Date(dt[1]); if (!isNaN(d)) document.getElementById('update_exam_date').value = d.toISOString().split('T')[0]; } catch(e){} }
        var dr = text.match(/\b(dr\.?|doctor)\s+([A-Z][a-z]+(?:\s+[A-Z][a-z]+){1,3})/i) || text.match(/([A-Z][a-z]+(?:\s+[A-Z][a-z]+){1,3}),?\s*M\.?D\.?/i);
        if (dr) document.getElementById('update_doctor_name').value = 'Dr. ' + (dr[2] || dr[1]).trim();

        setTimeout(function() { status.classList.add('d-none'); }, 2000);
    } catch(e) {
        txt.textContent = 'OCR failed — please fill in manually.';
        setTimeout(function() { status.classList.add('d-none'); }, 3000);
    }
});
</script>
@endpush
@endif

@if($unlocked && $donations->isNotEmpty())
{{-- v2 --}}
@push('styles')<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var events = @json($donationEvents);

    var calendar = new FullCalendar.Calendar(document.getElementById('donationCalendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,listYear'
        },
        events: events,
        eventClick: function(info) {
            var p = info.event.extendedProps;
            Swal.fire({
                title: info.event.title,
                html:
                    '<table class="table table-sm text-start mt-2">' +
                    '<tr><td class="text-muted">Venue</td><td><strong>' + p.venue + '</strong></td></tr>' +
                    '<tr><td class="text-muted">Blood Type</td><td><strong>' + p.blood_type + '</strong></td></tr>' +
                    '<tr><td class="text-muted">Volume</td><td><strong>' + p.volume + '</strong></td></tr>' +
                    '<tr><td class="text-muted">Status</td><td><span class="badge ' + (p.status === 'completed' ? 'bg-success' : 'bg-danger') + '">' + p.status + '</span></td></tr>' +
                    (p.notes ? '<tr><td class="text-muted">Notes</td><td>' + p.notes + '</td></tr>' : '') +
                    '</table>',
                icon: p.status === 'completed' ? 'success' : 'info',
                confirmButtonColor: '#dc3545',
            });
        },
        height: 'auto',
    });

    calendar.render();
});
</script>
@endpush
@endif

@endsection
