@extends('layouts.app')
@section('title', 'Blood Donations')
@section('page-title', 'Blood Donation Records')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible py-2 mb-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">

    {{-- Add Record Form --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-1"></i>Add Donation Record</h6>
                <form method="POST" action="{{ route('admin.blood-donations.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Member</label>
                        <select name="user_id" class="form-select form-select-sm" required>
                            <option value="">— Select member —</option>
                            @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('user_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Donation Date</label>
                        <input type="date" name="donated_at" class="form-control form-control-sm" value="{{ old('donated_at', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Venue</label>
                        <input type="text" name="venue" class="form-control form-control-sm" value="{{ old('venue') }}" placeholder="e.g. PRC Chapter Office">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Blood Type</label>
                            <select name="blood_type" class="form-select form-select-sm">
                                <option value="">—</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}" {{ old('blood_type') == $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Volume (mL)</label>
                            <input type="number" name="volume_ml" class="form-control form-control-sm" value="{{ old('volume_ml', 450) }}" min="0" step="0.5">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="completed">Completed</option>
                            <option value="deferred">Deferred</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-danger btn-sm w-100"><i class="bi bi-plus me-1"></i>Add Record</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Records Table --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-1"></i>All Donation Records</h6>
                    <a href="{{ route('admin.blood-donations.medical-records') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-medical me-1"></i>Medical Records
                    </a>
                </div>
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>Member</th><th>Date</th><th>Venue</th><th>Blood Type</th><th>Volume</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $d)
                        <tr>
                            <td>{{ $d->user->name }}</td>
                            <td>{{ $d->donated_at->format('M d, Y') }}</td>
                            <td>{{ $d->venue ?? '—' }}</td>
                            <td>{{ $d->blood_type ?? '—' }}</td>
                            <td>{{ $d->volume_ml ? $d->volume_ml . ' mL' : '—' }}</td>
                            <td>
                                @if($d->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-danger">Deferred</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.blood-donations.destroy', $d) }}" class="d-inline swal-delete-form" data-name="this record">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" style="padding:1px 6px;"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $donations->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
