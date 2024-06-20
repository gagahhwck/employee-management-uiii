@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-style')
<style>
  .profile-pic {
    width: 150px; /* adjust as needed */
    height: 150px; /* adjust as needed */
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
  }

  .radius-10 {
    border-radius: 10px;
  }
</style>
@endsection

@section('page-script')
    <script>
      $(document).ready(function(){
        ajax_submit('#form-address', (response) => location.reload());
        ajax_submit('#form-contact', (response) => location.reload());
        $(".add-address").click(function() {
          $("#id").val($(this).data('id'));
          $("#addressType").val('');
          $("#country").val('');
          $("#province").val('');
          $("#form-address").attr('action', $(this).data('action'));
          $("[name='_method']").val("POST");
          $("#canvasAddressLabel").html('Add Employee Address');
          $('#button').addClass('btn btn-primary');
          $('#button').html('Submit');
        });

        $(".add-contact").click(function() {
          $("#id").val($(this).data('id'));
          $("#contactType").val('');
          $("#class").val('');
          $("#country").val('');
          $("#province").val('');
          $("#subgroup").val('');
          $("#sub_subgroup").val('');
          $("#status").val('');
          $("#form-contact").attr('action', $(this).data('action'));
          $("[name='_method']").val("POST");
          $("#canvasContactSocialLabel").html('Add Employee Contacts and Social Media');
          $('#button').addClass('btn btn-primary');
          $('#button').html('Submit');
        });

        $('#addressType').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: '#canvasAddress',
          url: apiUrl + '/80b547d161bb166ec6c32e97bf639ef7',
          callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.id,
                  text: item.detail_name,
              }
          })
        }));

        $('#country').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: '#canvasAddress',
          url: apiUrl + '/06438e76eea47b9bf69ba2fcb1e2cb58',
          callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.countryid,
                  text: item.countryname,
              }
          })
        }));

        $('#province').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: '#canvasAddress',
          url: apiUrl + '/6149250ac4ddaeec48682e5dd95e97ba',
          callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.provinceid,
                  text: item.provincename,
              }
          })
        }));

        $('#province').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: '#canvasAddress',
          url: apiUrl + '/6149250ac4ddaeec48682e5dd95e97ba',
          callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.provinceid,
                  text: item.provincename,
              }
          })
        }));

        $('#city').select2(data_select2({
          placeholder: 'Select',
          dropdownParent: '#canvasAddress',
          url: apiUrl + '/f4968a236a3e8567e6997f48bbf47410',
          callback: (response) => response.Data.map(function(item) {
              return {
                  id: item.cityregionid,
                  text: item.cityregionname,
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
      <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Employee Personal Data') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <div class="row mb-5">
      <div class="col-md-2 text-center">
        <img src="{{ $personal->photo_url ? $personal->photo_url : asset(Storage::url('noavatar.png'))}}" alt="{{ $personal->photo_url ? minio_url($personal->photo_url) : asset(Storage::url('noavatar.png')) }}" class="img-fluid profile-pic">
      </div>
      <div class="col-md-6">
        <p class="fs-3 fw-bold mb-0">{{ ucwords($personal->fullname) }}</p>
        <p class="mb-0">{{ $personal->employee_identity_number }}</p>
        <p class="mb-0">{{ $personal->positionname }}</p>
        <div class="row mb-2">
          <div class="col">
            <div class="d-inline-block">
              {{ $personal->employee_status }}
            </div>
          </div>
          <div class="col">
            <div class="d-inline-block">
              <a href="{{ route('employment-status.data-status-pegawai.index') }}">{{ lang('Show History') }}</a>
            </div>
          </div>
        </div>
        <p>
          @php
            $work_start_date = Carbon\Carbon::parse($personal->work_start_date)->diff(Carbon\Carbon::now());
            echo lang('PERIOD OF EMPLOYMENT').' '. (session('locale') == 'id' ? $work_start_date->y . ' TAHUN ' . $work_start_date->m . ' BULAN ' . $work_start_date->d . ' HARI' : $work_start_date->y . ' YEAR ' . $work_start_date->m . ' MONTH ' . $work_start_date->d . ' DAY')
          @endphp
        </p>
      </div>
      <div class="col-md-4 text-end">
        {{-- <a href="{{ route('data-pribadi-pegawai.show', $personal->employee_identity_number) }}" data-bs-toggle="tooltip" title="Open CV">
          <i class="text-primary fas fa-file fa-xl me-3"></i>
        </a> --}}
        <a href="{{ route('data-pribadi-pegawai.edit', $personal->employee_identity_number) }}" data-bs-toggle="tooltip" title="Edit Personal Data">
          <i class="text-warning fas fa-user-edit fa-xl me-3"></i>
        </a>
      </div>
    </div>
    <hr>
    <div class="d-flex justify-content-between px-5 py">
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Years') }}">
        <i class="fa-solid fa-cake-candles fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->age ? Carbon\Carbon::parse($personal->birthdate)->diff(Carbon\Carbon::now())->y .' '. strtoupper(lang('Years')) : '-'}}</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
        <i class="fa-solid fa-users fa-2xl"></i>
        <p class="fs-normal my-2">{{ $personal->employmentcategoryname ? $personal->employmentcategoryname : '-' }}</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Employee Status') }}">
        <i class="fa-solid fa-user-graduate fa-2xl"></i>
        <p class="fs-normal my-2">@if($graduate){{ $graduate->school_name .' - '. strtoupper($graduate->program_name) }}@endif</p>
      </div>
      <div class="text-center" data-bs-toggle="tooltip" title="{{ lang('Inpassing') }}">
        <i class="fa-solid fa-ranking-star fa-2xl"></i>
        <p class="fs-normal my-2">{{ $rank == null ? '-' : $rank->employmentrankname }}</p>
      </div>
    </div>
    <hr class="border-bottom border-1">
    <div>
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-personal-data">{{ lang('Personal Data') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-contact">{{ lang('Contact') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-education">{{ lang('Education') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-bank-account">{{ lang('Bank Account') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-family">{{ lang('Family') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-personal-data" role="tabpanel">
          @include('content.personal-employee.tabs.personal-data')
        </div>
        <div class="tab-pane fade" id="navs-contact" role="tabpanel">
          @include('content.personal-employee.tabs.contact-data')
        </div>
        <div class="tab-pane fade" id="navs-education" role="tabpanel">
          @include('content.personal-employee.tabs.education-data')
        </div>
        <div class="tab-pane fade" id="navs-bank-account" role="tabpanel">
          @include('content.personal-employee.tabs.bank-account-data')
        </div>
        <div class="tab-pane fade" id="navs-family" role="tabpanel">
          @include('content.personal-employee.tabs.family-data')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
