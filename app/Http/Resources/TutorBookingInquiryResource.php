<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TutorBookingInquiryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'scheduled_date' => $this->scheduled_date,
            'meeting_link'   => $this->meeting_link,
            'status'         => $this->status,
            'created_at'     => $this->created_at->format('Y-m-d H:i A'),
            'tutor'          => new TutorResource($this->whenLoaded('tutor')),


        ];
    }
}