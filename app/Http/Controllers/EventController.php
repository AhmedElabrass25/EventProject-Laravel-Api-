<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::paginate(5);
        return EventResource::collection($events);
    }
    public function show($id)
    {
        $events = Event::find($id);
        if (!$events) {
            return response()->json([
                'message' => 'No events found'
            ], 404);
        }
        return new EventResource($events);
    }
    // ================Insert====================
    public function store(Request $request)
    {
        #validation
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:2|unique:events,name',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255|min:2',
            'date' => 'required|date',
            'available_seats' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric|min:0',

        ]);
        $event = Event::create($validated);
        return new EventResource($event);
    }
    // =====================Update========================
    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'message' => 'No events found'
            ], 404);
        }
        // validation
        $validated = $request->validate([
            'name' => 'nullable|string|max:255|min:2|unique:events,name,' . $id,
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255|min:2',
            'date' => 'required|date',
            'available_seats' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);
        $event->update($validated);
        return new EventResource($event);
    }
    // ====================Delete========================
    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json([
                'message' => 'No events found'
            ], 404);
        }
        $event->delete();
        return response()->json([
            'message' => 'Event deleted successfully'
        ], 200);
    }
}
