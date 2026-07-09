<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facilitator;
use Illuminate\Http\Request;

class FacilitatorController extends Controller
{
    public function index()
    {
        $facilitators = Facilitator::latest()->get();
        return view('admin.facilitators.index', compact('facilitators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'esign' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('esign') || $request->filled('esign_base64')) {
            if ($request->filled('esign_base64')) {
                // Use pre-converted JPEG base64 from browser canvas
                $data['esign_data'] = $request->input('esign_base64');
                $data['esign'] = $request->hasFile('esign') ? $request->file('esign')->getClientOriginalName() : 'esign.jpg';
            } else {
                $file = $request->file('esign');
                $imgContent = file_get_contents($file->getRealPath());
                $mime = $file->getMimeType();
                if (extension_loaded('gd') && str_contains($mime, 'png')) {
                    $src = imagecreatefromstring($imgContent);
                    ob_start();
                    imagejpeg($src, null, 92);
                    $imgContent = ob_get_clean();
                    imagedestroy($src);
                    $mime = 'image/jpeg';
                }
                $data['esign_data'] = 'data:' . $mime . ';base64,' . base64_encode($imgContent);
                $data['esign'] = $file->getClientOriginalName();
            }
        }

        Facilitator::create($data);
        return back()->with('success', 'Facilitator added successfully.');
    }

    public function update(Request $request, Facilitator $facilitator)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'esign' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('esign') || $request->filled('esign_base64')) {
            if ($request->filled('esign_base64')) {
                $data['esign_data'] = $request->input('esign_base64');
                $data['esign'] = $request->hasFile('esign') ? $request->file('esign')->getClientOriginalName() : 'esign.jpg';
            } else {
                $file = $request->file('esign');
                $imgContent = file_get_contents($file->getRealPath());
                $mime = $file->getMimeType();
                if (extension_loaded('gd') && str_contains($mime, 'png')) {
                    $src = imagecreatefromstring($imgContent);
                    ob_start();
                    imagejpeg($src, null, 92);
                    $imgContent = ob_get_clean();
                    imagedestroy($src);
                    $mime = 'image/jpeg';
                }
                $data['esign_data'] = 'data:' . $mime . ';base64,' . base64_encode($imgContent);
                $data['esign'] = $file->getClientOriginalName();
            }
        }

        $facilitator->update($data);
        return back()->with('success', 'Facilitator updated.');
    }

    public function destroy(Facilitator $facilitator)
    {
        $facilitator->delete();
        return back()->with('success', 'Facilitator deleted.');
    }

    public function getEsign(Facilitator $facilitator)
    {
        return response()->json([
            'name'      => $facilitator->name,
            'title'     => $facilitator->title,
            'esign_url' => $facilitator->esign_data ?? null,
        ]);
    }
}
