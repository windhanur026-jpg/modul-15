@extends('layouts.app')

@section('content')
    <div class="container-sm mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="p-5 bg-light rounded-3 border">
                    <div class="text-center mb-4">
                        <i class="bi-person-circle fs-1"></i>
                        <h4>My Profile</h4>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted">Nama</small>
                        <h5>{{ Auth::user()->name }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Email</small>
                        <h5>{{ Auth::user()->email }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
