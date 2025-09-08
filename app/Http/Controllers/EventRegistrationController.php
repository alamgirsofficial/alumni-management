<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    // Show registration form
    // public function registration($id)
    // {
    //     $event = Event::findOrFail($id);
    //     return view('frontend.events.register', compact('event'));
    // }

    // Handle registration
    public function store(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'guest_count'    => 'required|integer|min:0',
            'trx_id'         => 'nullable|string|max:255',
        ]);

        EventRegistration::create([
            'event_id'       => $event->id,
            'user_id'        => Auth::id(),
            'registration_date' => now(),
            'status'         => 'pending',
            'trx_id'         => $request->trx_id,
            'payment_status' => $request->trx_id ? 'pending' : 'free',
            'guest_count'    => $request->guest_count,
        ]);

        return redirect()->route('event-page')
            ->with('successToast', 'You have registered for the event successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(EventRegistration $eventRegistration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventRegistration $eventRegistration)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EventRegistration $eventRegistration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventRegistration $eventRegistration)
    {
        //
    }
}
