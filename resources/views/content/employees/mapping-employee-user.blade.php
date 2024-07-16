@extends('layouts/layoutMaster')

@section('title', lang('Mapping Employee User'))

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
<script>
  $(document).ready(function() {
    table_datatable('#table-employees', 0 ,'desc', 0);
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
      <a href="">{{ lang('Manage Employees') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="">{{ lang('Mapping Employee User') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Mapping Employees') }}
        </h5>
    </div>
    <div>
      <form>
        <div class="input-group">
            <a class="btn btn-primary" href="{{ route('data-pegawai.create') }}"><i class="fas fa-plus"></i> {{ lang('Add Data') }}</a>
        </div>
      </form>
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped" id="table-employees">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('NRP') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('Employee Classification Detail') }}</th>
              <th>{{ lang('Periode of Employment') }}</th>
              <th>{{ lang('Age') }}</th>
              <th>{{ lang('Active Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($response as $item)
            <tr>
              <td></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
