@extends('layouts/layoutMaster')
@section('title', lang('Employee Personal Data'))

@section('page-style')
<style>
  .profile-container {
    justify-content: center;
    align-items: center;
  }

  .profile-img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #fff;
  }

  .btn-circle {
  width: 50px;
  height: 50px;
  padding: 10px 16px;
  font-size: 18px;
  line-height: 1.33;
  border-radius: 25px;
}
</style>

@endsection


@section('content')
<div class="row justify-content-between">
  <div class="col-md-6">
    <div class="float-start">{{ lang('Employee Personal Data') }}</div>
  </div>
  <div class="col-md-6">
    <nav aria-label="breadcrumb" class="float-end">
      <ol class="breadcrumb breadcrumb-style1">
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">{{ lang('Home') }}</a>
        </li>
        <li class="breadcrumb-item">
          <a href="javascript:void(0);">{{ lang('Employee Data') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ lang('Employee Personal Data') }}</li>
      </ol>
    </nav>
  </div>
</div>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-3 col-sm-12">
        <div class="container-fluid profile-container">
          <img src="{{ (session('user')->mapping_employee_user->employee->photo_url) }}" alt="Profile Picture" class="profile-img">
        </div>
      </div>
      <div class="col-md-7 col-sm-12">
        <p class="fs-4 fw-bold mb-0">{{ session('user')->mapping_employee_user->employee->fullname ?? '-' }}{{ (session('user')->mapping_employee_user->employee->back_title) ? ',' : '' }} {{ (session('user')->mapping_employee_user->employee->back_title) }}</p>
        <p class="fs-4 fw-light mb-0">{{ session('user')->mapping_employee_user->employee_identity_number ?? '-' }}</p>
        <p class="fs-5 fw-light">{{ session('user')->mapping_employee_user->employee->position_history->position->detail_name ?? '-' }}</p>
        {{-- <p class="fs-5 fw-light">{{ session('user')->mapping_employee_user->employee->position_history-> }}</p> --}}
      </div>
      <div class="col-md-2">
        <div class="row g-0">
          <div class="col">
            <a class="btn btn-primary btn-circle" href="">
              <i class="fa-solid fa-file"></i>
            </a>
          </div>
          <div class="col">
            <a class="btn btn-warning btn-circle" href="">
              <i class="fa-solid fa-wrench"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
    <hr>
  </div>
</div>
@endsection
