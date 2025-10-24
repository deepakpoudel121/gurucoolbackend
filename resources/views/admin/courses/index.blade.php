@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div
                        class="bg-gradient-dark shadow-dark border-radius-lg d-flex justify-content-between align-items-center pt-4 pb-3 px-3">
                        <h6 class="text-white text-capitalize mb-0">Courses</h6>
                        <a href="{{ route('courses.create') }}" class="btn btn-light btn-sm text-dark font-weight-bold">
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
                                        Title
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Instructor
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Category
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Price
                                    </th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Difficulty
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Status
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($courses as $course)
                                    <tr>
                                        <td class="ps-4">
                                            <h6 class="mb-0 text-sm">{{ $course->title }}</h6>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $course->instructor->name ?? '—' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $course->category->name ?? '—' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">${{ number_format($course->price, 2) }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ ucfirst($course->difficulty_level) }}</p>
                                        </td>
                                        <td class="align-middle text-center">
                                            @if($course->is_published)
                                                <span class="badge badge-sm bg-gradient-success">Published</span>
                                            @else
                                                <span class="badge badge-sm bg-gradient-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="{{ route('courses.edit', $course->id) }}"
                                                class="text-secondary font-weight-bold text-xs me-3">
                                                Edit
                                            </a>
                                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-danger font-weight-bold text-xs border-0 bg-transparent"
                                                    onclick="return confirm('Are you sure you want to delete this course?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-secondary py-3">No courses found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="p-3">
                            {{ $courses->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
