<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index(Club $club)
    {
        $events = $club->events()->where('is_archived', false)->get();
        return response()->json($events);
    }

    public function archived(Club $club)
    {
        $events = $club->events()->where('is_archived', true)->get();
        return response()->json($events);
    }

    public function store(Request $request, Club $club)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required|date',
            'location'    => 'nullable|string',
        ]);

        $event = $club->events()->create($request->all());
        return response()->json($event, 201);
    }

    public function show(Club $club, Event $event)
    {
        return response()->json($event->load('attendances.user'));
    }

    public function update(Request $request, Club $club, Event $event)
    {
        Gate::authorize('manage-club');

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'sometimes|date',
            'location'    => 'nullable|string',
        ]);

        $event->update($request->all());
        return response()->json($event);
    }

    public function destroy(Club $club, Event $event)
    {
        Gate::authorize('manage-club');
        $event->delete();
        return response()->json(['message' => 'Event deleted']);
    }

    public function archive(Event $event)
    {
        Gate::authorize('manage-club');
        $event->update(['is_archived' => true]);
        return response()->json(['message' => 'Event archived']);
    }

    public function unarchive(Event $event)
    {
        Gate::authorize('manage-club');
        $event->update(['is_archived' => false]);
        return response()->json(['message' => 'Event restored']);
    }
}