<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of events.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $upcomingEvents = Event::active()->upcoming()->orderBy('start_date')->paginate(6);
        $pastEvents = Event::active()->past()->orderBy('start_date', 'desc')->take(3)->get();
        $featuredEvents = Event::active()->featured()->upcoming()->take(3)->get();

        return view('events.index', compact('upcomingEvents', 'pastEvents', 'featuredEvents'));
    }

    /**
     * Display the specified event.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event)
    {
        if (!$event->status) {
            abort(404);
        }

        return view('events.show', compact('event'));
    }

    /**
     * Register for an event.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request, Event $event)
    {
        if (!$event->isRegistrationOpen()) {
            return back()->with('error', 'Les inscriptions pour cet événement sont fermées.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string|max:1000'
        ]);

        // Check if email already registered for this event
        $existingRegistration = EventRegistration::where('event_id', $event->id)
            ->where('email', $request->email)
            ->first();

        if ($existingRegistration) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        EventRegistration::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => true
        ]);

        return back()->with('success', 'Votre inscription a été enregistrée avec succès !');
    }

    /**
     * Show the form for creating a new event (Admin).
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created event in storage (Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
            'featured' => 'boolean',
            'max_participants' => 'nullable|integer|min:1',
            'registration_required' => 'boolean'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('events', $imageName, 'public');
            $data['image'] = $imageName;
        }

        Event::create($data);

        return redirect()->route('admin.events')->with('success', 'Événement créé avec succès.');
    }

    /**
     * Show the form for editing the specified event (Admin).
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified event in storage (Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
            'featured' => 'boolean',
            'max_participants' => 'nullable|integer|min:1',
            'registration_required' => 'boolean'
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($event->image) {
                Storage::disk('public')->delete('events/' . $event->image);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('events', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $event->update($data);

        return redirect()->route('admin.events')->with('success', 'Événement mis à jour avec succès.');
    }

    /**
     * Remove the specified event from storage (Admin).
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Event $event)
    {
        // Delete image if exists
        if ($event->image) {
            Storage::disk('public')->delete('events/' . $event->image);
        }

        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Display event registrations (Admin).
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function registrations(Event $event)
    {
        $registrations = $event->registrations()->latest()->paginate(20);

        return view('admin.events.registrations', compact('event', 'registrations'));
    }
}
