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
</style>

@endsection


@section('content')
<div class="fs-5">{{ lang('Employee Personal Data') }}</div>
<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-3 col-sm-12">
        <div class="container-fluid profile-container">
          <img src="{{ (session('user')->mapping_employee_user->employee->photo_url) }}" alt="Profile Picture" class="profile-img">
        </div>
      </div>
      <div class="col-md-9 col-sm-12">
        <p class="fs-4 fw-bold">{{ session('user')->mapping_employee_user->employee->fullname ?? '-' }}{{ (session('user')->mapping_employee_user->employee->back_title) ? ',' : '' }} {{ (session('user')->mapping_employee_user->employee->back_title) }}</p>
        <p class="fs-4 fw-light">{{ session('user')->mapping_employee_user->employee_identity_number ?? '-' }}</p>
        <p class="fs-4"></p>
      </div>
    </div>
  </div>
</div>
@endsection
