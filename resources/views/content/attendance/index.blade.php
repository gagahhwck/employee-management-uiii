@extends('layouts/layoutMaster')

@section('title', lang('Attendance'))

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
            $('#pdfModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget)
                var url = button.data('url')
                var modal = $(this)
                modal.find('#embed-pdf').attr('src', url)
            });
            $("#pdfModal").on('hidden.bs.modal', function() {
                $("#embed-pdf").attr('src', '');
            });
            ajax_remove('.remove', response => location.reload());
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
      <a href="javascript:void(0);">{{ lang('Employee Absents') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="javascript:void(0);">{{ lang('Attendance') }}</a>
    </li>
  </ol>
</nav>
<div class="card shadow h-100">
  <div class="card-header">
    <h5>
      {{ lang('Attendance') }}
  </h5>
  </div>
  <div class="card-body">
      <form class="mb-3" method="get">
          <div class="form-group row mb-3 ">
              <label for="month" class="form-control-label col-form-label col-sm-2">Month</label>
              <div class="input-group col-sm-10">
                  <input type="month" class="form-control" name="month" id="month" value="{{ request('month',date('Y-m')) }}">
                  <div class="input-group-append">
                      <button class="btn btn-outline-primary" type="submit" style="z-index: 0;">
                          <i class="fas fa-search"></i>
                      </button>
                  </div>
              </div>
          </div>
      </form>
      <div class="table-responsive">
          <table class="table">
              <thead class="table-dark">
                  <tr>
                      <th>{{ lang('Date') }}</th>
                      <th>{{ lang('Status') }}</th>
                      <th>{{ lang('Check In') }}</th>
                      <th>{{ lang('Check Out') }}</th>
                      <th>{{ lang('Count Hours') }}</th>
                  </tr>
              </thead>
              {{-- <tbody>
                  @if (count($response->presents) == 0)
                      <tr>
                          <td colspan="5" class="text-center">No data available</td>
                      </tr>
                  @else
                      @foreach ($response->presents as $present)
                          <tr>
                              <td>{{ date('d/m/Y', strtotime($present->date)) }}</td>
                              <td>{{ $present->present_status->name }}</td>
                              @if ($present->check_in)
                                  <td>{{ date('H:i:s', strtotime($present->check_in)) }}</td>
                              @else
                                  <td>-</td>
                              @endif
                              @if($present->check_out)
                                  <td>{{ date('H:i:s', strtotime($present->check_out)) }}</td>
                                  <td>{{ $present->working_hours_frmtd }}</td>
                              @else
                                  <td>-</td>
                                  <td>-</td>
                              @endif
                          </tr>
                      @endforeach
                  @endif
              </tbody> --}}
          </table>
      </div>
  </div>
</div>

@endsection
