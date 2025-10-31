<?php


namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\TutorBookingMail;
use App\Models\TutorBookingInquiry;
use Illuminate\Support\Facades\Mail;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\TutorResource;
use App\Http\Resources\TutorBookingInquiryResource;


class BookingController extends Controller
{

public function storebooking(Request $request)
{
    try {
        $validated = $request->validate([
            'tutor_id' => 'required|uuid|exists:tutors,id',
            'user_id'  => 'required|uuid|exists:users,id',
            'date'     => 'required|string',
            'time'     => 'required|string',
        ]);

       
        $scheduledDateTime = $validated['date'] . ' ' . $validated['time'];

        $booking = TutorBookingInquiry::create([
            'tutor_id' => $validated['tutor_id'],
            'user_id' => $validated['user_id'],
            'scheduled_date' => $scheduledDateTime,
        ]);

        try {
            Mail::to($booking->user->email)->send(new TutorBookingMail($booking, 'student'));
            Mail::to($booking->tutor->email)->send(new TutorBookingMail($booking, 'tutor'));
        } catch (Exception $mailException) {
            Log::error('Email sending failed: ' . $mailException->getMessage());

            return response()->json([
                'success' => true,
                'message' => 'Booking saved successfully but email sending failed.',
                'data' => $booking,
                'error' => $mailException->getMessage(),
            ], 207);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking saved successfully and emails sent.',
            'data' => $booking,
        ], 201);

    } catch (Exception $e) {
        Log::error('Booking creation failed: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Booking could not be processed.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function getInquiryTutors($userId)
{
    try {
        $tutors = TutorBookingInquiry::with('tutor')->where('user_id', $userId)->where('status','scheduled')
           ->get();

        return response()->json([
            'success' => true,
            'data' => TutorBookingInquiryResource::collection($tutors),
        ]);
    } catch (Exception $e) {
        Log::error('Failed to retrieve inquired tutors: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Could not retrieve inquired tutors.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function getInquiryCompletedTutors($userId)
{
    try {
        $tutors = TutorBookingInquiry::with('tutor')->where('user_id', $userId)->where('status','completed')
           ->get();

        return response()->json([
            'success' => true,
            'data' => TutorBookingInquiryResource::collection($tutors),
        ]);
    } catch (Exception $e) {
        Log::error('Failed to retrieve inquired tutors: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Could not retrieve inquired tutors.',
            'error' => $e->getMessage(),
        ], 500);
    }
}



}