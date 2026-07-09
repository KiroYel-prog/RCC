<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            width:297mm; height:210mm;
            position:relative; overflow:hidden; background:#fff;
            font-family:'DejaVu Serif',serif;
        }
        .bg-image { position:absolute; top:0; left:0; width:100%; height:100%; z-index:0; }
        .bg-image img { width:100%; height:100%; }
        .bg-default {
            position:absolute; top:0; left:0; width:100%; height:100%; z-index:0;
            background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);
        }
        .field-item  { position:absolute; z-index:2; white-space:nowrap; }
        .field-wrap  { position:absolute; z-index:2; }
        .field-image { position:absolute; z-index:2; }
    </style>
</head>
<body>

{{-- Background --}}
@if($event->certificate_template_data)
@php
    // Convert base64 image to ensure JPEG format for DomPDF compatibility
    $bgSrc = $event->certificate_template_data;
    // If PNG, convert to JPEG via GD if available, otherwise use as-is
    if (function_exists('imagecreatefrompng') && str_contains($bgSrc, 'image/png')) {
        try {
            $imgData = base64_decode(substr($bgSrc, strpos($bgSrc, ',') + 1));
            $src = imagecreatefromstring($imgData);
            ob_start();
            imagejpeg($src, null, 90);
            $jpegData = ob_get_clean();
            imagedestroy($src);
            $bgSrc = 'data:image/jpeg;base64,' . base64_encode($jpegData);
        } catch(\Exception $e) {
            // Use original if conversion fails
        }
    }
@endphp
<div class="bg-image"><img src="{{ $bgSrc }}"></div>
@elseif($templatePath && file_exists($templatePath))
@php
    $imgMime = mime_content_type($templatePath);
    $imgData = file_get_contents($templatePath);
    if (function_exists('imagecreatefromstring') && str_contains($imgMime, 'png')) {
        try {
            $src = imagecreatefromstring($imgData);
            ob_start();
            imagejpeg($src, null, 90);
            $jpegData = ob_get_clean();
            imagedestroy($src);
            $imgSrc = 'data:image/jpeg;base64,' . base64_encode($jpegData);
        } catch(\Exception $e) {
            $imgSrc = 'data:' . $imgMime . ';base64,' . base64_encode($imgData);
        }
    } else {
        $imgSrc = 'data:' . $imgMime . ';base64,' . base64_encode($imgData);
    }
@endphp
<div class="bg-image"><img src="{{ $imgSrc }}"></div>
@else
<div class="bg-default"></div>
@endif

@php
    // Load facilitators
    $eventFacilitators = $event->facilitators()->get();
    if ($eventFacilitators->isEmpty()) {
        $manualName  = $event->facilitator_name ?? null;
        $manualEsign = $event->facilitator_esign ?? null;
        if ($manualName || $manualEsign) {
            $eventFacilitators = collect([(object)[
                'id'    => 0,
                'name'  => $manualName ?? '',
                'title' => null,
                'esign' => $manualEsign,
            ]]);
        }
    }

    $facilitatorNames = $eventFacilitators->pluck('name')->filter()->implode(', ');

    $autoDescription = 'This is to certify that ' . $user->name .
        ' has successfully attended the ' . $event->title .
        ' held on ' . $event->starts_at->format('F d, Y') .
        ($event->location ? ' at ' . $event->location : '') . '.';

    $replacements = [
        '{{member_name}}'       => $user->name,
        '{{event_title}}'       => $event->title,
        '{{event_date}}'        => $event->starts_at->format('F d, Y'),
        '{{event_location}}'    => $event->location ?? '',
        '{{event_description}}' => $event->description ?? '',
        '{{generated_date}}'    => now()->format('F d, Y'),
        '{{facilitator_name}}'  => $facilitatorNames,
        '{{cert_description}}'  => $autoDescription,
    ];

    // Add per-facilitator dynamic tokens: {{fac_name_1}}, {{fac_title_1}}, etc.
    foreach ($eventFacilitators as $index => $fac) {
        $n = $index + 1;
        $replacements['{{fac_name_'  . $n . '}}'] = $fac->name ?? '';
        $replacements['{{fac_title_' . $n . '}}'] = $fac->title ?? 'Facilitator';
    }

    // Build per-facilitator esign base64 map
    $facEsignMap = [];
    foreach ($eventFacilitators as $fac) {
        $esignSrc = null;
        if (!empty($fac->esign_data)) {
            $esignSrc = $fac->esign_data;
        } elseif (!empty($fac->esign)) {
            $p = storage_path('app/public/' . $fac->esign);
            if (file_exists($p)) {
                $m = mime_content_type($p);
                $esignSrc = 'data:' . $m . ';base64,' . base64_encode(file_get_contents($p));
            }
        }
        // Convert PNG to JPEG for DomPDF compatibility
        if ($esignSrc && function_exists('imagecreatefromstring') && str_contains($esignSrc, 'image/png')) {
            try {
                $imgData = base64_decode(substr($esignSrc, strpos($esignSrc, ',') + 1));
                $src = imagecreatefromstring($imgData);
                ob_start();
                imagejpeg($src, null, 90);
                $jpegData = ob_get_clean();
                imagedestroy($src);
                $esignSrc = 'data:image/jpeg;base64,' . base64_encode($jpegData);
            } catch(\Exception $e) {}
        }
        if ($esignSrc) $facEsignMap[$fac->id] = $esignSrc;
    }

    $alignMap = ['left'=>'left','center'=>'center','right'=>'right'];
@endphp

{{-- Logos --}}
@if(!empty($logos))
@foreach($logos as $logo)
@if(!empty($logo['visible']))
@php
    $logoWmm  = ($logo['width']  / 100) * 297;
    $logoHmm  = ($logo['height'] / 100) * 210;
    $logoData = $logo['data'];

    // DomPDF struggles with PNG — convert to JPEG if possible
    if (str_contains($logoData, 'image/png')) {
        if (function_exists('imagecreatefromstring')) {
            try {
                $raw = base64_decode(substr($logoData, strpos($logoData, ',') + 1));
                $src = imagecreatefromstring($raw);
                $w   = imagesx($src); $h = imagesy($src);
                $dst = imagecreatetruecolor($w, $h);
                imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
                imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
                ob_start(); imagejpeg($dst, null, 90); $jpg = ob_get_clean();
                imagedestroy($src); imagedestroy($dst);
                $logoData = 'data:image/jpeg;base64,' . base64_encode($jpg);
            } catch (\Exception $e) {}
        } elseif (class_exists('Imagick')) {
            try {
                $raw = base64_decode(substr($logoData, strpos($logoData, ',') + 1));
                $im  = new Imagick();
                $im->readImageBlob($raw);
                $im->setImageBackgroundColor('white');
                $im->flattenImages();
                $im->setImageFormat('jpeg');
                $logoData = 'data:image/jpeg;base64,' . base64_encode($im->getImageBlob());
                $im->destroy();
            } catch (\Exception $e) {}
        }
    }
@endphp
<div class="field-image" style="position:absolute;left:{{ $logo['x'] }}%;top:{{ $logo['y'] }}%;transform:translate(-50%,-50%);z-index:3;">
    <img src="{{ $logoData }}" style="width:{{ round($logoWmm, 2) }}mm;height:{{ round($logoHmm, 2) }}mm;display:block;">
</div>
@endif
@endforeach
@endif

@foreach($fields as $field)@if(!empty($field['visible']))
@php
    $key  = $field['key'];
    $xPct = $field['x'];
    $yPct = $field['y'];
    $align = $alignMap[$field['align']] ?? 'center';
    $tx    = $align==='center' ? 'translate(-50%,-50%)' : ($align==='right' ? 'translate(-100%,-50%)' : 'translate(0,-50%)');
@endphp

    @if(str_starts_with($key, 'fac_esign_'))
    {{-- Per-facilitator e-signature --}}
    @php
        $facId   = $field['facId'] ?? null;
        $imgW    = $field['imgWidth']  ?? 120;
        $imgH    = $field['imgHeight'] ?? 50;
        $esrcFac = $facId && isset($facEsignMap[$facId]) ? $facEsignMap[$facId] : null;
    @endphp
    @if($esrcFac)
    <div class="field-image" style="position:absolute;left:{{ $xPct }}%;top:{{ $yPct }}%;transform:translate(-50%,-50%);text-align:center;z-index:2;">
        <img src="{{ $esrcFac }}" style="max-width:{{ $imgW }}px;max-height:{{ $imgH }}px;display:block;margin:0 auto;">
        <div style="border-top:1px solid #555;width:{{ $imgW }}px;margin-top:4px;"></div>
    </div>
    @endif

    @elseif($key === 'facilitator_esign')
    {{-- Legacy combined block — skip, replaced by per-facilitator fields --}}

    @elseif($key === 'cert_description')
    {{-- Wrapped text description --}}
    @php
        $text  = str_replace(array_keys($replacements), array_values($replacements), $field['value']);
        $width = $field['textWidth'] ?? 70;
    @endphp
    @if(trim($text) !== '')
    <div class="field-wrap" style="position:absolute;left:{{ $xPct }}%;top:{{ $yPct }}%;transform:{{ $tx }};width:{{ $width }}%;font-size:{{ $field['fontSize'] }}px;font-weight:{{ $field['fontWeight'] }};color:{{ $field['color'] }};text-align:{{ $align }};font-family:'DejaVu Serif',serif;line-height:1.5;white-space:normal;">{{ $text }}</div>
    @endif

    @else
    {{-- Regular text field --}}
    @php
        $text = str_replace(array_keys($replacements), array_values($replacements), $field['value']);
    @endphp
    @if(trim($text) !== '')
    <div class="field-item" style="
        position:absolute;left:{{ $xPct }}%;top:{{ $yPct }}%;
        transform:{{ $tx }};
        font-size:{{ $field['fontSize'] }}px;
        font-weight:{{ $field['fontWeight'] }};
        font-style:{{ $field['fontStyle'] ?? 'normal' }};
        font-family:'{{ $field['fontFamily'] ?? 'DejaVu Serif' }}',serif;
        text-decoration:{{ $field['textDecoration'] ?? 'none' }};
        letter-spacing:{{ $field['letterSpacing'] ?? 0 }}px;
        color:{{ $field['color'] }};
        text-align:{{ $align }};
    ">{{ $text }}</div>
    @endif
    @endif

@endif
@endforeach

</body>
</html>
