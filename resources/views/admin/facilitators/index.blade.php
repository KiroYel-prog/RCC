@extends('layouts.app')
@section('title', 'Facilitators')
@section('page-title', 'Facilitators')

@section('content')
<div class="row g-4">

    {{-- Add Facilitator Form --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-plus me-1"></i>Add Facilitator</h6>
                <form method="POST" action="{{ route('admin.facilitators.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g. Juan Dela Cruz" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title / Position</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title') }}" placeholder="e.g. Event Director">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            E-Signature
                            <span class="text-muted fw-normal small">(PNG/JPG, max 2MB)</span>
                        </label>
                        <input type="file" name="esign" id="addEsignInput"
                               class="form-control @error('esign') is-invalid @enderror"
                               accept="image/png,image/jpeg,image/jpg">
                        <input type="hidden" name="esign_base64" id="addEsignBase64">
                        @error('esign')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div id="addEsignPreview" class="mt-2 d-none text-center">
                            <div class="border rounded p-2 bg-light d-inline-block">
                                <img id="addEsignImg" src="" style="max-height:70px;" alt="Preview">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-plus me-1"></i>Add Facilitator
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Facilitators List --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Facilitators List</h6>

                @if($facilitators->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-person-x fs-1"></i>
                        <p class="mt-2">No facilitators yet. Add one!</p>
                    </div>
                @else
                <div class="row g-3">
                    @foreach($facilitators as $f)
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <div class="d-flex align-items-start gap-3">
                                {{-- E-Sign Preview --}}
                                <div class="border rounded bg-light d-flex align-items-center justify-content-center"
                                     style="width:80px;height:60px;flex-shrink:0;">
                                    @if($f->esign_data)
                                        <img src="{{ $f->esign_data }}"
                                             style="max-width:76px;max-height:56px;object-fit:contain;" alt="E-Sign">
                                    @elseif($f->esign)
                                        <img src="{{ route('storage.file', $f->esign) }}"
                                             style="max-width:76px;max-height:56px;object-fit:contain;" alt="E-Sign">
                                    @else
                                        <i class="bi bi-pen text-muted fs-4"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $f->name }}</div>
                                    <div class="text-muted small">{{ $f->title ?? '—' }}</div>
                                    <div class="mt-2 d-flex gap-1">
                                        <button class="btn btn-xs btn-sm btn-outline-secondary"
                                                onclick="openEdit({{ $f->id }}, '{{ addslashes($f->name) }}', '{{ addslashes($f->title ?? '') }}')">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.facilitators.destroy', $f) }}"
                                              class="swal-delete-form" data-name="{{ $f->name }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Facilitator</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title / Position</label>
                        <input type="text" name="title" id="editTitle" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Replace E-Signature
                            <span class="text-muted fw-normal small">(optional)</span>
                        </label>
                        <input type="file" name="esign" id="editEsignInput"
                               class="form-control" accept="image/png,image/jpeg,image/jpg">
                        <div id="editEsignPreview" class="mt-2 d-none text-center">
                            <div class="border rounded p-2 bg-light d-inline-block">
                                <img id="editEsignImg" src="" style="max-height:70px;" alt="Preview">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Add esign preview + PNG to JPEG conversion
document.getElementById('addEsignInput').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    
    var reader = new FileReader();
    reader.onload = function(ev) {
        var img = new Image();
        img.onload = function() {
            // Convert to JPEG using canvas (works for PNG too)
            var canvas = document.createElement('canvas');
            canvas.width = img.width;
            canvas.height = img.height;
            var ctx = canvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0);
            
            var jpegData = canvas.toDataURL('image/jpeg', 0.92);
            
            // Show preview
            document.getElementById('addEsignImg').src = jpegData;
            document.getElementById('addEsignPreview').classList.remove('d-none');
            
            // Save JPEG base64 to hidden input
            document.getElementById('addEsignBase64').value = jpegData;
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
});

// Edit modal
function openEdit(id, name, title) {
    document.getElementById('editName').value  = name;
    document.getElementById('editTitle').value = title;
    document.getElementById('editForm').action = '/admin/facilitators/' + id;
    document.getElementById('editEsignPreview').classList.add('d-none');
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

document.getElementById('editEsignInput').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(ev) {
        document.getElementById('editEsignImg').src = ev.target.result;
        document.getElementById('editEsignPreview').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
