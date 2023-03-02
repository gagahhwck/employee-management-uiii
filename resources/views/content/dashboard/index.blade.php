@extends('layouts/layoutMaster')
@section('title', 'Dashboard')

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                        role="tab" aria-controls="home" aria-selected="true">
                        <i class="fas fa-chalkboard-teacher"></i>
                        business process
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button"
                        role="tab" aria-controls="contact" aria-selected="false">
                        <i class="fas fa-question-circle"></i>
                        Guide
                    </button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    {{-- <img class="img-fluid" src="{{ asset('image/probis-new.jpg') }}"> --}}
                    No Data
                </div>
                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="embed-responsive embed-responsive-1by1">
                        {{-- <iframe class="embed-responsive-item"
                            src="{{ asset('files/User-Manual-Employee-Management_old-admin-sdm.pdf') }}" width="100%"
                            height="800px"></iframe> --}}
                            No Data
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('page-script')

@endsection
