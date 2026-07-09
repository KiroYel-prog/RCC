<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'DejaVu Sans',sans-serif; font-size:11px; color:#1a1a1a; background:#fff; padding:16px; }

.header { text-align:center; padding-bottom:12px; border-bottom:3px solid #dc3545; margin-bottom:14px; }
.header h1 { font-size:18px; color:#dc3545; font-weight:bold; }
.header h2 { font-size:12px; color:#555; margin-top:3px; }

.donor-name { font-size:15px; font-weight:bold; text-align:center; margin-bottom:4px; }
.donor-meta { font-size:10px; color:#666; text-align:center; margin-bottom:2px; }

.divider { border-top:1px solid #eee; margin:12px 0; }

.stats-table { width:100%; border-collapse:collapse; margin-bottom:12px; }
.stats-table td { width:50%; text-align:center; padding:6px; }
.stat-val { font-size:18px; font-weight:bold; color:#dc3545; }
.stat-val-warn { font-size:13px; font-weight:bold; color:#e6a817; }
.stat-val-ok { font-size:13px; font-weight:bold; color:#198754; }
.stat-lbl { font-size:10px; color:#888; margin-top:2px; }

.section-title { font-size:11px; font-weight:bold; color:#dc3545; text-transform:uppercase; letter-spacing:0.5px; border-bottom:1px solid #eee; padding-bottom:3px; margin-bottom:8px; margin-top:12px; }

.info-table { width:100%; border-collapse:collapse; }
.info-table td { padding:3px 0; font-size:11px; vertical-align:top; }
.info-table td.lbl { color:#888; width:42%; }
.info-table td.val { font-weight:bold; }
.info-table td.blood-val { font-weight:bold; color:#dc3545; font-size:13px; }

.eligible-ok   { border:1px solid #c3e6cb; background:#d4edda; color:#155724; padding:8px; text-align:center; border-radius:4px; font-size:11px; }
.eligible-wait { border:1px solid #ffc107; background:#fff3cd; color:#856404; padding:8px; text-align:center; border-radius:4px; font-size:11px; }

.don-table { width:100%; border-collapse:collapse; font-size:10px; margin-top:4px; }
.don-table th { background:#f8f9fa; padding:5px 6px; text-align:left; border:1px solid #dee2e6; }
.don-table td { padding:4px 6px; border:1px solid #dee2e6; }

.footer { text-align:center; color:#aaa; font-size:9px; margin-top:16px; border-top:1px solid #eee; padding-top:8px; }
</style>
</head>
<body>

<div class="header">
    <h1>Philippine Red Cross</h1>
    <h2>Blood Donor Booklet</h2>
</div>

<div class="donor-name">{{ $user->name }}</div>
<div class="donor-meta">{{ $user->email }}</div>
@if($user->phone)<div class="donor-meta">{{ $user->phone }}</div>@endif
@if($user->birthdate)<div class="donor-meta">{{ $user->birthdate->format('F d, Y') }}</div>@endif
@if($user->address)
<div class="donor-meta">{{ $user->address }}{{ $user->city ? ', ' . $user->city : '' }}{{ $user->province ? ', ' . $user->province : '' }}</div>
@endif

<div class="divider"></div>

<table class="stats-table">
    <tr>
        <td>
            <div class="stat-val">{{ $donations->where('status','completed')->count() }}</div>
            <div class="stat-lbl">Total Donations</div>
        </td>
        <td>
            @if($nextEligible)
                @if($nextEligible->isPast())
                    <div class="stat-val-ok">Eligible Now</div>
                @else
                    <div class="stat-val-warn">{{ $nextEligible->format('M d, Y') }}</div>
                @endif
            @else
                <div class="stat-val-ok">Eligible Now</div>
            @endif
            <div class="stat-lbl">Next Donation</div>
        </td>
    </tr>
</table>

@if($medical && $medical->extraction_status === 'success')
<div class="section-title">Medical Information</div>
<table class="info-table">
    <tr><td class="lbl">Blood Type</td><td class="blood-val">{{ $medical->blood_type ?? '—' }}</td></tr>
    <tr><td class="lbl">Hemoglobin</td><td class="val">{{ $medical->hemoglobin ?? '—' }}</td></tr>
    <tr><td class="lbl">Blood Pressure</td><td class="val">{{ $medical->blood_pressure ?? '—' }}</td></tr>
    <tr><td class="lbl">Weight</td><td class="val">{{ $medical->weight ?? '—' }}</td></tr>
    <tr><td class="lbl">Exam Date</td><td class="val">{{ $medical->exam_date?->format('F d, Y') ?? '—' }}</td></tr>
    <tr><td class="lbl">Doctor</td><td class="val">{{ $medical->doctor_name ?? '—' }}</td></tr>
</table>
@endif

<div class="section-title">Donation Eligibility</div>
@if($nextEligible)
    @if($nextEligible->isPast())
        <div class="eligible-ok">You are eligible to donate now!</div>
    @else
        <div class="eligible-wait">Next eligible date: {{ $nextEligible->format('F d, Y') }} ({{ $nextEligible->diffForHumans() }})</div>
    @endif
@else
    <div class="eligible-ok">You are eligible to donate!</div>
@endif

<div class="section-title">Donation History</div>
@if($donations->isEmpty())
    <p style="color:#999;text-align:center;padding:8px;">No donation records yet.</p>
@else
<table class="don-table">
    <thead>
        <tr><th>Date</th><th>Venue</th><th>Blood Type</th><th>Volume</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach($donations as $d)
        <tr>
            <td>{{ $d->donated_at->format('M d, Y') }}</td>
            <td>{{ $d->venue ?? '—' }}</td>
            <td>{{ $d->blood_type ?? '—' }}</td>
            <td>{{ $d->volume_ml ? $d->volume_ml . ' mL' : '—' }}</td>
            <td>{{ $d->status === 'completed' ? 'Completed' : 'Deferred' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<div class="footer">
    Generated on {{ now()->format('F d, Y h:i A') }} | Philippine Red Cross Certificate System
</div>

</body>
</html>
