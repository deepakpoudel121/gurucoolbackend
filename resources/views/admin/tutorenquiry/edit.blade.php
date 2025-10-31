@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Edit Booking Enquiry</h6>
                    </div>
                </div>

                <div class="card-body px-4 pb-3">
                    <form action="{{ route('tutorsbookinginquiry.update', $tutorBookingInquiry->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- Meeting Link --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Meeting Link</label>
                                <input type="url" name="meeting_link" class="form-control border px-3"
                                       placeholder="Enter meeting URL"
                                       value="{{ old('meeting_link', $tutorBookingInquiry->meeting_link ?? '') }}">
                                @error('meeting_link')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control border px-3" required>
                                    <option value="scheduled" {{ old('status', $tutorBookingInquiry->status ?? '') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="completed" {{ old('status', $tutorBookingInquiry->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $tutorBookingInquiry->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="no-show" {{ old('status', $tutorBookingInquiry->status ?? '') == 'no-show' ? 'selected' : '' }}>No Show</option>
                                </select>
                                @error('status')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn bg-gradient-dark">Update Booking</button>
                         
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
