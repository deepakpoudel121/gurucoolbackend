@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div
                        class="bg-gradient-dark shadow-dark border-radius-lg d-flex justify-content-between align-items-center pt-4 pb-3 px-3">
                        <h6 class="text-white text-capitalize mb-0">Add New Category</h6>
                        <a href="{{ route('categories.index') }}"
                            class="btn btn-light btn-sm text-dark font-weight-bold">
                            ← Back
                        </a>
                    </div>
                </div>

                <div class="card-body px-4 pb-4">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @include('admin.categories.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection