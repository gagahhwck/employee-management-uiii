@extends('layouts.layoutMaster')

@section('title', lang('Employee Attendance'))

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
@endsection

@section('page-style')
    <style>
        .image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease-in-out;
        }

        .image:hover {
            box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('page-script')
<script>
  $(document).ready(function() {
      ajax_submit("#form-present", (response) => location.reload());
      ajax_submit("#sisa-cuti", (response) => {});
      ajax_remove(".btnRemove", (response,btn) => location.reload());
      $('#checkIn').hide();
      $('#checkOut').hide();
      $('#present_status_id').on('change', function() {
          if ($(this).val() == '9' || $(this).val() == '11' || $(this).val() == '7') {
              $('#checkIn').show();
              $('#checkOut').show();
          } else {
              $('#checkIn').hide();
              $('#checkOut').hide();
          }
      });
      $('.btn-add').on('click', function(event) {
          event.preventDefault();
          $('#present-modal').modal('show');
          $("#_method").val('POST');
          $("#date").attr('disabled',false);
          $('#form-present').attr('action', "{{ config('api.sipres') }}" + "/presents");
          $("#presentLabel").html('Add Present');
          $('#btn-submit').html(`{{ lang('Save') }}`);
          $('#btn-submit').addClass('btn-primary');
      });
      $('.btn-edit').on('click', function(event) {
          event.preventDefault();
          let id = $(this).data('id');
          $("#_method").val('POST');
          $("#presentLabel").html('Edit Present');
          $('#form-present').attr('action', "{{ config('api.sipres') }}" + "/presents-update/" + id);
          $('#present-modal').modal('show');
          $("#date").attr('disabled',true);
          $('#date').val($(this).data("date"));
          $('#present_status_id').val($(this).data("present_status_id"));
          $('#btn-submit').html(`{{ lang('Update') }}`);
          $('#btn-submit').addClass('btn-warning');
          if ($(this).data("present_status_id") == '9' || $(this).data("present_status_id") == '11' || $(this).data("present_status_id") == '7') {
              $('#checkIn').show();
              $('#checkOut').show();
          } else {
              $('#checkIn').hide();
              $('#checkOut').hide();
          }
          $('#check_in').val($(this).data("check_in"));
          $('#check_out').val($(this).data("check_out"));
      });
      $("#btn-submit").click(() => $("#present-modal").modal('hide'));
      $("#modal-present-close").click(() => $("#present-modal").modal('hide'));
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
      <a href="javascript:void(0);">{{ lang('Employee Attendance') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('attendance.employee-present') }}">{{ lang('Attendance') }}</a>
    </li>
    <li class="breadcrumb-item active">
      <a href="{{ route('presents.user', $data->user->username) }}">{{ lang('Detail').' '.$data->user?->mapping_employee_user?->employee?->fullname ?? '' }}</a>
    </li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-body">
    <div class="table-responsive mt-3">
        @permission('sipres.absent.sisa-cuti')
            <form id="sisa-cuti" class="d-inline" action="{{ api_url('sipres', '/absents-user/'.$data->user->id. '/sisa-cuti') }}" method="POST">
        @endpermission
        <table class="table">
          <tbody>
              <tr>
                  <td style="width: 100px">NRP</td>
                  <td>: {{ $data->user->mapping_employee_user ? ($data->user->mapping_employee_user->employee ? ($data->user->mapping_employee_user->employee->employment_status_history ? $data->user->mapping_employee_user->employee->employment_status_history->employee_identify_number : '-') : '-') : '-' }}</td>
              </tr>
              <tr>
                  <td>{{ lang('Name') }}</td>
                  <td>: {{ $data->user->name }}</td>
              </tr>
              <tr>
                  <td class="align-middle">{{ lang('Remaining').' '.lang('Leave') }}</td>
                  <td>
                      @permission('sipres.absent.sisa-cuti')
                          <div class="input-group" style="width: 80px;">
                              <input type="number" style="" class=" form-control form-control-sm" name="sisa_cuti" id="sisa_cuti" value="{{ $data->user->sisa_cuti }}">
                              <div class="input-group-append">
                                  <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                              </div>
                          </div>
                      @else
                      : {{ $data->user->sisa_cuti }}
                      @endpermission
                  </td>
              </tr>
              <tr>
                  <td class="align-middle">{{ lang('Remaining').' '.lang('leave').' '.lang('Last').' '.lang('Year') }}</td>
                  <td>
                      @permission('sipres.absent.sisa-cuti')
                          <div class="input-group" style="width: 80px;">
                              <input type="number" style="" class=" form-control form-control-sm" name="sisa_cuti_tahun_lalu" id="sisa_cuti_tahun_lalu" value="{{ $data->user->sisa_cuti_tahun_lalu }}">
                              <div class="input-group-append">
                                  <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                              </div>
                          </div>
                      @else
                      : {{ $data->user->sisa_cuti_tahun_lalu }}
                      @endpermission
                  </td>
              </tr>
          </tbody>
        </table>
        @permission('sipres.absent.sisa-cuti')
            </form>
        @endpermission
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5>{{ lang('Present') }}</h5>
    </div>
    <div>
        @permission('sipres.present.store')
          <button title="Add Present" type="button" class="btn-add btn btn-sm btn-primary">
            <i class="fas fa-plus"></i>
          </button>
        @endpermission
        @permission('sipres.present.excel')
          <a target="_blank" href="{{ route('attendance.excel-user', $data->user->username) }}?month={{ request('month', date('Y-m')) }}" class="btn btn-sm btn-success">
              <i class="fas fa-download"></i>
          </a>
        @endpermission
    </div>
  </div>
  <div class="card-body">
    <form class="mb-3">
        <div class="form-group row mb-3 ">
            <label for="month" class="col-form-label form-control-label col-sm-2">Month</label>
            <div class="input-group col-sm-10">
                <input type="month" class="form-control" name="month" id="month" value="{{ request('month', date('Y-m')) }}">
                <div class="input-group-append">
                    <button class="btn btn-outline-primary" type="submit" style="z-index: 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
          <thead>
              <tr>
                  <th>{{ lang('Date') }}</th>
                  <th>{{ lang('Type Present') }}</th>
                  <th>{{ lang('Check In') }}</th>
                  <th>{{ lang('Check Out') }}</th>
                  <th>{{ lang('Working Hours') }}</th>
                  <th>{{ lang('Action') }}</th>
              </tr>
          </thead>
          <tbody>
              @forelse ($data->presents as $present)
                  <tr>
                      <td>
                          <div class="d-inline-flex">
                              <a href="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" data-fancybox class="avatar me-3">
                                  <img alt="Image placeholder" src="{{ $present->photo_url ? minio_url($present->photo_url) : 'https://sso.uiii.ac.id/storage/noavatar.png' }}" class="rounded-circle" style="object-fit:cover; object-position: top">
                              </a>
                              <div class="align-self-center">
                                  {{ hari(date('N', strtotime($present->date))) }}, {{ tgl($present->date) }}
                              </div>
                          </div>
                      </td>
                      <td>{{ $present->present_status->name }}</td>
                      @if ($present->check_in)
                          <td>
                              <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_in)) }}">
                                {{ date('H:i:s', strtotime($present->check_in)) }}
                              </a>
                          </td>
                      @else
                          <td>-</td>
                      @endif
                      @if($present->check_out)
                          <td>
                              <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ str_replace('[', '', str_replace(']','', $present->point_check_out)) }}">
                                {{ date('H:i:s', strtotime($present->check_out)) }}
                              </a>
                          </td>
                          <td>{{ $present->working_hours_frmtd }}</td>
                      @else
                          <td>-</td>
                          <td>-</td>
                      @endif
                      <td>
                          @permission('sipres.present.store')
                            <button type="button" class="btn-edit btn" title="edit"
                                data-id="{{ $present->id }}"
                                data-date="{{ $present->date }}"
                                data-present_status_id="{{ $present->present_status_id }}"
                                data-check_in="{{ $present->check_in ? date('H:i:s',strtotime($present->check_in)) : '' }}"
                                data-check_out="{{ $present->check_out ? date('H:i:s',strtotime($present->check_out)) : '' }}"
                            >
                                <i class="text-warning far fa-edit"></i>
                            </button>
                          @endpermission
                          @permission('sipres.present.destroy')
                            <button type="button" data-url="{{ api_url('sipres', '/presents/'. $present->id) }}" class="btn px-0 btnRemove" title="Hapus"><i class="text-danger fas fa-trash"></i></button>
                          @endpermission
                      </td>
                  </tr>
              @empty
                <tr>
                    <td colspan="6" class="text-center">No Data</td>
                </tr>
              @endforelse
          </tbody>
      </table>
  </div>
</div>

@permission('sipres.present.store')
  <div class="modal fade" id="present-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="presentLabel">{{ lang('Add').' '.lang('Present') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="form-present" action="{{ api_url('sipres', '/presents') }}" method="post">
            @csrf
            <input type="hidden" id="_method" name="_method" value="POST">
            <div class="modal-body">
                <input type="hidden" name="user_id" value="{{ $data->user->username }}">
                <div class="form-group row">
                    <label for="date" class="col-form-label form-control-label col-sm-3">{{ lang('Date') }}</label>
                    <div class="col-sm-9">
                        <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
                        <span class="invalid-feedback" role="alert"></span>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="present_status_id" class="col-form-label form-control-label col-sm-3">{{ lang('Type Present') }}</label>
                    <div class="col-sm-9">
                        <select class="form-control" name="present_status_id" id="present_status_id">
                            @foreach ($data->present_by_status as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                        <span class="invalid-feedback" role="alert"></span>
                    </div>
                </div>
                <div class="form-group row" id="checkIn">
                    <label for="check_in" class="col-form-label form-control-label col-sm-3">{{ lang('Check In') }}</label>
                    <div class="col-sm-9">
                        <input type="time" step="1" name="check_in" id="check_in" class="form-control">
                        <span class="invalid-feedback" role="alert"></span>
                    </div>
                </div>
                <div class="form-group row" id="checkOut">
                    <label for="check_out" class="col-form-label form-control-label col-sm-3">{{ lang('Check Out') }}</label>
                    <div class="col-sm-9">
                        <input type="time" step="1" name="check_out" id="check_out" class="form-control">
                        <span class="invalid-feedback" role="alert"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-submit" type="submit" class="btn"></button>
            </div>
        </form>
      </div>
    </div>
  </div>
@endpermission
@endsection
