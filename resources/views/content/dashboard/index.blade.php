@extends('layouts/layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')

@endsection

@section('vendor-script')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3">
    <div class="card-body">
      <span class="fs-3">Welcome to Employee Application</span>
      <p style="text-align:justify ">Application to manage main data for Education Staff and Lecturer employees at the Indonesian International Islamic University. This application includes personal data, employee work location, employment status, personal documents, filling in daily performance reports, and submitting leave and official travel documents. To use this application, we will immediately enter the method.</p>
        {{-- <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                    role="tab" aria-controls="home" aria-selected="true">
                    <i class="fas fa-chalkboard-teacher"></i>
                    {{ lang('business process') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button"
                    role="tab" aria-controls="contact" aria-selected="false">
                    <i class="fas fa-question-circle"></i>
                    {{ lang('Guide') }}
                </button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <h4></h4>
                <img class="img-fluid" src="{{ asset('image/probis-new.jpg') }}">
            </div>
            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                <div class="embed-responsive embed-responsive-1by1">
                    <iframe class="embed-responsive-item"
                        src="{{ asset('files/tutorial bikin lkh.pdf') }}" width="100%"
                        height="800px"></iframe>
                </div>
            </div>
        </div> --}}
    </div>
</div>
{{-- <div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <span class="fs-3">{{ lang("News UIII") }}</span>
        <p>{{ lang("No Data Available") }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <span class="fs-3">{{ lang("regulations that apply at UIII") }}</span>
        <p>{{ lang("No Data Available") }}</p>
      </div>
    </div>
  </div>
</div> --}}
@endsection


@section('page-script')

@endsection
