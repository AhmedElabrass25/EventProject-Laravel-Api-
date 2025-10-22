<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => 'booking_' . $this->id,
            'user_id' => $this->user_id,
            'event_id' => $this->event_id,
            'seats' => $this->seats,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'user' => $this->user,
            'event' => new EventResource($this->event),
            'created_at' => $this->created_at->diffForHumans(),
            'updated_at' => $this->updated_at->diffForHumans(),
        ];
    }
}
