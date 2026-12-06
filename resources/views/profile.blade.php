@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="text-center mb-4">
                <i class="bi-person-circle" style="font-size: 3rem;"></i>
            </div>
            <div class="mb-3">
                <small class="fw-bold d-block">Name</small>
                {{ Auth::user()->name }}
            </div>
            <div>
                <small class="fw-bold d-block">Email</small>
                {{ Auth::user()->email }}
            </div>
        </div>
    </div>
</div>
@endsection
