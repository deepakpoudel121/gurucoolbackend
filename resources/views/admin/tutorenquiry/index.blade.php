@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div
                        class="bg-gradient-dark shadow-dark border-radius-lg d-flex justify-content-between align-items-center pt-4 pb-3 px-3">
                        <h6 class="text-white text-capitalize mb-0">Booking Enquiries</h6>
                    </div>
                </div>

                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tutor Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User Name</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Scheduled Date</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($bookings as $key => $booking)
                                    <tr>
                                        <td class="ps-4">{{ $key + 1 }}</td>

                                        <td>
                                            <p class="text-xs text-secondary mb-0">
                                                {{ $booking->tutor->user->first_name ?? '—' }} {{ $booking->tutor->user->last_name ?? '' }}
                                            </p>
                                        </td>

                                        <td>
                                            <p class="text-xs text-secondary mb-0">
                                                {{ $booking->user->first_name ?? '—' }} {{ $booking->user->last_name ?? '' }}
                                            </p>
                                        </td>

                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $booking->scheduled_date }}</p>
                                        </td>

                                        <td class="text-center">
                                            @if($booking->status === 'approved')
                                                <span class="badge bg-success text-white px-2 py-1">Approved</span>
                                            @elseif($booking->status === 'pending')
                                                <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                            @elseif($booking->status === 'rejected')
                                                <span class="badge bg-danger text-white px-2 py-1">Rejected</span>
                                            @else
                                                <span class="badge bg-secondary text-white px-2 py-1">{{ ucfirst($booking->status ?? '—') }}</span>
                                            @endif
                                        </td>

                                        <td class="align-middle text-center">
                                            <p class="text-xs text-secondary mb-0">
                                                {{ $booking->created_at->format('Y-m-d H:i A') }}
                                            </p>
                                        </td>

                                        <td class="align-middle text-center">
                                            <a href="{{ route('tutorsbookinginquiry.show', $booking->id) }}"
                                               class="text-info font-weight-bold text-xs me-2">
                                                View
                                            </a>

                                            <form action="{{ route('tutorsbookinginquiry.destroy', $booking->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-danger font-weight-bold text-xs border-0 bg-transparent"
                                                        onclick="return confirm('Are you sure you want to delete this booking?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-secondary py-3">
                                            No booking enquiries found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="p-3">
                            {{ $bookings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
