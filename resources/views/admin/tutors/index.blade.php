@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div
                        class="bg-gradient-dark shadow-dark border-radius-lg d-flex justify-content-between align-items-center pt-4 pb-3 px-3">
                        <h6 class="text-white text-capitalize mb-0">Tutors</h6>
                        <a href="{{ route('tutors.create') }}" class="btn btn-light btn-sm text-dark font-weight-bold">
                            + Create
                        </a>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">
                                        User</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Experience</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Hourly Rate</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Rating</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Sessions</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Status</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tutors as $tutor)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ $tutor->user->name ?? 'N/A' }}</h6>
                                                    <p class="text-xs text-secondary mb-0">{{ $tutor->user->email ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $tutor->years_of_experience }} years</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">${{ number_format($tutor->hourly_rate, 2) }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ number_format($tutor->average_rating, 1) }}/5</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $tutor->total_sessions }}</p>
                                        </td>
                                        <td>
                                            <span class="badge badge-sm {{ $tutor->is_verified ? 'bg-gradient-success' : 'bg-gradient-secondary' }}">
                                                {{ $tutor->is_verified ? 'Verified' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('tutors.edit', $tutor->id) }}"
                                                class="text-secondary font-weight-bold text-xs me-3">
                                                Edit
                                            </a>
                                            <form action="{{ route('tutors.destroy', $tutor->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-danger font-weight-bold text-xs border-0 bg-transparent"
                                                    onclick="return confirm('Are you sure you want to delete this tutor?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-secondary py-3">No tutors found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 pt-3">
                        {{ $tutors->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection