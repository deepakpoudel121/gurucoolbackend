@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="card my-4">
        <div class="card-header bg-gradient-dark text-white">
            <h6 class="mb-0">Edit Lesson</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('lessons.update', $lesson->id) }}" method="POST">
                @method('PUT')
                @include('admin.lessons.form', ['buttonText' => 'Update Lesson'])
            </form>
        </div>
    </div>
</div>
@endsection
