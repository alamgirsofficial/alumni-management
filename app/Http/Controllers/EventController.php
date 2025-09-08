<?php

namespace App\Http\Controllers;

use Storage;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.pages.event-page');
    }

    public function eventShow()
    {
        $events = Event::all();
        return response()->json($events);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.component.events.event-create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string|max:100',
        'date' => 'required|date',
        'location' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    try {

        $event = Event::create([
            'title' => $request->title,
            'category' => $request->category,
            'event_date' => $request->date,
            'location' => $request->location,
            'description' => $request->description,
        ]);

        // ইমেজ থাকলে সেভ করি event_id সহ
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'event_'.$event->id.'_'.time().'.'.$image->getClientOriginalExtension();
            $imagePath = $image->storeAs('event', $imageName, 'public');

            // event update করে image path save করি
            $event->update([
                'image' => $imagePath
            ]);
        }

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    } catch (\Exception $e) {
        return back()->with('error', 'Something went wrong! ' . $e->getMessage());
    }
}







    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('backend.component.events.event-edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'category'    => 'required|string|max:100',
        'date'        => 'required|date',
        'location'    => 'required|string|max:255',
        'description' => 'required|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
    ]);

    try {
        $event = Event::findOrFail($id);

        $event->title       = $request->title;
        $event->category    = $request->category;
        $event->event_date  = $request->date;
        $event->location    = $request->location;
        $event->description = $request->description;

        // Image upload handle
        if ($request->hasFile('image')) {
            // পুরানো ইমেজ থাকলে ডিলিট
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }

            $image = $request->file('image');
            $imageName = 'event_' . $event->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('event', $imageName, 'public');
            $event->image = $imagePath;
        }

        $event->save();

        return redirect()->route('events.index')->with('successToast', 'Event updated successfully!');
    } catch (\Exception $e) {
        \Log::error('Event update failed: ', ['error' => $e->getMessage()]);
        return redirect()->back()->with('errorToast', 'Failed to update event.');
    }
}



    /**
     * Remove the specified resource from storage.
     */
     public function destroy($id)
    {
        try {
            $event = Event::findOrFail($id);

            // Optionally, delete the associated image file
            if ($event->image) {
                $imagePath = storage_path('app/public/' . $event->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                    Log::info('Event image deleted successfully: ', ['image' => $event->image]);
                }
            }
            $event->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Event deleted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('Event deletion failed: ', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete event.'
            ], 500);
        }
    }
}
