@extends('layouts.layoutMaster')

@section('title', lang('Historical Data Approval'))

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css')}}">
<!-- Form Validation -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-style')
@endsection

@section('page-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script>
  $('document').ready(function(){
    $('#WorkLocation').select2(data_select2({
        placeholder: 'Select Work Location',
        url: "{{ config('api.ema') }}" + '/64d4f7003b9cc79b015f2abad3be857d/0/0/0/1',
        callback: (response) => response.data.map(function(item) {
            return {
                id: item.worklocationid,
                text: item.name,
            }
        })
    }));
  });
</script>
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0);">{{ lang('Employment Status') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('employment-status.approval-history') }}">{{ lang('Historical Data Approval') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-employee-classification-details">{{ lang('Employee Classifications Details') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-academic-position">{{ lang('Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-inpassing-promotion">{{ lang('Inpassing and Promotion') }}</button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-employee-classification-details" role="tabpanel">
          @include('content.employment-status.navs.employee-classification-details')
        </div>
        <div class="tab-pane fade" id="navs-academic-position" role="tabpanel">
          @include('content.employment-status.navs.academic-position')
        </div>
        <div class="tab-pane fade" id="navs-inpassing-promotion" role="tabpanel">
          @include('content.employment-status.navs.inpassing-and-promotion')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
