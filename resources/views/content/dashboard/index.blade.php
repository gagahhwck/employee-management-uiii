@extends('layouts.layoutMaster')
@section('title', lang('Home'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item active">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
  </ol>
</nav>
@role('Admin OKH')
<div class="accordion mt-3 accordion-header-primary" id="accordionStyle1">
  <div class="card accordion-item active">
    <h2 class="accordion-header">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#attendance-according" aria-expanded="true">
        {{ lang('Attendance') }}
      </button>
    </h2>
    <div id="attendance-according" class="accordion-collapse collapse show" data-bs-parent="#accordionStyle1">
      <div class="accordion-body">
        @include('content.attendance.card')
      </div>
    </div>
  </div>
</div>
@endrole
@endsection
