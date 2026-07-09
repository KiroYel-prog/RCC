@extends('layouts.app')
@section('title', 'Certificate Layout Editor')
@section('page-title', 'Certificate Layout Editor')

@section('content')
@php
    $previewUrl = route('admin.certificate-layout.preview', $event);
    $saveUrl    = route('admin.certificate-layout.save', $event);
    $backUrl    = route('admin.events.edit', $event);
    $imgUrl = $event->certificate_template_data
        ?? ($event->certificate_template ? route('storage.file', $event->certificate_template) : '');

    // Build available fields list for the dropdown
    $availableFields = [
        ['group' => 'Member',    'key' => 'member_name',       'label' => 'Member Name',              'value' => '{{member_name}}',       'fontSize' => 28, 'fontWeight' => 'bold',   'color' => '#c0392b', 'isImage' => false],
        ['group' => 'Event',     'key' => 'event_title',       'label' => 'Event Title',              'value' => '{{event_title}}',       'fontSize' => 20, 'fontWeight' => 'bold',   'color' => '#1a1a2e', 'isImage' => false],
        ['group' => 'Event',     'key' => 'event_date',        'label' => 'Event Date',               'value' => '{{event_date}}',        'fontSize' => 13, 'fontWeight' => 'normal', 'color' => '#555555', 'isImage' => false],
        ['group' => 'Event',     'key' => 'event_location',    'label' => 'Event Location',           'value' => '{{event_location}}',    'fontSize' => 13, 'fontWeight' => 'normal', 'color' => '#555555', 'isImage' => false],
        ['group' => 'Event',     'key' => 'event_description', 'label' => 'Event Description',        'value' => '{{event_description}}', 'fontSize' => 11, 'fontWeight' => 'normal', 'color' => '#777777', 'isImage' => false],
        ['group' => 'Cert',      'key' => 'cert_label',        'label' => 'Certificate Label',        'value' => 'Certificate of Attendance', 'fontSize' => 14, 'fontWeight' => 'normal', 'color' => '#888888', 'isImage' => false],
        ['group' => 'Cert',      'key' => 'cert_title',        'label' => 'Certificate Title',        'value' => 'Certificate',           'fontSize' => 40, 'fontWeight' => 'bold',   'color' => '#1a1a2e', 'isImage' => false],
        ['group' => 'Cert',      'key' => 'presented_to',      'label' => 'Presented To Text',        'value' => 'This is to certify that', 'fontSize' => 13, 'fontWeight' => 'normal', 'color' => '#666666', 'isImage' => false],
        ['group' => 'Cert',      'key' => 'attended_text',     'label' => 'Attended Text',            'value' => 'has successfully attended', 'fontSize' => 13, 'fontWeight' => 'normal', 'color' => '#666666', 'isImage' => false],
        ['group' => 'Cert',      'key' => 'cert_description',  'label' => 'Certificate Description',  'value' => '{{cert_description}}',  'fontSize' => 11, 'fontWeight' => 'normal', 'color' => '#555555', 'isImage' => false, 'textWidth' => 70],
        ['group' => 'Cert',      'key' => 'generated_date',    'label' => 'Generated Date',           'value' => '{{generated_date}}',    'fontSize' => 10, 'fontWeight' => 'normal', 'color' => '#aaaaaa', 'isImage' => false],
        ['group' => 'Custom',    'key' => 'custom_text',       'label' => 'Custom Text',              'value' => 'Custom Text',           'fontSize' => 12, 'fontWeight' => 'normal', 'color' => '#333333', 'isImage' => false],
    ];

    // Add per-facilitator fields
    foreach ($event->facilitators as $index => $fac) {
        $n = $index + 1;
        $availableFields[] = ['group' => 'Facilitator ' . $n, 'key' => 'fac_name_'  . $fac->id, 'label' => 'Facilitator ' . $n . ' Name',    'value' => '{{fac_name_'  . $n . '}}', 'fontSize' => 13, 'fontWeight' => 'bold',   'color' => '#1a1a2e', 'isImage' => false, 'facId' => $fac->id];
        $availableFields[] = ['group' => 'Facilitator ' . $n, 'key' => 'fac_title_' . $fac->id, 'label' => 'Facilitator ' . $n . ' Title',   'value' => '{{fac_title_' . $n . '}}', 'fontSize' => 11, 'fontWeight' => 'normal', 'color' => '#888888', 'isImage' => false, 'facId' => $fac->id];
        $availableFields[] = ['group' => 'Facilitator ' . $n, 'key' => 'fac_esign_' . $fac->id, 'label' => 'Facilitator ' . $n . ' E-Sign',  'value' => '{{fac_esign_' . $fac->id . '}}', 'fontSize' => 0, 'fontWeight' => 'normal', 'color' => '#000000', 'isImage' => true, 'imgWidth' => 120, 'imgHeight' => 50, 'facId' => $fac->id];
    }

    // Keys already in layout
    $existingKeys = collect($layout->fields)->pluck('key')->toArray();
@endphp

<form method="POST" action="{{ $saveUrl }}" id="layoutForm">
    @csrf
    <input type="hidden" name="fields" id="fieldsInput">

    <div class="row g-3">
        {{-- LEFT: Canvas --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnBack">
                                <i class="bi bi-arrow-left me-1"></i>Back
                            </button>
                            <span class="small text-muted"><i class="bi bi-arrows-move me-1"></i>Drag to reposition. Click to edit style.</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnPreview">
                                <i class="bi bi-eye me-1"></i>Preview
                            </button>
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-save me-1"></i>Save Layout
                            </button>
                        </div>
                    </div>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible py-2 mb-2">
                        {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <div id="canvas-wrapper" style="position:relative;width:100%;padding-top:70.7%;background:#ccc;border-radius:8px;overflow:hidden;border:2px solid #dee2e6;">
                        <img src="{{ $imgUrl }}" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:fill;" draggable="false">

                        {{-- Guide lines (hidden by default, shown during drag) --}}
                        <div id="guide-h-center" style="display:none;position:absolute;left:0;right:0;top:50%;height:1px;background:#e74c3c;z-index:10;pointer-events:none;">
                            <span style="position:absolute;right:4px;top:-10px;font-size:9px;color:#e74c3c;background:rgba(255,255,255,0.8);padding:0 3px;border-radius:2px;">center</span>
                        </div>
                        <div id="guide-v-center" style="display:none;position:absolute;top:0;bottom:0;left:50%;width:1px;background:#e74c3c;z-index:10;pointer-events:none;">
                            <span style="position:absolute;bottom:4px;left:4px;font-size:9px;color:#e74c3c;background:rgba(255,255,255,0.8);padding:0 3px;border-radius:2px;">center</span>
                        </div>
                        <div id="guide-h-top" style="display:none;position:absolute;left:0;right:0;top:0;height:1px;background:#3498db;z-index:10;pointer-events:none;"></div>
                        <div id="guide-h-bottom" style="display:none;position:absolute;left:0;right:0;bottom:0;height:1px;background:#3498db;z-index:10;pointer-events:none;"></div>
                        <div id="guide-v-left" style="display:none;position:absolute;top:0;bottom:0;left:0;width:1px;background:#3498db;z-index:10;pointer-events:none;"></div>
                        <div id="guide-v-right" style="display:none;position:absolute;top:0;bottom:0;right:0;width:1px;background:#3498db;z-index:10;pointer-events:none;"></div>
                        {{-- Dynamic snap guides for other elements --}}
                        <div id="guide-snap-h" style="display:none;position:absolute;left:0;right:0;height:1px;background:#2ecc71;z-index:10;pointer-events:none;"></div>
                        <div id="guide-snap-v" style="display:none;position:absolute;top:0;bottom:0;width:1px;background:#2ecc71;z-index:10;pointer-events:none;"></div>

                        {{-- Ruler: Top --}}
                        <canvas id="ruler-top" style="position:absolute;top:0;left:0;width:100%;height:18px;z-index:9;pointer-events:none;opacity:0.7;"></canvas>
                        {{-- Ruler: Left --}}
                        <canvas id="ruler-left" style="position:absolute;top:0;left:0;width:18px;height:100%;z-index:9;pointer-events:none;opacity:0.7;"></canvas>

                        {{-- Existing fields rendered on canvas --}}
                        @foreach($layout->fields as $field)
                        @if(!empty($field['isImage']))
                        <div class="cert-field" data-key="{{ $field['key'] }}"
                             style="position:absolute;left:{{ $field['x'] }}%;top:{{ $field['y'] }}%;transform:translate(-50%,-50%);cursor:move;display:{{ $field['visible'] ? 'block' : 'none' }};padding:2px 4px;border:1px dashed rgba(0,100,255,0.5);border-radius:3px;background:rgba(0,100,255,0.08);">
                            <i class="bi bi-pen" style="font-size:20px;color:#0d6efd;"></i>
                            <div style="font-size:9px;color:#0d6efd;text-align:center;">E-Sign</div>
                        </div>
                        @else
                        <div class="cert-field" data-key="{{ $field['key'] }}"
                             style="position:absolute;left:{{ $field['x'] }}%;top:{{ $field['y'] }}%;transform:translate(-50%,-50%);cursor:move;user-select:none;white-space:nowrap;font-size:{{ $field['fontSize'] }}px;font-weight:{{ $field['fontWeight'] }};color:{{ $field['color'] }};text-align:{{ $field['align'] }};display:{{ $field['visible'] ? 'block' : 'none' }};padding:2px 6px;border:1px dashed transparent;border-radius:3px;">
                            {{ $field['value'] }}
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Add Field + Fields Panel --}}
        <div class="col-lg-4">
            <div class="card" style="max-height:85vh;overflow-y:auto;">
                <div class="card-body p-3">

                    {{-- ADD FIELD SECTION --}}
                    <h6 class="fw-bold mb-2"><i class="bi bi-plus-circle me-1"></i>Add Field</h6>
                    <div class="mb-3">
                        <select id="addFieldSelect" class="form-select form-select-sm mb-2">
                            <option value="">— Select a field —</option>
                            @php $lastGroup = ''; @endphp
                            @foreach($availableFields as $af)
                            @if($af['group'] !== $lastGroup)
                                @if($lastGroup !== '') </optgroup> @endif
                                <optgroup label="{{ $af['group'] }}">
                                @php $lastGroup = $af['group']; @endphp
                            @endif
                            <option value="{{ $af['key'] }}"
                                    {{ in_array($af['key'], $existingKeys) ? 'disabled' : '' }}
                                    data-label="{{ $af['label'] }}"
                                    data-value="{{ $af['value'] }}"
                                    data-fontsize="{{ $af['fontSize'] }}"
                                    data-fontweight="{{ $af['fontWeight'] }}"
                                    data-color="{{ $af['color'] }}"
                                    data-isimage="{{ !empty($af['isImage']) ? '1' : '0' }}"
                                    data-imgwidth="{{ $af['imgWidth'] ?? 120 }}"
                                    data-imgheight="{{ $af['imgHeight'] ?? 50 }}"
                                    data-facid="{{ $af['facId'] ?? '' }}"
                                    data-textwidth="{{ $af['textWidth'] ?? 70 }}">
                                {{ $af['label'] }}{{ in_array($af['key'], $existingKeys) ? ' ✓' : '' }}
                            </option>
                            @endforeach
                            </optgroup>
                        </select>
                        <button type="button" class="btn btn-dark btn-sm w-100" id="btnAddField">
                            <i class="bi bi-plus me-1"></i>Add Field
                        </button>
                    </div>

                    <hr class="my-2">

                    {{-- LOGOS SECTION --}}
                    <h6 class="fw-bold mb-2"><i class="bi bi-image me-1"></i>Logos</h6>
                    <div class="mb-3">
                        <input type="file" id="logoFileInput" accept="image/jpeg,image/png,image/jpg" class="d-none">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100" id="btnUploadLogo">
                            <i class="bi bi-upload me-1"></i>Upload Logo
                        </button>
                        <div id="logosList" class="mt-2">
                            @foreach($layout->logos ?? [] as $logo)
                            <div class="border rounded p-2 mb-2 logo-panel" data-id="{{ $logo['id'] }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-semibold text-truncate" style="max-width:120px;">{{ $logo['name'] }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-logo" data-id="{{ $logo['id'] }}" style="padding:1px 6px;font-size:11px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <img src="{{ $logo['data'] }}" style="max-width:100%;max-height:50px;object-fit:contain;display:block;margin-bottom:6px;">
                                <div class="row g-1">
                                    <div class="col-6"><label class="form-label small mb-1">X (%)</label>
                                        <input type="number" class="form-control form-control-sm logo-x" data-id="{{ $logo['id'] }}" value="{{ $logo['x'] }}" min="0" max="100" step="any">
                                    </div>
                                    <div class="col-6"><label class="form-label small mb-1">Y (%)</label>
                                        <input type="number" class="form-control form-control-sm logo-y" data-id="{{ $logo['id'] }}" value="{{ $logo['y'] }}" min="0" max="100" step="any">
                                    </div>
                                    <div class="col-6"><label class="form-label small mb-1">W (%)</label>
                                        <input type="number" class="form-control form-control-sm logo-w" data-id="{{ $logo['id'] }}" value="{{ $logo['width'] }}" min="1" max="100" step="0.5">
                                    </div>
                                    <div class="col-6"><label class="form-label small mb-1">H (%)</label>
                                        <input type="number" class="form-control form-control-sm logo-h" data-id="{{ $logo['id'] }}" value="{{ $logo['height'] }}" min="1" max="100" step="0.5">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <hr class="my-2">

                    {{-- FIELDS LIST --}}
                    <h6 class="fw-bold mb-2"><i class="bi bi-sliders me-1"></i>Added Fields</h6>
                    <div id="fieldsList">
                        @if(empty($layout->fields))
                        <div id="emptyMsg" class="text-center text-muted py-3 small">
                            <i class="bi bi-layout-text-window fs-3"></i><br>
                            No fields yet. Add one from the dropdown above.
                        </div>
                        @endif
                        @foreach($layout->fields as $field)
                        <div class="field-panel border rounded p-2 mb-2" data-key="{{ $field['key'] }}" id="panel-{{ $field['key'] }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold">{{ $field['label'] }}</span>
                                <div class="d-flex align-items-center gap-1">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input field-visible" type="checkbox" data-key="{{ $field['key'] }}" {{ $field['visible'] ? 'checked' : '' }}>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-field" data-key="{{ $field['key'] }}" style="padding:1px 6px;font-size:11px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            @if(!empty($field['isImage']))
                            <div class="alert alert-info py-1 px-2 small mb-2">
                                <i class="bi bi-image me-1"></i>E-Signature image
                            </div>
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <label class="form-label small mb-1">Width (px)</label>
                                    <input type="number" class="form-control form-control-sm field-imgwidth" data-key="{{ $field['key'] }}" value="{{ $field['imgWidth'] ?? 120 }}" min="20" max="400">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small mb-1">Height (px)</label>
                                    <input type="number" class="form-control form-control-sm field-imgheight" data-key="{{ $field['key'] }}" value="{{ $field['imgHeight'] ?? 50 }}" min="10" max="200">
                                </div>
                            </div>
                            @else
                            <div class="mb-2">
                                <label class="form-label small mb-1">Text</label>
                                <textarea class="form-control form-control-sm field-value" data-key="{{ $field['key'] }}" rows="2" style="resize:vertical;min-height:38px;">{{ $field['value'] }}</textarea>
                            </div>
                            {{-- Font Family --}}
                            <div class="mb-2">
                                <label class="form-label small mb-1">Font Family</label>
                                <select class="form-select form-select-sm field-fontfamily" data-key="{{ $field['key'] }}">
                                    <option value="DejaVu Serif"  {{ ($field['fontFamily'] ?? 'DejaVu Serif')==='DejaVu Serif'?'selected':'' }}>Serif (Default)</option>
                                    <option value="DejaVu Sans"   {{ ($field['fontFamily'] ?? '')==='DejaVu Sans'?'selected':'' }}>Sans-Serif</option>
                                    <option value="DejaVu Sans Mono" {{ ($field['fontFamily'] ?? '')==='DejaVu Sans Mono'?'selected':'' }}>Monospace</option>
                                    <option value="Times New Roman" {{ ($field['fontFamily'] ?? '')==='Times New Roman'?'selected':'' }}>Times New Roman</option>
                                    <option value="Arial"          {{ ($field['fontFamily'] ?? '')==='Arial'?'selected':'' }}>Arial</option>
                                    <option value="Georgia"        {{ ($field['fontFamily'] ?? '')==='Georgia'?'selected':'' }}>Georgia</option>
                                    <option value="Courier New"    {{ ($field['fontFamily'] ?? '')==='Courier New'?'selected':'' }}>Courier New</option>
                                </select>
                            </div>
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <label class="form-label small mb-1">Font Size</label>
                                    <input type="number" class="form-control form-control-sm field-fontsize" data-key="{{ $field['key'] }}" value="{{ $field['fontSize'] }}" min="6" max="120">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small mb-1">Color</label>
                                    <input type="color" class="form-control form-control-sm form-control-color field-color" data-key="{{ $field['key'] }}" value="{{ $field['color'] }}">
                                </div>
                            </div>
                            <div class="row g-1 mb-2">
                                <div class="col-4">
                                    <label class="form-label small mb-1">Weight</label>
                                    <select class="form-select form-select-sm field-weight" data-key="{{ $field['key'] }}">
                                        <option value="normal" {{ ($field['fontWeight']==='normal')?'selected':'' }}>Normal</option>
                                        <option value="bold"   {{ ($field['fontWeight']==='bold')?'selected':'' }}>Bold</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small mb-1">Style</label>
                                    <select class="form-select form-select-sm field-fontstyle" data-key="{{ $field['key'] }}">
                                        <option value="normal" {{ ($field['fontStyle'] ?? 'normal')==='normal'?'selected':'' }}>Normal</option>
                                        <option value="italic" {{ ($field['fontStyle'] ?? '')==='italic'?'selected':'' }}>Italic</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small mb-1">Align</label>
                                    <select class="form-select form-select-sm field-align" data-key="{{ $field['key'] }}">
                                        <option value="left"   {{ ($field['align']==='left')?'selected':'' }}>Left</option>
                                        <option value="center" {{ ($field['align']==='center')?'selected':'' }}>Center</option>
                                        <option value="right"  {{ ($field['align']==='right')?'selected':'' }}>Right</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <label class="form-label small mb-1">Letter Spacing (px)</label>
                                    <input type="number" class="form-control form-control-sm field-letterspacing" data-key="{{ $field['key'] }}" value="{{ $field['letterSpacing'] ?? 0 }}" min="-5" max="20" step="0.5">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small mb-1">Decoration</label>
                                    <select class="form-select form-select-sm field-textdecoration" data-key="{{ $field['key'] }}">
                                        <option value="none"      {{ ($field['textDecoration'] ?? 'none')==='none'?'selected':'' }}>None</option>
                                        <option value="underline" {{ ($field['textDecoration'] ?? '')==='underline'?'selected':'' }}>Underline</option>
                                        <option value="overline"  {{ ($field['textDecoration'] ?? '')==='overline'?'selected':'' }}>Overline</option>
                                        <option value="line-through" {{ ($field['textDecoration'] ?? '')==='line-through'?'selected':'' }}>Strikethrough</option>
                                    </select>
                                </div>
                            </div>
                            @if(($field['key'] ?? '') === 'cert_description')
                            <div class="mb-2">
                                <label class="form-label small mb-1">Text Width (%)</label>
                                <input type="number" class="form-control form-control-sm field-textwidth" data-key="{{ $field['key'] }}" value="{{ $field['textWidth'] ?? 70 }}" min="20" max="100">
                            </div>
                            @endif
                            @endif
                            <div class="row g-1">
                                <div class="col-6">
                                    <label class="form-label small mb-1">X (%)</label>
                                    <input type="number" class="form-control form-control-sm field-x" data-key="{{ $field['key'] }}" value="{{ $field['x'] }}" min="0" max="100" step="any">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small mb-1">Y (%)</label>
                                    <input type="number" class="form-control form-control-sm field-y" data-key="{{ $field['key'] }}" value="{{ $field['y'] }}" min="0" max="100" step="any">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</form>

{{-- Floating Edit Popup --}}
<div id="fieldEditPopup" style="display:none;position:fixed;z-index:9999;background:#fff;border:1px solid #dee2e6;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,0.18);padding:16px;min-width:280px;max-width:340px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-semibold small" id="popupLabel">Edit Field</span>
        <button type="button" class="btn-close btn-sm" id="popupClose"></button>
    </div>
    <div id="popupBody"></div>
    <div class="d-flex gap-2 mt-2">
        <button type="button" class="btn btn-sm btn-success w-100" id="popupApply">Apply</button>
        <button type="button" class="btn btn-sm btn-outline-danger" id="popupDelete" title="Delete field"><i class="bi bi-trash"></i></button>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-2 mb-2 d-block"></i>
                <p class="fw-semibold mb-1">Delete this field?</p>
                <p class="text-muted small mb-3" id="deleteFieldName"></p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:11000;">
    <div id="actionToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMsg">Done!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<style>
.cert-field:hover  { border-color: rgba(255,255,255,0.8) !important; background: rgba(0,0,0,0.1) !important; }
.cert-field.active { border-color: #0d6efd !important; background: rgba(13,110,253,0.15) !important; }
.field-panel { cursor:pointer; transition:background .15s; }
.field-panel:hover  { background:#f8f9fa; }
.field-panel.active { border-color:#0d6efd !important; background:#e8f0fe; }
/* Ruler corner */
#ruler-corner { position:absolute;top:0;left:0;width:18px;height:18px;background:#444;z-index:11; }
/* Position tooltip */
#pos-tooltip {
    display:none;
    position:absolute;
    background:rgba(0,0,0,0.75);
    color:#fff;
    font-size:10px;
    padding:2px 6px;
    border-radius:3px;
    pointer-events:none;
    z-index:20;
    white-space:nowrap;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

const PREVIEW_URL = "{{ $previewUrl }}";
const BACK_URL    = "{{ $backUrl }}";
const fields      = @json($layout->fields);
const fieldMap    = {};
fields.forEach(function(f) { fieldMap[f.key] = f; });

// Track unsaved changes
var savedSnapshot = JSON.stringify(fields);
var hasUnsavedChanges = false;

function markDirty() {
    hasUnsavedChanges = (JSON.stringify(fields) !== savedSnapshot);
}

// Available fields from PHP
const availableFields = @json($availableFields);
const availableMap    = {};
availableFields.forEach(function(f) { availableMap[f.key] = f; });

const wrapper     = document.getElementById('canvas-wrapper');
const fieldsList  = document.getElementById('fieldsList');
var   fieldCounter = 0;

// ── Rulers ────────────────────────────────────────────
function drawRulers() {
    var rect   = wrapper.getBoundingClientRect();
    var W      = rect.width;
    var H      = rect.height;

    // Top ruler
    var rTop = document.getElementById('ruler-top');
    rTop.width  = W;
    rTop.height = 18;
    var ctx = rTop.getContext('2d');
    ctx.fillStyle = '#444';
    ctx.fillRect(0, 0, W, 18);
    ctx.fillStyle = '#fff';
    ctx.font = '8px sans-serif';
    ctx.textAlign = 'center';
    for (var i = 0; i <= 100; i += 5) {
        var x = (i / 100) * W;
        var tickH = (i % 25 === 0) ? 10 : (i % 10 === 0 ? 7 : 4);
        ctx.fillRect(x, 18 - tickH, 1, tickH);
        if (i % 25 === 0 && i > 0 && i < 100) {
            ctx.fillText(i + '%', x, 8);
        }
    }

    // Left ruler
    var rLeft = document.getElementById('ruler-left');
    rLeft.width  = 18;
    rLeft.height = H;
    var ctx2 = rLeft.getContext('2d');
    ctx2.fillStyle = '#444';
    ctx2.fillRect(0, 0, 18, H);
    ctx2.fillStyle = '#fff';
    ctx2.font = '8px sans-serif';
    ctx2.textAlign = 'right';
    for (var j = 0; j <= 100; j += 5) {
        var y = (j / 100) * H;
        var tickW = (j % 25 === 0) ? 10 : (j % 10 === 0 ? 7 : 4);
        ctx2.fillRect(18 - tickW, y, tickW, 1);
        if (j % 25 === 0 && j > 0 && j < 100) {
            ctx2.save();
            ctx2.translate(8, y);
            ctx2.rotate(-Math.PI / 2);
            ctx2.fillText(j + '%', 0, 0);
            ctx2.restore();
        }
    }

    // Corner
    var corner = document.getElementById('ruler-corner');
    if (!corner) {
        corner = document.createElement('div');
        corner.id = 'ruler-corner';
        wrapper.appendChild(corner);
    }
}

// Draw rulers on load and resize
window.addEventListener('load', drawRulers);
window.addEventListener('resize', function() { drawRulers(); renderLogosOnCanvas(); });
setTimeout(drawRulers, 200);

// ── Position tooltip ──────────────────────────────────
var tooltip = document.createElement('div');
tooltip.id = 'pos-tooltip';
wrapper.appendChild(tooltip);

// ── Snap guides ───────────────────────────────────────
var SNAP_THRESHOLD = 2; // % distance to snap

var guideHCenter = document.getElementById('guide-h-center');
var guideVCenter = document.getElementById('guide-v-center');
var guideSnapH   = document.getElementById('guide-snap-h');
var guideSnapV   = document.getElementById('guide-snap-v');

function hideAllGuides() {
    guideHCenter.style.display = 'none';
    guideVCenter.style.display = 'none';
    guideSnapH.style.display   = 'none';
    guideSnapV.style.display   = 'none';
    tooltip.style.display      = 'none';
}

function checkSnap(key, nx, ny) {
    var snappedX = nx;
    var snappedY = ny;
    var showHCenter = false;
    var showVCenter = false;
    var snapHY = null;
    var snapVX = null;

    // Snap to center
    if (Math.abs(nx - 50) < SNAP_THRESHOLD) { snappedX = 50; showVCenter = true; }
    if (Math.abs(ny - 50) < SNAP_THRESHOLD) { snappedY = 50; showHCenter = true; }

    // Snap to other elements
    fields.forEach(function(f) {
        if (f.key === key || !f.visible) return;
        if (Math.abs(nx - f.x) < SNAP_THRESHOLD) { snappedX = f.x; snapVX = f.x; }
        if (Math.abs(ny - f.y) < SNAP_THRESHOLD) { snappedY = f.y; snapHY = f.y; }
    });

    // Show guides
    guideHCenter.style.display = showHCenter ? 'block' : 'none';
    guideVCenter.style.display = showVCenter ? 'block' : 'none';

    if (snapHY !== null) {
        guideSnapH.style.display = 'block';
        guideSnapH.style.top = snapHY + '%';
    } else {
        guideSnapH.style.display = 'none';
    }
    if (snapVX !== null) {
        guideSnapV.style.display = 'block';
        guideSnapV.style.left = snapVX + '%';
    } else {
        guideSnapV.style.display = 'none';
    }

    return { x: snappedX, y: snappedY };
}

// ── Drag ──────────────────────────────────────────────
function attachDrag(el) {
    var dragging = false, startX, startY, startLeft, startTop;
    el.addEventListener('mousedown', function(e) {
        e.preventDefault();
        dragging = true;
        startX = e.clientX; startY = e.clientY;
        startLeft = parseFloat(el.style.left);
        startTop  = parseFloat(el.style.top);
        selectField(el.dataset.key);
        var rect = wrapper.getBoundingClientRect();

        function onMove(e) {
            if (!dragging) return;
            var dx = ((e.clientX - startX) / rect.width)  * 100;
            var dy = ((e.clientY - startY) / rect.height) * 100;
            var rawX = Math.min(100, Math.max(0, startLeft + dx));
            var rawY = Math.min(100, Math.max(0, startTop  + dy));

            // Check snap
            var snapped = checkSnap(el.dataset.key, rawX, rawY);
            var nx = snapped.x;
            var ny = snapped.y;

            el.style.left = nx + '%';
            el.style.top  = ny + '%';
            fieldMap[el.dataset.key].x = parseFloat(nx.toFixed(4));
            fieldMap[el.dataset.key].y = parseFloat(ny.toFixed(4));

            // Update inputs
            var xi = document.querySelector('.field-x[data-key="' + el.dataset.key + '"]');
            var yi = document.querySelector('.field-y[data-key="' + el.dataset.key + '"]');
            if (xi) xi.value = nx.toFixed(2);
            if (yi) yi.value = ny.toFixed(2);

            // Show position tooltip
            tooltip.style.display = 'block';
            tooltip.style.left    = (nx + 1) + '%';
            tooltip.style.top     = (ny - 5) + '%';
            tooltip.textContent   = 'X: ' + nx.toFixed(1) + '% Y: ' + ny.toFixed(1) + '%';
        }

        function onUp() {
            dragging = false;
            hideAllGuides();
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }

        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    });
}

// ── Select ────────────────────────────────────────────
function selectField(key) {
    document.querySelectorAll('.cert-field').forEach(function(e) { e.classList.remove('active'); });
    document.querySelectorAll('.field-panel').forEach(function(e) { e.classList.remove('active'); });
    var el = document.querySelector('.cert-field[data-key="' + key + '"]');
    var panel = document.getElementById('panel-' + key);
    if (el) el.classList.add('active');
    if (panel) { panel.classList.add('active'); panel.scrollIntoView({ behavior:'smooth', block:'nearest' }); }
}

// ── Apply Style ───────────────────────────────────────
function applyStyle(key) {
    var f  = fieldMap[key];
    var el = document.querySelector('.cert-field[data-key="' + key + '"]');
    if (!el || f.isImage) return;
    el.style.fontSize      = f.fontSize + 'px';
    el.style.fontWeight    = f.fontWeight;
    el.style.fontStyle     = f.fontStyle     || 'normal';
    el.style.fontFamily    = f.fontFamily    || 'DejaVu Serif';
    el.style.textDecoration= f.textDecoration|| 'none';
    el.style.letterSpacing = (f.letterSpacing || 0) + 'px';
    el.style.color         = f.color;
    el.style.textAlign     = f.align;
    el.style.left          = f.x + '%';
    el.style.top           = f.y + '%';
    el.style.display       = f.visible ? 'block' : 'none';
    el.textContent         = f.value;
    var panel = document.getElementById('panel-' + key);
    if (panel) panel.style.opacity = f.visible ? '1' : '0.5';
}

// ── Attach existing field controls ────────────────────
document.querySelectorAll('.cert-field').forEach(attachDrag);

document.querySelectorAll('.field-panel').forEach(function(panel) {
    panel.addEventListener('click', function(e) {
        if (['INPUT','SELECT','TEXTAREA','BUTTON','I'].includes(e.target.tagName)) return;
        selectField(panel.dataset.key);
    });
});

function attachControls(key) {
    var q = function(cls) { return document.querySelector('.' + cls + '[data-key="' + key + '"]'); };
    var vis = q('field-visible');
    if (vis) vis.addEventListener('change', function(e) { fieldMap[key].visible = e.target.checked; applyStyle(key); });
    var val = q('field-value');
    if (val) val.addEventListener('input', function(e) { fieldMap[key].value = e.target.value.replace(/\n/g,' ').trim(); applyStyle(key); });
    var fs = q('field-fontsize');
    if (fs) fs.addEventListener('input', function(e) { fieldMap[key].fontSize = parseInt(e.target.value)||12; applyStyle(key); });
    var fc = q('field-color');
    if (fc) fc.addEventListener('input', function(e) { fieldMap[key].color = e.target.value; applyStyle(key); });
    var fw = q('field-weight');
    if (fw) fw.addEventListener('change', function(e) { fieldMap[key].fontWeight = e.target.value; applyStyle(key); });
    var fa = q('field-align');
    if (fa) fa.addEventListener('change', function(e) { fieldMap[key].align = e.target.value; applyStyle(key); });
    var fx = q('field-x');
    if (fx) fx.addEventListener('input', function(e) { fieldMap[key].x = parseFloat(e.target.value)||0; applyStyle(key); });
    var fy = q('field-y');
    if (fy) fy.addEventListener('input', function(e) { fieldMap[key].y = parseFloat(e.target.value)||0; applyStyle(key); });
    var iw = q('field-imgwidth');
    if (iw) iw.addEventListener('input', function(e) { fieldMap[key].imgWidth = parseInt(e.target.value)||120; });
    var ih = q('field-imgheight');
    if (ih) ih.addEventListener('input', function(e) { fieldMap[key].imgHeight = parseInt(e.target.value)||50; });
    var tw = q('field-textwidth');
    if (tw) tw.addEventListener('input', function(e) { fieldMap[key].textWidth = parseInt(e.target.value)||70; });

    // New font controls
    var ff = q('field-fontfamily');
    if (ff) ff.addEventListener('change', function(e) { fieldMap[key].fontFamily = e.target.value; applyStyle(key); });
    var fst = q('field-fontstyle');
    if (fst) fst.addEventListener('change', function(e) { fieldMap[key].fontStyle = e.target.value; applyStyle(key); });
    var ftd = q('field-textdecoration');
    if (ftd) ftd.addEventListener('change', function(e) { fieldMap[key].textDecoration = e.target.value; applyStyle(key); });
    var fls = q('field-letterspacing');
    if (fls) fls.addEventListener('input', function(e) { fieldMap[key].letterSpacing = parseFloat(e.target.value)||0; applyStyle(key); });

    var delBtn = document.querySelector('.btn-delete-field[data-key="' + key + '"]');
    if (delBtn) {
        delBtn.addEventListener('click', function() {
            showDeleteConfirm(key);
        });
    }
}

// Attach controls to existing fields
fields.forEach(function(f) { attachControls(f.key); });

// ── Add Field ─────────────────────────────────────────
document.getElementById('btnAddField').addEventListener('click', function() {
    var sel = document.getElementById('addFieldSelect');
    var key = sel.value;
    if (!key) { alert('Please select a field first.'); return; }

    var opt = sel.options[sel.selectedIndex];
    var isImage   = opt.dataset.isimage === '1';
    var label     = opt.dataset.label;
    var value     = opt.dataset.value;
    var fontSize  = parseInt(opt.dataset.fontsize) || 14;
    var fontWeight= opt.dataset.fontweight || 'normal';
    var color     = opt.dataset.color || '#333333';
    var imgWidth  = parseInt(opt.dataset.imgwidth)  || 120;
    var imgHeight = parseInt(opt.dataset.imgheight) || 50;
    var facId     = opt.dataset.facid ? parseInt(opt.dataset.facid) : null;
    var textWidth = parseInt(opt.dataset.textwidth) || 70;

    // Handle duplicate custom_text keys
    var finalKey = key;
    if (key === 'custom_text') {
        fieldCounter++;
        finalKey = 'custom_text_' + fieldCounter;
    }

    var newField = {
        key: finalKey, label: label, value: value,
        x: 50, y: 50,
        fontSize: fontSize, fontWeight: fontWeight,
        color: color, align: 'center', visible: true,
        isImage: isImage,
        imgWidth: imgWidth, imgHeight: imgHeight,
        textWidth: textWidth,
    };
    if (facId) newField.facId = facId;

    fields.push(newField);
    fieldMap[finalKey] = newField;

    // Remove empty message
    var em = document.getElementById('emptyMsg');
    if (em) em.remove();

    // Add canvas element
    var el = document.createElement('div');
    el.className = 'cert-field';
    el.dataset.key = finalKey;
    if (isImage) {
        el.style.cssText = 'position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);cursor:move;display:block;padding:4px 8px;border:1px dashed rgba(0,100,255,0.5);border-radius:3px;background:rgba(0,100,255,0.08);text-align:center;';
        el.innerHTML = '<i class="bi bi-pen" style="font-size:20px;color:#0d6efd;"></i><div style="font-size:9px;color:#0d6efd;">E-Sign</div>';
    } else {
        el.style.cssText = 'position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);cursor:move;user-select:none;white-space:nowrap;font-size:' + fontSize + 'px;font-weight:' + fontWeight + ';color:' + color + ';text-align:center;display:block;padding:2px 6px;border:1px dashed transparent;border-radius:3px;';
        el.textContent = value;
    }
    wrapper.appendChild(el);
    attachDrag(el);
    // Attach popup on double-click
    el.addEventListener('dblclick', function(e) {
        e.stopPropagation();
        openPopup(finalKey, e.clientX, e.clientY);
    });

    // Build panel HTML
    var panelHtml = '<div class="field-panel border rounded p-2 mb-2" data-key="' + finalKey + '" id="panel-' + finalKey + '">' +
        '<div class="d-flex justify-content-between align-items-center mb-2">' +
            '<span class="small fw-semibold">' + label + '</span>' +
            '<div class="d-flex align-items-center gap-1">' +
                '<div class="form-check form-switch mb-0"><input class="form-check-input field-visible" type="checkbox" data-key="' + finalKey + '" checked></div>' +
                '<button type="button" class="btn btn-sm btn-outline-danger btn-delete-field" data-key="' + finalKey + '" style="padding:1px 6px;font-size:11px;"><i class="bi bi-trash"></i></button>' +
            '</div>' +
        '</div>';

    if (isImage) {
        panelHtml += '<div class="alert alert-info py-1 px-2 small mb-2"><i class="bi bi-image me-1"></i>E-Signature image</div>' +
            '<div class="row g-1 mb-2">' +
                '<div class="col-6"><label class="form-label small mb-1">Width (px)</label><input type="number" class="form-control form-control-sm field-imgwidth" data-key="' + finalKey + '" value="' + imgWidth + '" min="20" max="400"></div>' +
                '<div class="col-6"><label class="form-label small mb-1">Height (px)</label><input type="number" class="form-control form-control-sm field-imgheight" data-key="' + finalKey + '" value="' + imgHeight + '" min="10" max="200"></div>' +
            '</div>';
    } else {
        panelHtml += '<div class="mb-2"><label class="form-label small mb-1">Text</label><textarea class="form-control form-control-sm field-value" data-key="' + finalKey + '" rows="2" style="resize:vertical;min-height:38px;">' + value + '</textarea></div>' +
            '<div class="mb-2"><label class="form-label small mb-1">Font Family</label><select class="form-select form-select-sm field-fontfamily" data-key="' + finalKey + '"><option value="DejaVu Serif" selected>Serif (Default)</option><option value="DejaVu Sans">Sans-Serif</option><option value="DejaVu Sans Mono">Monospace</option><option value="Times New Roman">Times New Roman</option><option value="Arial">Arial</option><option value="Georgia">Georgia</option><option value="Courier New">Courier New</option></select></div>' +
            '<div class="row g-1 mb-2">' +
                '<div class="col-6"><label class="form-label small mb-1">Font Size</label><input type="number" class="form-control form-control-sm field-fontsize" data-key="' + finalKey + '" value="' + fontSize + '" min="6" max="120"></div>' +
                '<div class="col-6"><label class="form-label small mb-1">Color</label><input type="color" class="form-control form-control-sm form-control-color field-color" data-key="' + finalKey + '" value="' + color + '"></div>' +
            '</div>' +
            '<div class="row g-1 mb-2">' +
                '<div class="col-4"><label class="form-label small mb-1">Weight</label><select class="form-select form-select-sm field-weight" data-key="' + finalKey + '"><option value="normal"' + (fontWeight==='normal'?' selected':'') + '>Normal</option><option value="bold"' + (fontWeight==='bold'?' selected':'') + '>Bold</option></select></div>' +
                '<div class="col-4"><label class="form-label small mb-1">Style</label><select class="form-select form-select-sm field-fontstyle" data-key="' + finalKey + '"><option value="normal" selected>Normal</option><option value="italic">Italic</option></select></div>' +
                '<div class="col-4"><label class="form-label small mb-1">Align</label><select class="form-select form-select-sm field-align" data-key="' + finalKey + '"><option value="left">Left</option><option value="center" selected>Center</option><option value="right">Right</option></select></div>' +
            '</div>' +
            '<div class="row g-1 mb-2">' +
                '<div class="col-6"><label class="form-label small mb-1">Letter Spacing</label><input type="number" class="form-control form-control-sm field-letterspacing" data-key="' + finalKey + '" value="0" min="-5" max="20" step="0.5"></div>' +
                '<div class="col-6"><label class="form-label small mb-1">Decoration</label><select class="form-select form-select-sm field-textdecoration" data-key="' + finalKey + '"><option value="none" selected>None</option><option value="underline">Underline</option><option value="overline">Overline</option><option value="line-through">Strikethrough</option></select></div>' +
            '</div>';
        if (key === 'cert_description') {
            panelHtml += '<div class="mb-2"><label class="form-label small mb-1">Text Width (%)</label><input type="number" class="form-control form-control-sm field-textwidth" data-key="' + finalKey + '" value="' + textWidth + '" min="20" max="100"></div>';
        }
    }

    panelHtml += '<div class="row g-1">' +
        '<div class="col-6"><label class="form-label small mb-1">X (%)</label><input type="number" class="form-control form-control-sm field-x" data-key="' + finalKey + '" value="50" min="0" max="100" step="any"></div>' +
        '<div class="col-6"><label class="form-label small mb-1">Y (%)</label><input type="number" class="form-control form-control-sm field-y" data-key="' + finalKey + '" value="50" min="0" max="100" step="any"></div>' +
    '</div></div>';

    var tmp = document.createElement('div');
    tmp.innerHTML = panelHtml;
    fieldsList.appendChild(tmp.firstChild);
    attachControls(finalKey);
    selectField(finalKey);

    // Disable in dropdown (except custom_text which can be added multiple times)
    if (key !== 'custom_text') {
        opt.disabled = true;
        opt.textContent = label + ' ✓';
    }
    sel.value = '';
});

// ── Delete Confirmation ───────────────────────────────
var pendingDeleteKey = null;

function showToast(msg, type) {
    var iconMap = { success: 'success', danger: 'error', warning: 'warning', info: 'info' };
    var colorMap = { success: '#28a745', danger: '#dc3545', warning: '#ffc107', info: '#17a2b8' };
    Swal.fire({
        toast: true,
        position: 'bottom-end',
        icon: iconMap[type] || 'success',
        title: msg,
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,
        background: '#fff',
        iconColor: colorMap[type] || '#28a745',
    });
}

function showDeleteConfirm(key) {
    var f = fieldMap[key];
    var label = f ? f.label : key;
    Swal.fire({
        title: 'Delete this field?',
        html: '<span class="text-muted">' + label + '</span>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then(function(result) {
        if (result.isConfirmed) {
            doDeleteField(key);
        }
    });
}

function doDeleteField(key) {
    var idx = fields.findIndex(function(f){ return f.key === key; });
    if (idx > -1) fields.splice(idx, 1);
    delete fieldMap[key];
    var panel = document.getElementById('panel-' + key);
    if (panel) panel.remove();
    var canvasEl = document.querySelector('.cert-field[data-key="' + key + '"]');
    if (canvasEl) canvasEl.remove();
    var opt = document.querySelector('#addFieldSelect option[value="' + key + '"]');
    if (opt) { opt.disabled = false; opt.textContent = opt.textContent.replace(' ✓',''); }
    if (fields.length === 0) {
        var em = document.createElement('div');
        em.id = 'emptyMsg';
        em.className = 'text-center text-muted py-3 small';
        em.innerHTML = '<i class="bi bi-layout-text-window fs-3"></i><br>No fields yet.';
        fieldsList.appendChild(em);
    }
    closePopup();
    showToast('Field deleted.', 'danger');
}

// ── Floating Edit Popup ───────────────────────────────
var popup       = document.getElementById('fieldEditPopup');
var popupLabel  = document.getElementById('popupLabel');
var popupBody   = document.getElementById('popupBody');
var activePopupKey = null;

function buildPopupHTML(key) {
    var f = fieldMap[key];
    if (!f) return '';
    if (f.isImage) {
        return '<div class="row g-1">' +
            '<div class="col-6"><label class="form-label small mb-1">Width (px)</label>' +
            '<input type="number" class="form-control form-control-sm popup-imgwidth" value="' + (f.imgWidth||120) + '" min="20" max="400"></div>' +
            '<div class="col-6"><label class="form-label small mb-1">Height (px)</label>' +
            '<input type="number" class="form-control form-control-sm popup-imgheight" value="' + (f.imgHeight||50) + '" min="10" max="200"></div>' +
            '</div>';
    }
    var fonts = ['DejaVu Serif','DejaVu Sans','DejaVu Sans Mono','Times New Roman','Arial','Georgia','Courier New'];
    var fontOpts = fonts.map(function(fn) {
        return '<option value="' + fn + '"' + ((f.fontFamily||'DejaVu Serif')===fn?' selected':'') + '>' + fn + '</option>';
    }).join('');
    return '<div class="mb-2"><label class="form-label small mb-1">Text</label>' +
        '<textarea class="form-control form-control-sm popup-value" rows="2" style="resize:vertical;">' + f.value + '</textarea></div>' +
        '<div class="mb-2"><label class="form-label small mb-1">Font Family</label>' +
        '<select class="form-select form-select-sm popup-fontfamily">' + fontOpts + '</select></div>' +
        '<div class="row g-1 mb-2">' +
            '<div class="col-6"><label class="form-label small mb-1">Size</label>' +
            '<input type="number" class="form-control form-control-sm popup-fontsize" value="' + f.fontSize + '" min="6" max="120"></div>' +
            '<div class="col-6"><label class="form-label small mb-1">Color</label>' +
            '<input type="color" class="form-control form-control-sm form-control-color popup-color" value="' + f.color + '"></div>' +
        '</div>' +
        '<div class="row g-1 mb-2">' +
            '<div class="col-4"><label class="form-label small mb-1">Weight</label>' +
            '<select class="form-select form-select-sm popup-weight">' +
                '<option value="normal"' + (f.fontWeight==='normal'?' selected':'') + '>Normal</option>' +
                '<option value="bold"'   + (f.fontWeight==='bold'?' selected':'') + '>Bold</option>' +
            '</select></div>' +
            '<div class="col-4"><label class="form-label small mb-1">Style</label>' +
            '<select class="form-select form-select-sm popup-fontstyle">' +
                '<option value="normal"' + ((f.fontStyle||'normal')==='normal'?' selected':'') + '>Normal</option>' +
                '<option value="italic"' + ((f.fontStyle||'')==='italic'?' selected':'') + '>Italic</option>' +
            '</select></div>' +
            '<div class="col-4"><label class="form-label small mb-1">Align</label>' +
            '<select class="form-select form-select-sm popup-align">' +
                '<option value="left"'   + (f.align==='left'?' selected':'') + '>Left</option>' +
                '<option value="center"' + (f.align==='center'?' selected':'') + '>Center</option>' +
                '<option value="right"'  + (f.align==='right'?' selected':'') + '>Right</option>' +
            '</select></div>' +
        '</div>' +
        '<div class="row g-1">' +
            '<div class="col-6"><label class="form-label small mb-1">Letter Spacing</label>' +
            '<input type="number" class="form-control form-control-sm popup-letterspacing" value="' + (f.letterSpacing||0) + '" min="-5" max="20" step="0.5"></div>' +
            '<div class="col-6"><label class="form-label small mb-1">Decoration</label>' +
            '<select class="form-select form-select-sm popup-textdecoration">' +
                '<option value="none"'        + ((f.textDecoration||'none')==='none'?' selected':'') + '>None</option>' +
                '<option value="underline"'   + ((f.textDecoration||'')==='underline'?' selected':'') + '>Underline</option>' +
                '<option value="overline"'    + ((f.textDecoration||'')==='overline'?' selected':'') + '>Overline</option>' +
                '<option value="line-through"'+ ((f.textDecoration||'')==='line-through'?' selected':'') + '>Strikethrough</option>' +
            '</select></div>' +
        '</div>';
}

function openPopup(key, x, y) {
    activePopupKey = key;
    var f = fieldMap[key];
    popupLabel.textContent = f ? f.label : key;
    popupBody.innerHTML = buildPopupHTML(key);
    popup.style.display = 'block';
    // Position near click but keep in viewport
    var pw = 340, ph = 400;
    var vw = window.innerWidth, vh = window.innerHeight;
    var px = Math.min(x + 10, vw - pw - 10);
    var py = Math.min(y + 10, vh - ph - 10);
    popup.style.left = px + 'px';
    popup.style.top  = py + 'px';
}

function closePopup() {
    popup.style.display = 'none';
    activePopupKey = null;
}

document.getElementById('popupClose').addEventListener('click', closePopup);

document.getElementById('popupApply').addEventListener('click', function() {
    if (!activePopupKey) return;
    var key = activePopupKey;
    var f   = fieldMap[key];
    if (!f) return;

    if (f.isImage) {
        var iw = popupBody.querySelector('.popup-imgwidth');
        var ih = popupBody.querySelector('.popup-imgheight');
        if (iw) f.imgWidth  = parseInt(iw.value)||120;
        if (ih) f.imgHeight = parseInt(ih.value)||50;
    } else {
        var val = popupBody.querySelector('.popup-value');
        var ff  = popupBody.querySelector('.popup-fontfamily');
        var fs  = popupBody.querySelector('.popup-fontsize');
        var fc  = popupBody.querySelector('.popup-color');
        var fw  = popupBody.querySelector('.popup-weight');
        var fst = popupBody.querySelector('.popup-fontstyle');
        var fa  = popupBody.querySelector('.popup-align');
        var fls = popupBody.querySelector('.popup-letterspacing');
        var ftd = popupBody.querySelector('.popup-textdecoration');
        if (val) f.value          = val.value.replace(/\n/g,' ').trim();
        if (ff)  f.fontFamily     = ff.value;
        if (fs)  f.fontSize       = parseInt(fs.value)||12;
        if (fc)  f.color          = fc.value;
        if (fw)  f.fontWeight     = fw.value;
        if (fst) f.fontStyle      = fst.value;
        if (fa)  f.align          = fa.value;
        if (fls) f.letterSpacing  = parseFloat(fls.value)||0;
        if (ftd) f.textDecoration = ftd.value;
        applyStyle(key);
        // Sync right panel inputs
        var syncMap = {
            'field-value': val ? val.value : null,
            'field-fontfamily': ff ? ff.value : null,
            'field-fontsize': fs ? fs.value : null,
            'field-color': fc ? fc.value : null,
            'field-weight': fw ? fw.value : null,
            'field-fontstyle': fst ? fst.value : null,
            'field-align': fa ? fa.value : null,
            'field-letterspacing': fls ? fls.value : null,
            'field-textdecoration': ftd ? ftd.value : null,
        };
        Object.keys(syncMap).forEach(function(cls) {
            if (syncMap[cls] === null) return;
            var el = document.querySelector('.' + cls + '[data-key="' + key + '"]');
            if (el) el.value = syncMap[cls];
        });
    }
    closePopup();
    showToast('Changes applied!', 'success');
});

document.getElementById('popupDelete').addEventListener('click', function() {
    if (activePopupKey) showDeleteConfirm(activePopupKey);
});

// Open popup on double-click on canvas field
document.querySelectorAll('.cert-field').forEach(function(el) {
    el.addEventListener('dblclick', function(e) {
        e.stopPropagation();
        openPopup(el.dataset.key, e.clientX, e.clientY);
    });
});

// Close popup when clicking outside
document.addEventListener('mousedown', function(e) {
    if (popup.style.display === 'block' && !popup.contains(e.target)) {
        closePopup();
    }
});

// ── Save ──────────────────────────────────────────────
document.getElementById('layoutForm').addEventListener('submit', function(e) {
    document.getElementById('fieldsInput').value = JSON.stringify(fields);
    savedSnapshot = JSON.stringify(fields);
    hasUnsavedChanges = false;
    Swal.fire({
        title: 'Saving layout...',
        allowOutsideClick: false,
        didOpen: function() { Swal.showLoading(); }
    });
});

// ── Preview ───────────────────────────────────────────
document.getElementById('btnPreview').addEventListener('click', function() {
    window.open(PREVIEW_URL, '_blank');
});

// ── Back Button ───────────────────────────────────────
document.getElementById('btnBack').addEventListener('click', function() {
    markDirty();
    if (!hasUnsavedChanges) {
        window.location.href = BACK_URL;
        return;
    }
    Swal.fire({
        title: 'Unsaved Changes',
        text: 'You have unsaved changes. Do you want to save before leaving?',
        icon: 'warning',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-save me-1"></i>Save & Leave',
        denyButtonText: '<i class="bi bi-box-arrow-left me-1"></i>Leave without saving',
        cancelButtonText: 'Stay',
        confirmButtonColor: '#198754',
        denyButtonColor: '#6c757d',
        reverseButtons: false,
    }).then(function(result) {
        if (result.isConfirmed) {
            // Save then redirect
            document.getElementById('fieldsInput').value = JSON.stringify(fields);
            var form = document.getElementById('layoutForm');
            // Override redirect after save — add hidden input
            var redir = document.createElement('input');
            redir.type = 'hidden';
            redir.name = '_redirect_after_save';
            redir.value = BACK_URL;
            form.appendChild(redir);
            form.submit();
        } else if (result.isDenied) {
            window.location.href = BACK_URL;
        }
        // else: stay on page
    });
});

// Mark dirty on any field change
document.addEventListener('input', function(e) {
    if (e.target.closest('#fieldsList') || e.target.closest('#canvas-wrapper')) markDirty();
});
document.addEventListener('change', function(e) {
    if (e.target.closest('#fieldsList')) markDirty();
});

// Warn on browser back/close if unsaved
window.addEventListener('beforeunload', function(e) {
    markDirty();
    if (hasUnsavedChanges) {
        e.preventDefault();
        e.returnValue = '';
    }
});

@if(session('success'))
Swal.fire({
    toast: true,
    position: 'bottom-end',
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
});
@endif

// ── Logos ─────────────────────────────────────────────
var logos = @json($layout->logos ?? []);
var UPLOAD_LOGO_URL = "{{ route('admin.certificate-layout.upload-logo', $event) }}";
var DELETE_LOGO_URL = "{{ url('admin/events/' . $event->id . '/layout/logo') }}";
var CSRF_TOKEN      = "{{ csrf_token() }}";
console.log('Logos on load:', logos.length, logos);

function renderLogosOnCanvas() {
    // Remove existing logo elements
    wrapper.querySelectorAll('.canvas-logo').forEach(function(el) { el.remove(); });
    var cw = wrapper.offsetWidth;
    var ch = wrapper.offsetHeight;
    logos.forEach(function(logo) {
        if (!logo.visible) return;
        var el = document.createElement('div');
        el.className = 'canvas-logo';
        el.dataset.id = logo.id;
        el.style.cssText = 'position:absolute;left:' + logo.x + '%;top:' + logo.y + '%;transform:translate(-50%,-50%);cursor:move;z-index:5;border:1px dashed rgba(0,150,0,0.5);border-radius:3px;padding:2px;';
        var img = document.createElement('img');
        img.src = logo.data;
        // Convert % to actual canvas pixels so WYSIWYG
        var pxW = (logo.width  / 100) * cw;
        var pxH = (logo.height / 100) * ch;
        img.style.cssText = 'width:' + pxW + 'px;height:' + pxH + 'px;object-fit:contain;display:block;pointer-events:none;';
        el.appendChild(img);
        makeDraggable(el, logo.id, true);
        wrapper.appendChild(el);
    });
}

function makeDraggable(el, logoId, isLogo) {
    el.addEventListener('mousedown', function(e) {
        e.preventDefault();
        var rect   = wrapper.getBoundingClientRect();
        var startX = e.clientX;
        var startY = e.clientY;
        var logo   = logos.find(function(l) { return l.id === logoId; });
        var origX  = logo.x;
        var origY  = logo.y;

        function onMove(e) {
            var dx = ((e.clientX - startX) / rect.width)  * 100;
            var dy = ((e.clientY - startY) / rect.height) * 100;
            logo.x = Math.min(100, Math.max(0, origX + dx));
            logo.y = Math.min(100, Math.max(0, origY + dy));
            el.style.left = logo.x + '%';
            el.style.top  = logo.y + '%';
            // Sync panel inputs
            var panelX = document.querySelector('.logo-x[data-id="' + logoId + '"]');
            var panelY = document.querySelector('.logo-y[data-id="' + logoId + '"]');
            if (panelX) panelX.value = logo.x.toFixed(1);
            if (panelY) panelY.value = logo.y.toFixed(1);
        }
        function onUp() {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        }
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    });
}

function syncLogoPanelToData(id) {
    var logo = logos.find(function(l) { return l.id === id; });
    if (!logo) return;
    var x = document.querySelector('.logo-x[data-id="' + id + '"]');
    var y = document.querySelector('.logo-y[data-id="' + id + '"]');
    var w = document.querySelector('.logo-w[data-id="' + id + '"]');
    var h = document.querySelector('.logo-h[data-id="' + id + '"]');
    if (x) logo.x = parseFloat(x.value) || logo.x;
    if (y) logo.y = parseFloat(y.value) || logo.y;
    if (w) logo.width  = parseInt(w.value) || logo.width;
    if (h) logo.height = parseInt(h.value) || logo.height;
    renderLogosOnCanvas();
}

// Panel input changes
document.getElementById('logosList').addEventListener('input', function(e) {
    var id = e.target.dataset.id;
    if (id) syncLogoPanelToData(id);
});

// Upload logo
document.getElementById('btnUploadLogo').addEventListener('click', function() {
    document.getElementById('logoFileInput').click();
});

document.getElementById('logoFileInput').addEventListener('change', function() {
    var file = this.files[0];
    if (!file) return;
    var inputEl = this;

    // Convert any image to JPEG via canvas before uploading (DomPDF only supports JPEG reliably)
    var reader = new FileReader();
    reader.onload = function(e) {
        var img = new Image();
        img.onload = function() {
            var canvas = document.createElement('canvas');
            canvas.width  = img.width;
            canvas.height = img.height;
            var ctx = canvas.getContext('2d');
            // White background for PNG transparency
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0);
            canvas.toBlob(function(blob) {
                var jpegFile = new File([blob], file.name.replace(/\.[^.]+$/, '.jpg'), { type: 'image/jpeg' });
                var formData = new FormData();
                formData.append('logo', jpegFile);
                formData.append('_token', CSRF_TOKEN);

                fetch(UPLOAD_LOGO_URL, { method: 'POST', body: formData })
                    .then(function(r) {
                        if (!r.ok) return r.text().then(function(t) { alert('Upload failed: ' + t.substring(0, 200)); });
                        return r.json();
                    })
                    .then(function(data) {
                        if (!data) return;
                        console.log('Upload response:', JSON.stringify(data));
                        if (data.success) {
                            logos = data.logos;
                            console.log('Logos after upload:', logos.length);
                            renderLogosOnCanvas();
                            window.location.reload();
                        } else {
                            alert('Upload error: ' + JSON.stringify(data));
                        }
                    })
                    .catch(function(e) { alert('Upload error: ' + e.message); });
            }, 'image/jpeg', 0.92);
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
    inputEl.value = '';
});

// Delete logo
document.getElementById('logosList').addEventListener('click', function(e) {
    var btn = e.target.closest('.btn-delete-logo');
    if (!btn) return;
    var id = btn.dataset.id;
    fetch(DELETE_LOGO_URL + '/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            logos = data.logos;
            renderLogosOnCanvas();
            var panel = document.querySelector('.logo-panel[data-id="' + id + '"]');
            if (panel) panel.remove();
        }
    });
});

// Save — include logos in the save
document.getElementById('layoutForm').addEventListener('submit', function(e) {
    // Sync logo positions before save
    logos.forEach(function(logo) { syncLogoPanelToData(logo.id); });
    // Save logos via separate AJAX before form submit
    fetch(UPLOAD_LOGO_URL.replace('/logo', '/logo-positions'), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ logos: logos })
    }).catch(function() {}); // fire and forget
}, true); // capture phase — runs before the existing submit handler

renderLogosOnCanvas();

}); // end DOMContentLoaded
</script>
@endsection
