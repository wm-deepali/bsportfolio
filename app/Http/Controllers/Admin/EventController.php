<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|string|max:255',

            'slug' => 'nullable|string|max:255|unique:events,slug',

            'event_type' => 'required|in:offline,webinar',

            'venue' => 'required_if:event_type,offline|nullable|string|max:255',

            'event_date' => 'required|date',

            'start_time' => 'required',

            'end_time' => 'required',

            'short_description' => 'nullable|string',

            'organiser_name' => 'required|string|max:255',

            'meta_title' => 'nullable|string|max:255',

            'meta_description' => 'nullable|string',

        ]);

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        Event::create([

            'title' => $request->title,

            'slug' => $slug,

            'event_type' => $request->event_type,

            'venue' => $request->event_type == 'offline'
                ? $request->venue
                : null,

            'event_date' => $request->event_date,

            'start_time' => $request->start_time,

            'end_time' => $request->end_time,

            'short_description' => $request->short_description,

            'organiser_name' => $request->organiser_name,

            'meta_title' => $request->meta_title ?: $request->title,

            'meta_description' => $request->meta_description
                ?: Str::limit(strip_tags($request->short_description), 150),

            'status' => $request->has('status') ? 1 : 0,

        ]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event Added Successfully');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);

        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([

            'title' => 'required|string|max:255',

            'slug' => 'nullable|string|max:255|unique:events,slug,' . $event->id,

            'event_type' => 'required|in:offline,webinar',

            'venue' => 'required_if:event_type,offline|nullable|string|max:255',

            'event_date' => 'required|date',

            'start_time' => 'required',

            'end_time' => 'required',

            'short_description' => 'nullable|string',

            'organiser_name' => 'required|string|max:255',

            'meta_title' => 'nullable|string|max:255',

            'meta_description' => 'nullable|string',

        ]);

        $slug = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        $event->update([

            'title' => $request->title,

            'slug' => $slug,

            'event_type' => $request->event_type,

            'venue' => $request->event_type == 'offline'
                ? $request->venue
                : null,

            'event_date' => $request->event_date,

            'start_time' => $request->start_time,

            'end_time' => $request->end_time,

            'short_description' => $request->short_description,

            'organiser_name' => $request->organiser_name,

            'meta_title' => $request->meta_title ?: $request->title,

            'meta_description' => $request->meta_description
                ?: Str::limit(strip_tags($request->short_description), 150),

            'status' => $request->has('status') ? 1 : 0,

        ]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event Updated Successfully');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        $event->delete();

        return response()->json([
            'message' => 'Event Deleted Successfully'
        ]);
    }
}