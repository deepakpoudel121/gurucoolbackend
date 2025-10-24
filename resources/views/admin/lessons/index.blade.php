@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div
                class="bg-gradient-dark shadow-dark border-radius-lg d-flex justify-content-between align-items-center pt-4 pb-3 px-3">
                <h6 class="text-white text-capitalize mb-0">Lessons</h6>
                <a href="{{ route('lessons.create') }}" class="btn btn-light btn-sm text-dark font-weight-bold">
                    + Create
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Order</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lessons as $lesson)
                        <tr>
                            <td>{{ $lesson->title }}</td>
                            <td>{{ $lesson->course?->title ?? '—' }}</td>
                            <td>{{ ucfirst($lesson->lesson_type) }}</td>
                            <td>{{ $lesson->duration_minutes }} min</td>
                            <td>{{ $lesson->order_index }}</td>
                            <td class="text-center">
                                <a href="{{ route('lessons.edit', $lesson->id) }}" class="text-secondary me-2">Edit</a>
                                <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger border-0 bg-transparent"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary">No lessons found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $lessons->links() }}
            </div>
        </div>
    </div>
</div>
@endsection