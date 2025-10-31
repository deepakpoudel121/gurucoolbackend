<?php

namespace App\Http\Controllers;

use App\Models\TutorBookingInquiry;
use Illuminate\Http\Request;

class TutorBookingInquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    try {
      $bookings = TutorBookingInquiry::with(['user', 'tutor.user'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);


   
  
           
        return view('admin.tutorenquiry.index', compact('bookings'));
    } catch (\Exception $e) {
        \Log::error('Failed to fetch tutor booking inquiries: ' . $e->getMessage());

        return redirect()->back()->with('error', 'Unable to fetch tutor booking inquiries.');
    }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(TutorBookingInquiry $tutorBookingInquiry,$id)
    {
        $tutorBookingInquiry = TutorBookingInquiry::findOrFail($id);
        return view('admin.tutorenquiry.edit',compact('tutorBookingInquiry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
    $tutorBookingInquiry = TutorBookingInquiry::findOrFail($id);
    return view('tutorsbookinginquiry.edit', compact('tutorBookingInquiry'));
    }


   
    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, TutorBookingInquiry $tutorBookingInquiry,$id)
{


    
    $request->validate([
        'meeting_link' => 'nullable|url',
        'status' => 'required',
    ]);

    $tutorBookingInquiry = TutorBookingInquiry::findOrFail($id);
    $tutorBookingInquiry->update([
        'meeting_link' => $request->meeting_link,
        'status' => $request->status,
    ]);

    return redirect()->route('tutorsbookinginquiry.index')->with('success', 'Booking updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TutorBookingInquiry $tutorBookingInquiry)
    {
        //
    }
}