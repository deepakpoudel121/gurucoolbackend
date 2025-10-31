
@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="card my-4">
        <div class="card-header bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 px-3 d-flex justify-content-between align-items-center">
            <h6 class="text-white mb-0">Add New Lesson</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('lessons.store') }}" method="POST">
                @include('admin.lessons.form', ['buttonText' => 'Create Course'])
            </form>
        </div>
    </div>
</div>
@endsection
