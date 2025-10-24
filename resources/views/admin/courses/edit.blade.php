@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="card my-4">
        <div class="card-header bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 px-3 d-flex justify-content-between align-items-center">
            <h6 class="text-white mb-0">Edit Course</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('courses.update', $course->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.courses.form', ['buttonText' => 'Update Course'])
            </form>
        </div>
    </div>
</div>
@endsection
