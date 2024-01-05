@extends('layouts/layoutMaster')

@section('title', lang('Manage Employees'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .pdf-body {
            background-image: url('/assets/img/loading.gif');
            background-repeat: no-repeat;
            background-position: center;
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
    <li class="breadcrumb-item active">
      <a href="{{ route('employee-data.data-pegawai') }}">{{ lang('Manage Employees') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-baseline">
        <div class="">
            <h5>
                {{ lang('Manage Employees') }}
            </h5>
        </div>
        <div class="">
            <form>
                <div class="input-group">
                  <input type="text" class="form-control" name="q" placeholder="Search"
                        value="{{ request()->q }}">
                  <button class="btn btn-outline-secondary" type="submit">
                      <i class="fas fa-search"></i>
                  </button>
                  <a class="btn btn-primary" href="{{ route('data-pegawai.create') }}">
                    <i class="fas fa-plus"></i>
                  </a>
              </div>
            </form>
        </div>
    </div>
    <div class="card-datatable table-responsive">
        <div class="table-responsive">
            <table class="table table-striped table-hover border-top">
                <thead class="table-dark">
                    <tr>
                      <th>{{ lang('Nrp') }}</th>
                      <th>{{ lang('Fullname') }}</th>
                      <th>{{ lang('Employee Classification Details') }}</th>
                      <th>{{ lang('Lecturer Code') }}</th>
                      <th>{{ lang('Period of Employment') }}</th>
                      <th>{{ lang('Age') }}</th>
                      <th>{{ lang('Active Status') }}</th>
                      <th>{{ lang('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-center" colspan="8">{{ lang('Data Not Found') }}</td>
                  </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- <div class="card-footer clearfix">
        @include('_partials.pagination', ['paginator' => $response])
    </div> --}}
</div>

@endsection
