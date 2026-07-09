<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\PendingEventNotification;
use App\Notifications\NewEventNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events   = Event::where('is_archived', false)->latest()->paginate(10);
        $archived = Event::where('is_archived', true)->latest()->paginate(10, ['*'], 'archived_page');
        return view('admin.events.index', compact('events', 'archived'));
    }

    public function create()
    {
        $facilitators = \App\Models\Facilitator::orderBy('name')->get();
        return view('admin.events.create', compact('facilitators'));
    }

    public function store(Request $request)
    {
        set_time_limit(120);
        $request->validate([
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'location'          => 'nullable|string|max:255',
            'starts_at'         => 'required|date',
            'ends_at'           => 'required|date|after:starts_at',
            'facilitator_name'  => 'nullable|string|max:255',
            'facilitator_esign' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facilitator_id'    => 'nullable|exists:facilitators,id',
            'facilitator_ids'   => 'nullable|array',
            'facilitator_ids.*' => 'exists:facilitators,id',
        ]);

        $data = $request->only([
            'title', 'description', 'location', 'starts_at', 'ends_at',
            'facilitator_name', 'facilitator_id', 'latitude', 'longitude',
        ]);

        if ($request->hasFile('facilitator_esign')) {
            $data['facilitator_esign'] = $request->file('facilitator_esign')
                ->store('esignatures', 'public');
        }

        $event = Event::create($data);

        // Sync multiple facilitators
        $facilitatorIds = $request->input('facilitator_ids', []);
        $sync = [];
        foreach ($facilitatorIds as $i => $fid) {
            $sync[$fid] = ['sort_order' => $i];
        }
        if (!empty($sync)) {
            $event->facilitators()->sync($sync);
        }

        // Queue email notification — processed by scheduler every minute
        PendingEventNotification::create(['event_id' => $event->id]);

        // Also send directly via Brevo API (non-blocking, fire and forget)
        $apiKey = config('services.brevo.api_key');
        if ($apiKey) {
            $users = User::where('role', 'member')->whereNotNull('email')->select('id','name','email')->get();
            foreach ($users as $user) {
                try {
                    $payload = [
                        'sender'      => ['email' => config('mail.from.address', 'yelsalamatin06@gmail.com'), 'name' => 'Philippine Red Cross'],
                        'to'          => [['email' => $user->email, 'name' => $user->name]],
                        'subject'     => 'New Event: ' . $event->title,
                        'htmlContent' => '<p>Hello ' . htmlspecialchars($user->name) . '!</p><p>A new event has been posted: <strong>' . htmlspecialchars($event->title) . '</strong></p><p>📅 ' . $event->starts_at->format('F d, Y h:i A') . '</p><p>📍 ' . htmlspecialchars($event->location ?? 'TBA') . '</p><p><a href="' . url('/member/events/' . $event->id) . '">View & Register</a></p>',
                    ];
                    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
                    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_HTTPHEADER=>['accept: application/json','api-key: '.$apiKey,'content-type: application/json'],CURLOPT_TIMEOUT=>10]);
                    curl_exec($ch);
                    curl_close($ch);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Email failed: ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        $facilitators = \App\Models\Facilitator::orderBy('name')->get();
        $event->load('facilitators');
        return view('admin.events.edit', compact('event', 'facilitators'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'location'          => 'nullable|string|max:255',
            'starts_at'         => 'required|date',
            'ends_at'           => 'required|date|after:starts_at',
            'is_active'         => 'boolean',
            'facilitator_name'  => 'nullable|string|max:255',
            'facilitator_esign' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facilitator_id'    => 'nullable|exists:facilitators,id',
            'facilitator_ids'   => 'nullable|array',
            'facilitator_ids.*' => 'exists:facilitators,id',
        ]);

        $data = $request->only([
            'title', 'description', 'location', 'starts_at', 'ends_at',
            'facilitator_name', 'facilitator_id', 'latitude', 'longitude',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('facilitator_esign')) {
            if ($event->facilitator_esign) {
                Storage::disk('public')->delete($event->facilitator_esign);
            }
            $data['facilitator_esign'] = $request->file('facilitator_esign')
                ->store('esignatures', 'public');
        }

        $event->update($data);

        // Sync multiple facilitators pivot
        $facilitatorIds = $request->input('facilitator_ids', []);
        $sync = [];
        foreach ($facilitatorIds as $i => $fid) {
            $sync[$fid] = ['sort_order' => $i];
        }
        $event->facilitators()->sync($sync);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->is_archived) {
            // Already archived — permanent delete
            $event->delete();
            return back()->with('success', 'Event permanently deleted.');
        }

        // Not yet archived — archive it first
        $event->update(['is_archived' => true, 'is_active' => false]);
        return back()->with('success', 'Event archived successfully.');
    }

    public function restore(Event $event)
    {
        $event->update(['is_archived' => false]);
        return back()->with('success', 'Event restored successfully.');
    }

    public function uploadTemplate(Request $request, Event $event)
    {
        $request->validate([
            'template' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // Use pre-converted JPEG base64 from browser canvas if available
        if ($request->filled('template_base64')) {
            $base64 = $request->input('template_base64');
            $name = $request->hasFile('template') ? $request->file('template')->getClientOriginalName() : 'template.jpg';
        } elseif ($request->hasFile('template')) {
            $file = $request->file('template');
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
            $base64 = 'data:' . $mime . ';base64,' . base64_encode($imgContent);
            $name = $file->getClientOriginalName();
        } else {
            return back()->with('error', 'No template file provided.');
        }

        $event->update([
            'certificate_template'      => $name,
            'certificate_template_data' => $base64,
        ]);

        return back()->with('success', 'Certificate template uploaded.');
    }
}
