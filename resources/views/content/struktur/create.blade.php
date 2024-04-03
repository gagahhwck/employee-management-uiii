@extends('layouts/layoutMaster')
@section('title', lang('Employee Position Data'))

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('page-script')
<script>
  $('document').ready(function(){
    $('#employeeList').select2(data_select2({
      placeholder: 'Select',
      url: apiUrl + '/77a5b48a29591d1639eb4d02ed7fc07b',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.employee_identity_number,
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
      <a href="javascript:void(0);">{{ lang('Organizational Structure') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Position Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline border-bottom mb-3">
    <div><a class="btn btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">Back</a></div>
    <div><a class="btn btn-primary" href="">{{ lang('View Employee Position History') }}</a></div>
  </div>
  <div class="card-body">
    <div class="mb-3">
      <label class="form-label">{{lang('Employee Name')}} <span class="text-danger">*</span></label>
      <select class="form-select" name="" id="employeeList"></select>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label">{{lang('NRP')}}</label>
          <input class="form-control" type="text" id="nrp" placeholder="{{ lang('NRP') }}" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{lang('Position')}}</label>
          <input class="form-control" type="text" id="employeePosition" placeholder="{{ lang('Position') }}" readonly>
        </div>
      </div>
      <div class="col-md-6">
        <div class="mb-3">
          <label class="form-label">{{lang('Employee Classification Details')}}</label>
          <input class="form-control" type="text" id="employeeClassification" placeholder="{{lang('Employee Classification Details')}}"  readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">{{lang('Work Location')}}</label>
          <input class="form-control" type="text" id="workLocation" placeholder="{{lang('Work Location')}}" readonly>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
