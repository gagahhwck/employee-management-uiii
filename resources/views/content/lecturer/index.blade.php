@extends('layouts.layoutMaster')
@section('title', lang('Manage Lecturer'))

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
@endsection

@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    <li class="breadcrumb-item">
      <a href="{{ route('home') }}">{{ lang('Home') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="">{{ lang('Manage Lecturer') }}</a>
    </li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
        <h5>
            {{ lang('Manage Lecturer') }}
        </h5>
    </div>
    <div>
      @permission('ema.admin-lecturer-store')
      <a class="btn btn-sm btn-primary" href="{{ route('data-pegawai.create') }}" data-bs-toggle="tooltip" title="Add Lecturer">{{ lang('Add Data') }}</a>
      @endpermission
    </div>
  </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered ">
          <thead class="table-dark">
            <tr>
              <th>{{ lang('No Registration') }}</th>
              <th>{{ lang('NUPTK') }}</th>
              <th>{{ lang('Fullname') }}</th>
              <th>{{ lang('NIP') }}</th>
              <th>{{ lang('Position') }}</th>
              <th>{{ lang('Employee Classification') }}</th>
              <th>{{ lang('Rank') }}</th>
              <th>{{ lang('Status') }}</th>
              <th>{{ lang('Action') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($response->data as $item)
            <tr>
              <td></td>
              <td></td>
              <td>{{ $item->fullname }}</td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
              <td></td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="text-center">{{ lang('No Data Available') }}</td>
            </tr>
            @endforelse
          </tbody>
        </table>
        <div class="card-footer clearfix py-0">
          @include('_partials.pagination', ['paginator' => $response])
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
