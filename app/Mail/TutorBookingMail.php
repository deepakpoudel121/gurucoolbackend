<?php

namespace App\Mail;

use App\Models\TutorBookingInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TutorBookingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $recipientType; // 'tutor' or 'student'

    public function __construct(TutorBookingInquiry $booking, $recipientType)
    {
        $this->booking = $booking;
        $this->recipientType = $recipientType;
    }

    public function build()
    {
        $subject = $this->recipientType === 'tutor'
            ? 'New Tutoring Session Booking'
            : 'Your Tutoring Session Confirmation';

        return $this->subject($subject)
            ->view('emails.tutor_booking')
            ->with([
                'booking' => $this->booking,
                'recipientType' => $this->recipientType,
            ]);
    }
}
