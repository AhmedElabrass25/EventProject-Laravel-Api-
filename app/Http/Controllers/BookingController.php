<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::paginate(5);
        return BookingResource::collection($bookings);
    }
    public function show($id)
    {
        $booking = Booking::find($id);
        return new BookingResource($booking);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'event_id' => 'required|exists:events,id',
            'seats' => 'required|integer|min:1',
        ]);
        // check if event active
        $event = Event::find($validated['event_id']);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        if ($event->available_seats < $validated['seats']) {
            return response()->json(['message' => 'Not enough seats available'], 400);
        }
        // check that user does not booking this event before
        if (Booking::where('user_id', $validated['user_id'])->where('event_id', $validated['event_id'])->exists()) {
            return response()->json(['message' => 'You have already booked this event'], 400);
        }
        $booking = Booking::create([
            'user_id' => $validated['user_id'],
            'event_id' => $validated['event_id'],
            'seats' => $validated['seats'],
            'total_price' => $event->price * $validated['seats'],
            'status' => 'pending',
        ]);
        $event->available_seats -= $validated['seats'];
        $event->save();
        return new BookingResource($booking);
    }
    public function update(Request $request, $id)
    {
        // validate 'pending', 'confirmed', 'cancelled'
        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled',
        ]);
        if ($validated['status'] == 'confirmed') {
            $booking = Booking::find($id);
            $event = Event::find($booking->event_id);
            if ($event->available_seats < $booking->seats) {
                return response()->json(['message' => 'Not enough seats available'], 400);
            }
            $event->available_seats -= $booking->seats;
            $event->save();
        } elseif ($validated['status'] == 'cancelled') {
            $booking = Booking::find($id);
            $event = Event::find($booking->event_id);
            $event->available_seats += $booking->seats;
            $event->save();
        }
        $booking->update($validated);
        return new BookingResource($booking);
    }
    public function destroy($id)
    {
        $booking = Booking::find($id);
        $event = Event::find($booking->event_id);
        $event->available_seats += $booking->seats;
        $event->save();
        $booking->delete();
        return response()->json([
            'message' => 'Booking deleted successfully'
        ], 200);
    }
}
