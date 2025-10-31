<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TutorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->user->first_name ?? '',
            'last_name' => $this->user->last_name ?? '',
            'full_name' => trim(($this->user->first_name ?? '') . ' ' . ($this->user->last_name ?? '')),
            'email' => $this->user->email ?? '',
            'photo' => $this->profile_video_url ?? null,
            'bio' => $this->bio,
            'qualifications' => $this->qualifications,
            'years_of_experience' => $this->years_of_experience,
            'hourly_rate' => $this->hourly_rate,
            // 'profile_video_url' => $this->profile_video_url,
            'is_verified' => $this->is_verified,
            'average_rating' => $this->average_rating,
            'total_sessions' => $this->total_sessions,
            'created_at' => $this->created_at,

            
        ];
    }
}
