<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\CertificateLayout;
use Illuminate\Http\Request;

class CertificateLayoutController extends Controller
{
    public function edit(Event $event)
    {
        abort_unless($event->certificate_template, 404, 'Upload a certificate template first.');

        $event->load('facilitators');

        $layout = CertificateLayout::firstOrCreate(
            ['event_id' => $event->id],
            ['fields'   => []]  // Start blank — admin adds fields manually
        );

        // Remove fields of facilitators no longer assigned to this event
        $activeFacIds = $event->facilitators->pluck('id')->toArray();
        $cleaned = array_values(array_filter($layout->fields ?? [], function ($f) use ($activeFacIds) {
            if (isset($f['facId']) && $f['facId'] !== 0) {
                return in_array($f['facId'], $activeFacIds);
            }
            return true;
        }));

        if (count($cleaned) !== count($layout->fields ?? [])) {
            $layout->update(['fields' => $cleaned]);
            $layout->refresh();
        }

        return view('admin.certificate-layout.editor', compact('event', 'layout'));    }

    public function save(Request $request, Event $event)
    {
        $request->validate([
            'fields' => 'required|string',
        ]);

        $fields = json_decode($request->fields, true);

        if (!is_array($fields)) {
            return back()->with('error', 'Invalid layout data.');
        }

        CertificateLayout::updateOrCreate(
            ['event_id' => $event->id],
            ['fields'   => $fields]
        );

        // Redirect back to edit event if requested
        if ($request->input('_redirect_after_save')) {
            return redirect($request->input('_redirect_after_save'))
                ->with('success', 'Certificate layout saved!');
        }

        return back()->with('success', 'Certificate layout saved!');
    }

    public function uploadLogo(Request $request, Event $event)
    {
        $request->validate(['logo' => 'required|image|mimes:jpeg,png,jpg|max:2048']);

        $layout = CertificateLayout::firstOrCreate(
            ['event_id' => $event->id],
            ['fields' => [], 'logos' => []]
        );

        // Ensure logos column exists and is array
        if ($layout->logos === null) {
            $layout->logos = [];
        }

        $file    = $request->file('logo');
        $imgData = file_get_contents($file->getRealPath());
        $mime    = $file->getMimeType();

        // Flatten PNG transparency onto white background if GD is available
        if (str_contains($mime, 'png') && function_exists('imagecreatefromstring') && function_exists('imagepng')) {
            try {
                $src = imagecreatefromstring($imgData);
                $w   = imagesx($src);
                $h   = imagesy($src);
                $dst = imagecreatetruecolor($w, $h);
                $white = imagecolorallocate($dst, 255, 255, 255);
                imagefill($dst, 0, 0, $white);
                imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
                ob_start();
                imagepng($dst, null, 6);
                $imgData = ob_get_clean();
                imagedestroy($src);
                imagedestroy($dst);
            } catch (\Exception $e) {
                // Use original if GD fails
            }
        }

        $logos   = $layout->logos ?? [];
        $logos[] = [
            'id'      => uniqid('logo_'),
            'name'    => $file->getClientOriginalName(),
            'data'    => 'data:' . $mime . ';base64,' . base64_encode($imgData),
            'x'       => 15,
            'y'       => 15,
            'width'   => 15,
            'height'  => 15,
            'visible' => true,
        ];

        $layout->update(['logos' => $logos]);
        return response()->json(['success' => true, 'logos' => $logos]);
    }

    public function deleteLogo(Request $request, Event $event, $index)
    {
        $layout = CertificateLayout::where('event_id', $event->id)->firstOrFail();
        $logos  = array_values(array_filter($layout->logos ?? [], fn($l) => $l['id'] !== $index));
        $layout->update(['logos' => $logos]);
        return response()->json(['success' => true, 'logos' => $logos]);
    }

    public function saveLogoPositions(Request $request, Event $event)
    {
        $layout = CertificateLayout::where('event_id', $event->id)->firstOrFail();
        $logos  = $request->input('logos', []);
        $layout->update(['logos' => $logos]);
        return response()->json(['success' => true]);
    }

    public function preview(Event $event)
    {
        $layout = CertificateLayout::where('event_id', $event->id)->first();
        $fields = $layout ? $layout->fields : CertificateLayout::defaultFields();

        $sampleUser = (object)[
            'name' => 'Juan Dela Cruz',
        ];

        $templatePath = null; // Not needed - using base64 from DB

        $event->load('facilitators');

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.template', [
                'user'         => $sampleUser,
                'event'        => $event,
                'templatePath' => $templatePath,
                'fields'       => $fields,
                'logos'        => $layout ? ($layout->logos ?? []) : [],
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('preview-certificate.pdf');
        } catch (\Exception $e) {
            return response('PDF Error: ' . $e->getMessage(), 500);
        }
    }
}
