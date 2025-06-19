@extends('layouts.layoutMaster')

@section('title', lang('Employee Position Data'))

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

@section('page-style')
@endsection

@section('page-script')
@include('content.employment-position.scripts')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style">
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
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <a class="btn btn-sm btn-secondary" href="{{ route('organizational-structure.struktur-organisasi') }}">{{ lang('Back') }}</a>
    </div>
    <div>
      <a class="btn btn-sm btn-primary disabled" id="employeePositionHistory" href="">{{ lang('View Employee Position History') }}</a>
    </div>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header border-bottom mb-3 pb-3">
        <h5 class="mb-0">{{ lang('Employee Data') }}</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="employee-list col-md-6 col-md-12">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Name') }} <span class="text-danger">*</span></label>
              <select class="form-select" id="employees"></select>
            </div>
          </div>
          <div class="structural-position col-md-6 d-none">
            <div class="mb-3">
              <label class="form-label">{{ lang('Structural Position') }} <span class="text-danger">*</span></label>
              <input class="form-control" type="text" id="structural-position" readonly>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('NRP') }}</label>
              <input type="text" class="form-control employee-nrp" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Position') }}</label>
              <textarea class="form-control employee-position" readonly></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">{{ lang('Employee Classification Details') }}</label>
              <input type="text" class="form-control employee-classification" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">{{ lang('Work Location') }}</label>
              <textarea class="form-control employee-work-location" readonly></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card expanded-card-trigger d-none mt-4">
      <ul class="nav nav-tabs tabs-line" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#homebase">{{ lang('Homebase') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#structure">{{ lang('Structure Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-academic" role="tab" data-bs-toggle="tab" data-bs-target="#functional-academic">{{ lang('Functional Academic Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link functional-employment" role="tab" data-bs-toggle="tab" data-bs-target="#functional">{{ lang('Functional Position') }}</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#delegation">{{ lang('Delegation') }}</button>
        </li>
      </ul>
      <div class="tab-content">
        {{-- HOMEBASE --}}
        <div class="tab-pane fade show active" id="homebase" role="tabpanel">
          @include('content.employment-position.navs.create-homebase')
        </div>
        {{-- STRUCTURE POSITION --}}
        <div class="tab-pane fade" id="structure" role="tabpanel">
          @include('content.employment-position.navs.create-structure')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional-academic" role="tabpanel">
          @include('content.employment-position.navs.create-functional-academic')
        </div>
        {{-- FUNCTIONAL POSITION --}}
        <div class="tab-pane fade" id="functional" role="tabpanel">
          @include('content.employment-position.navs.create-functional')
        </div>
        {{-- DELEGATION --}}
        <div class="tab-pane fade" id="delegation" role="tabpanel">
          @include('content.employment-position.navs.create-delegation')
        </div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL HOMEBASE EVIDANCE --}}
@include('content.employment-position.modals.homebase-evidance')

{{-- FUNCTIONAL ACADEMIC EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-ac-evidance')

{{-- FUNCTIONAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.functional-evidance')

{{-- STRUKTURAL EVIDANCE MODAL --}}
@include('content.employment-position.modals.struktural-evidance')

{{-- DELEGATION EVIDANCE MODAL --}}
@include('content.employment-position.modals.delegation-evidance')

@endsection
