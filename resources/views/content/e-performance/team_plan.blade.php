@extends('layouts.layoutMaster')

@section('title', lang('Team Performance Plan'))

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
<style>
  .custom-gap {
    gap: 10rem;
    margin-bottom: 10px;
  }
</style>
@endsection

@section('page-script')
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="javascript:void(0)">{{ lang('Performance Reports') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('performance-reports.e-performance.individual') }}">{{ lang('Employee Performance Plan') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('performance-reports.e-performance.team-plan') }}">{{ lang('Team Performance Plan') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="text-center">{{ lang('Team Performance Plan') }}</h5>
    <div class="d-flex custom-gap">
      <div>
        <label class="form-label">{{ lang('Periode') }}</label>
        <p class="text-primary">1 January 2025 - 30 June 2025</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Approach') }}</label>
        <p class="text-primary">{{ lang('Quantitative') }}</p>
      </div>
      <div>
        <label class="form-label">{{ lang('Status') }}</label>
        <p class="text-warning">{{ lang('Pending') }}</p>
      </div>
    </div>
    <div class="d-flex gap-2">
      <div class="mb-3">
        <label class="form-label">{{ lang('Status') }}</label>
        <select class="form-select">
          <option>{{ lang('All') }}</option>
          <option>{{ lang('Pending') }}</option>
          <option>{{ lang('Approved') }}</option>
          <option>{{ lang('Rejected') }}</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">{{ lang('Employee') }}</label>
        <select class="form-select" name="" id="">
          <option>{{ lang('All') }}</option>
        </select>
      </div>
    </div>
    <table class="table table-bordered mb-3">
      <thead class="text-center align-middle table-maritime">
        <tr>
          <th style="width: 10px;">{{ lang('No') }}</th>
          <th>NRP</th>
          <th>{{ lang('Employee') }}</th>
          <th>{{ lang('Status') }}</th>
          <th>{{ lang('Actions') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center">1</td>
          <td>123456</td>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name">
              <div class="avatar-wrapper">
                <div class="avatar me-2"></div>
              </div>
              <div class="d-flex flex-column">
                <span class="emp_name text-truncate">Yesus Kristus</span>
                <small class="emp_post text-truncate text-muted">Pelaksana Pada Pusat Teknologi dan Informasi</small>
              </div>
            </div>
          </td>
          <td class="text-warning text-center">{{ lang('Pending') }}</td>
          <td class="text-center" style="width: 130px;">
            <button class="btn px-0"><i class="text-primary fas fa-info-circle"></i></button>
            <button class="btn px-2"><i class="text-warning fas fa-edit"></i></button>
            <button class="btn px-0"><i class="text-danger fas fa-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="rhkModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="RhkForm" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">{{ lang('Add Result Work Plan') }}</h5>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ lang('Classification') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id=""></select>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Institution') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id=""></select>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Result Work Plan') }} <span class="text-danger">*</span></label>
            <textarea class="form-control" name="" id="" rows="5"></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">{{ lang('Institution') }} <span class="text-danger">*</span></label>
            <select class="form-select" name="" id=""></select>
            <div class="invalid-feedback"></div>
          </div>
          <div>
            <button class="btn btn-sm btn-primary" id="addIndicator" type="button"><i class="fas fa-plus me-1"></i> {{ lang('Add Indicator') }}</button>
          </div>
          <div id="indicator-item">
            <div class="indicator-item-row">
              <div class="indicator-aspect">
                <label class="form-label">{{ lang('Aspect') }} <span class="text-danger">*</span></label>
                <select class="form-select" name="" id=""></select>
              </div>
              <div class="indicator-name">
                <label class="form-label">{{ lang('Indicator') }} <span class="text-danger">*</span></label>
                <input class="form-control" type="text">
              </div>
              <div class="indicator-target">
                <label class="form-label">{{ lang('Target') }} <span class="text-danger">*</span></label>
                <div class="indicator-target-group">
                  <input class="form-control" type="text">
                  <select class="form-select" name="" id=""></select>
                </div>
              </div>
              <button class="btn btn-sm btn-danger remove-indicator" type="button"><i class="fas fa-trash"></i></button>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">{{ lang('Cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ lang('Save') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
