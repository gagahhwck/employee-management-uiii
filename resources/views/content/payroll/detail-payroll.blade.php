@extends('layouts/layoutMaster')
@section('title', lang('Detail Payroll'))


@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.css') }}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/jquery-fancybox/jquery.fancybox.js') }}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-style')

@endsection

@section('page-script')
@include('content.payroll.scripts')
<script>
  $('document').ready(function(){
    ajax_remove('.remove', response => location.reload());
    ajax_remove('.remove-periode', response => location.href = baseUrl + '/pengaturan-penggajian');

    $('.add-employee').click(function(){
      $('#nonEmployment').modal('show');
      $('.id-periode').val($(this).data('id_periode'));
      $('#employmentNrp').val('');
      $('#employmentFullname').val('');
      $('#employmentEmail').val('');
      $('#employmentRank').html('');
      $('#employmentPosition').html('');
      $('#employmentBankName').html('');
      $('#employmentAccountNumber').val('');
    });

    $('.import-paycut').click(function(){
      $('#paycutImportModal').modal('show');
    });

    $('#employmentRank').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: apiUrl + '/06142ac7337f51ef376672a4ffc45338/0/0/1',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.rankgroup,
              text: item.rankgroup + ' - ' + item.rankname,
          }
      })
    }));

    $('#employmentPositionCategory').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: apiUrl + '/d707940521a9c64579d7c70d7bf5089b',
      callback: (response) => response.data.map(function(item) {
        return {
          id: item.id,
          text: item.name,
        }
      })
    }));

    $("#employmentPositionCategory").change(function () {
      $('#employmentPosition').select2(data_select2({
        placeholder: 'Select',
        dropdownParent: "#nonEmployment",
        url: apiUrl + '/3dc0984f96abc8947f046c225c87e47e/0/0/' + $(this).val(),
        callback: (response) => response.data.map(function(item) {
          return {
            id: item.name,
            text: item.name,
          }
        })
      }));
    });

    $('#employmentBankName').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#nonEmployment",
      url: apiUrl + '/4f3a695ae6b42be415e9ffea41fa59a0',
      callback: (response) => response.Data.map(function(item) {
          return {
              id: item.bankname,
              text: item.bankname,
          }
      })
    }));

    $('#employeeLists').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#periodeEmployeeModal",
      url: apiUrl + '/employees?status_active=1',
      callback: (response) => response.data.map(function(item) {
          return {
            id: item.identity_card_number,
            text: item.fullname,
          }
      })
    }));

    $('#formPeriode').submit(function(e){
      e.preventDefault();
      if($('#employeeLists').val().length == 0 || $('#jadwal_pembayaran').val() == '') {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Please fill all required fields",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        const form = $(this);
        const formDataPeriode = new FormData();
        let schedule = $('#jadwal_pembayaran').val();
        let scheduleVarchar = schedule.toString();
        formDataPeriode.append('periode', $('#jadwal_pembayaran').val());
        formDataPeriode.append('jadwal_pembayaran', scheduleVarchar);
        formDataPeriode.append('keterangan', $('#keterangan').val());
        formDataPeriode.append('id', $('#periodeId').val());
        let employeeList = $('#employeeLists').val();
        employeeList.forEach(function(item){
          formDataPeriode.append('identity_card_number[]', item);
        });
        formDataPeriode.append('is_regular', 1);
        formDataPeriode.append('status', 0);
        formDataPeriode.append('_method', 'POST');
        loading();
        $.ajax({
          url: apiUrl + '/generate-payroll',
          type: 'POST',
          data: formDataPeriode,
          contentType: false,
          processData: false,
          success: function(response){
            Swal.close();
            $('#periodeModal').modal('hide');
            $('#loadingModal').modal('show');
            progress(response.log_generate.id);
          },
          error: function(res){
            Swal.close();
            $.each((JSON.parse(res.responseText).data), function(i, e) {
              toastr.error(e);
              if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
                $(form).find("[name='" + i + "']").addClass('is-invalid');
                $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
                if ($(form).find("[name='" + i + "']").is(':radio')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                    $(form).find("[name='" + i + "']").parent().parent()
                        .siblings(
                            '.invalid-feedback').html(e);
                }
                if (focus) {
                    $(form).find("[name='" + i + "']").focus();
                    focus = false;
                }
              }
            });
          }
        })
      }
    });

    function progress(id) {
      $.ajax({
        url: apiUrl + '/log-generate/'+ id,
        type: 'GET',
        success: function(response){
          console.log('response:' + response.data);
          console.log('ini jumlah: ' + response.data.jumlah);
          console.log('ini total:' + response.data.total);
          $('#progress').css('width', ((response.data.jumlah / response.data.total) * 100) + '%');
          if (response.data.status == 1 || response.data.status == 0) {
            progress(id);
          } else {
            $('#loadingModal').modal('hide');
            Swal.fire({
              position: "center",
              icon: "success",
              title: "Generate payroll success",
              showConfirmButton: false,
              timer: 1500
            });
            location.reload();
          }
        }
      });
    }

    $('#form-employment').submit(function(e){
      e.preventDefault();
      const form = $(this);
      const formEmployment = new FormData();
      formEmployment.append('nrp', $('#employmentNrp').val() ?? '');
      formEmployment.append('nama', $('#employmentFullname').val());
      formEmployment.append('user_id', $('#employmentEmail').val());
      formEmployment.append('golongan', $('#employmentRank').val().split('Gol, '));
      formEmployment.append('jabatan', $('#employmentPosition').val());
      formEmployment.append('bank', $('#employmentBankName').val());
      formEmployment.append('no_rekening', $('#employmentAccountNumber').val());
      formEmployment.append('periode_penggajian_id', $('.id-periode').val());
      Swal.fire({
        title: 'Please Wait !',
        html: 'Processing...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
      });
      $.ajax({
        url: apiUrl + "/penggajian",
        type: 'POST',
        data: formEmployment,
        contentType: false,
        processData: false,
        success: function(response) {
          Swal.close();
          Swal.fire({
            icon: "success",
            title: "Success",
            text: response.message,
            showConfirmButton: false,
            timer: 1500
          });
          $('#nonEmployment').modal('hide');
          location.reload();
        },
        error: function(response) {
          Swal.close();
          Swal.fire({
            icon: "error",
            title: "Error",
            text: JSON.parse(response.responseText).message,
            showConfirmButton: false,
            timer: 1500
          });
          $.each((JSON.parse(response.responseText).data), function(i, e) {
            toastr.error(e);
            if (!$(form).find("[name='" + i + "']").hasClass('is-invalid')) {
              $(form).find("[name='" + i + "']").addClass('is-invalid');
              $(form).find("[name='" + i + "']").siblings('.invalid-feedback').html(e);
              if ($(form).find("[name='" + i + "']").is(':radio')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if ($(form).find("[name='" + i + "']").is(':checkbox')) {
                  $(form).find("[name='" + i + "']").parent().parent()
                      .siblings(
                          '.invalid-feedback').html(e);
              }
              if (focus) {
                  $(form).find("[name='" + i + "']").focus();
                  focus = false;
              }
            }
          });
        }
      });
    });

    $('.approve-payroll').click(function(){
      let id = $(this).data('id');
      let user = $(this).data('user');
      let periode = $(this).data('periode');
      $.ajax({
        url: apiUrl + '/penggajian',
        type: 'POST',
        data: {
          id: id,
          periode_penggajian_id: periode,
          user_id: user,
          status: 1
        },
        success: function(){
          toastr.success('Success', 'Approve Payroll');
          location.reload();
        },
        error: function(){
          toastr.error('Error', 'Approve Payroll');
        }
      });
    });

    $('#approve-periode').click(function(){
      let id = $(this).data('id');
      let periode = $(this).data('periode');
      let status = $(this).data('status');
      loading();
      $.ajax({
        url: apiUrl + '/periode-penggajian',
        type: 'POST',
        data: {
          id: id,
          periode: periode,
          status: 1,
          reason: ''
        },
        success: function(){
          Swal.close();
          toastr.success('Success', 'Approve Periode');
          location.reload();
        },
        error: function(){
          Swal.close();
          toastr.error('Error', 'Approve Periode');
        }
      });
    });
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
      <a href="javascript:void(0);">{{ lang('Payroll Data') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Payroll') }}</li>
  </ol>
</nav>
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5 class="card-title">{{ lang('Detail Payroll ') . date('F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</h5>
    </div>
    <div class="{{ $periode_penggajian->status > 2 && $periode_penggajian->status < 6 ? 'd-none' : '' }}">
      <button class="btn btn-primary btn-sm add-periode-employees" data-bs-toggle="modal" data-bs-target="#periodeEmployeeModal">{{ lang('Add Bulk Employees').' in '.lang('Periode') }}</button>
      <button class="btn btn-sm btn-secondary add-employee" data-id_periode="{{ $periode_penggajian->id }}" data-bs-toggle="tooltip" title="Untuk Non Pegawai UIII">{{ lang('Add Non-employee') }}</button>
      {{-- <button class="btn btn-danger btn-sm remove-periode" data-bs-toggle="modal" data-url="{{ api_url('/periode-penggajian/' . $periode_penggajian->id) }}">{{ lang('Delete Periode') }}</button> --}}
    </div>
  </div>
  <div class="card-body">
    <table>
      <tr>
        <td width="100px">{{ lang('Periode') }}</td>
        <td width="15px">:</td>
        <td>{{ date('F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Schedule') }}</td>
        <td width="15px">:</td>
        <td>{{ date('d F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Description') }}</td>
        <td width="15px">:</td>
        <td>{{ $periode_penggajian->keterangan }}</td>
      </tr>
      <tr>
        <td width="100px">{{ lang('Status') }}</td>
        <td width="15px">:</td>
        <td>{!! $periode_penggajian->status_display !!}</td>
      </tr>
      @if ($periode_penggajian->reason)
      <tr>
        <td width="100px">{{ lang('Reason') }}</td>
        <td width="15px">:</td>
        <td>{!! $periode_penggajian->reason !!}</td>
      </tr>
      @endif
    </table>
    <div class="d-flex justify-content-between">
      <div></div>
      <div>
        <form autocomplete="off">
          <div class="input-group">
            <select class="form-select" name="status">
              <option value="">{{ lang('Select Status') }}</option>
              <option value="0" {{ request('status') == 0 ? 'selected' : '' }}>{{ lang('Draft') }}</option>
              <option value="1" {{ request('status') == 1 ? 'selected' : '' }}>{{ lang('Submitted') }}</option>
              <option value="2" {{ request('status') == 2 ? 'selected' : '' }}>{{ lang('Validation Complete') }}</option>
              <option value="3" {{ request('status') == 3 ? 'selected' : '' }}>{{ lang('Need Revision') }}</option>
              <option value="4" {{ request('status') == 4 ? 'selected' : '' }}>{{ lang('Processing Tax') }}</option>
              <option value="5" {{ request('status') == 5 ? 'selected' : '' }}>{{ lang('Tax Complete') }}</option>
              <option value="6" {{ request('status') == 6 ? 'selected' : '' }}>{{ lang('Signed') }}</option>
            </select>
            <input class="form-control" type="search" name="nama" value="{{ request('nama') }}" placeholder="Employee Name">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            @if($periode_penggajian->status == 0 || $periode_penggajian->status == 8)
            <button type="button" class="btn btn-success {{ $periode_emp == $payroll_approve ? '' : 'disabled' }}" id="approve-periode" data-id="{{ $periode_penggajian->id }}" data-status="{{ $periode_penggajian->status }}" data-periode="{{ $periode_penggajian->periode }}" data-bs-toggle="tooltip" title="Approve Periode"><i class="fa-solid fa-check"></i></button>
            @endif
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped table-bordered">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th style="width: 23%">{{ lang('Employee') }}</th>
            <th>{{ lang('Work').' '.lang('Start').' '.lang('Date') }}</th>
            <th>{{ lang('Periode').' '.lang('Employment') }}</th>
            <th>{{ lang('Basic').' '.lang('Salary') }}</th>
            <th>{{ lang('Created').' '.lang('By') }}</th>
            <th>{{ lang('Verified').' '.lang('By') }}</th>
            <th>{{ lang('Updated').' '.lang('By') }}</th>
            <th style="width: 5%">{{ lang('Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response->data as $item)
          @php
            $work_start_date = null;
            if ($item->user?->mapping_employee_user?->employee?->work_start_date) {
              $work_start_date = Carbon\Carbon::parse($item->user->mapping_employee_user->employee->work_start_date)->diff(Carbon\Carbon::now());
            }
          @endphp
          <tr>
            <td class="text-center">{{ no($response,$loop) }}</td>
            <td>
              <div class="d-flex align-items-center">
                @if ($item->user?->mapping_employee_user?->employee?->identity_card_number)
                <a href="{{ route('data-pegawai.edit', $item->user->mapping_employee_user->employee->identity_card_number) }}" target="_blank">
                  {{ \Illuminate\Support\Str::words($item->nama, 3, '...') }}<br>
                </a>
                @else
                {{ \Illuminate\Support\Str::words($item->nama, 3, '...') }}<br>
                @endif
                @if ($item->user?->mapping_employee_user?->employee?->identity_card_number)
                <a href="{{ route('employment-status.detail-status', $item->user->mapping_employee_user->employee->identity_card_number) }}" target="_blank">
                  <span class="badge bg-info mx-1">{{ $item->golongan }}</span><br>
                </a>
                @else
                <span class="badge bg-info mx-1">{{ $item->golongan }}</span><br>
                @endif
              </div>
            </td>
            <td>{{ date('d-m-y', strtotime($item?->user?->mapping_employee_user?->employee?->work_start_date ?? '')) }}</td>
            <td>{{ $work_start_date?->y .' '.lang('Year') }}  {{ $work_start_date?->m .' '.lang('Month') }}</td>
            <td>
              @foreach ($item->gaji as $gaji)
                @if ($gaji->nama == 'Gaji Pokok')
                {{ number_format($gaji->nominal, 0, ',', '.') }}
                @endif
              @endforeach
            </td>
            <td>{{ $item->create_by->nick_name ?? '-' }}</td>
            <td>{{ $item->verify_by->nick_name ?? '-' }}</td>
            <td>{{ $item->update_by->nick_name ?? '-' }}</td>
            <td class="text-center">{!! $item->status_display !!}</td>
            <td>
              <button class="btn approve-payroll px-2 {{ $item->status != 0 ? 'd-none' : '' }}" data-id="{{ $item->id }}" data-user="{{ $item->user_id }}" data-periode="{{ $item->periode_penggajian_id }}"><i class="text-success fa-solid fa-check"></i></button>
              <a class="btn px-1 {{ $item->status == 2 || $item->status > 3 && $item->status < 8 ? 'd-none' : '' }}" data-bs-toggle="tooltip" title="{{ lang('Detail Salary Component') }}" href="{{ route('payroll.detail-component-employee', $item->id) }}"><i class="text-info fa-solid fa-circle-info"></i></a>
              <button class="btn px-2 remove {{ $item->status == 3 || $item->status == 0 || hasRole('Super Admin') ? '' : 'd-none' }}" data-url="{{ api_url('/penggajian/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee in periode') }}"><i class="text-danger fa-solid fa-trash"></i></button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    @include('_partials.pagination', ['paginator' => $response])
  </div>
</div>

<div class="accordion mt-3" id="accordionExample">
  @forelse ($periode_penggajian->log_generate as $log_generate)
  <div class="card accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordion{{ $log_generate->id }}" aria-expanded="false" aria-controls="accordion{{ $log_generate->id }}">
        {{ lang('Log Generate').' '.lang('Periode').' '.date('F Y', strtotime($log_generate->created_at)).' - '.lang('Attempt').' '.($loop->index + 1).' - '.lang('Total').' '.count($log_generate->failed_log_generates).' '.lang('Failed').' '.lang('Generates') }}
      </button>
    </h2>
    <div id="accordion{{ $log_generate->id }}" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>{{ lang('No') }}</th>
                <th>{{ lang('Employee') }}</th>
                <th>{{ lang('Reason') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($log_generate->failed_log_generates as $failed_data)
              <tr>
                <td>{{ no($log_generate->failed_log_generates, $loop) }}</td>
                <td>
                  <div class="d-flex align-items-center">
                    <div>
                      <a href="{{ route('data-pegawai.edit', $failed_data->employee->identity_card_number) }}" target="_blank">
                        {{ $failed_data->employee->fullname }}<br>
                        <span class="text-muted" style="">{{ $failed_data->employee?->employment_status_history?->employee_identify_number ?? '' }}</span><br>
                        <span class="text-muted" style="font-size: 12px">{{ ucwords(strtolower($failed_data->employee?->position_history?->position?->detail_name ?? 'No Data')) }}</span>
                      </a>
                    </div>
                  </div>
                </td>
                <td><span data-bs-toggle="tooltip" title="Pastikan data seperti email institusi, jabatan, golongan, nrp sudah sesuai">{{ $failed_data->reason }}</span></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  @empty
  <div class="card">
    <div class="card-body">
      <p class="text-center">{{ lang('No data Available') }}</p>
    </div>
  </div>
  @endforelse
</div>

{{-- <div class="card">
  <div class="card-header">
    <h5>{{ lang('Failed').' '.lang('Generate').' '.lang('Employees') }}</h5>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>{{ lang('No') }}</th>
          <th>{{ lang('Employee') }}</th>
          <th>{{ lang('Reason') }}</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($periode_penggajian->log_generate[0]->failed_log_generates as $failed_data)
          <tr>
            <td>{{ no($periode_penggajian->log_generate[0]->failed_log_generates, $loop) }}</td>
            <td>
              <div class="d-flex align-items-center">
                <div style="">
                  <a href="{{ route('data-pegawai.edit', $failed_data->employee->identity_card_number) }}" target="_blank">
                    {{ $failed_data->employee->fullname }}<br>
                    <span class="text-muted" style="">{{ $failed_data->employee?->employment_status_history?->employee_identify_number ?? '' }}</span><br>
                    <span class="text-muted" style="font-size: 12px">{{ ucwords(strtolower($failed_data->employee?->position_history?->position?->detail_name ?? 'No Data')) }}</span>
                  </a>
                </div>
              </div>
            </td>
            <td>{{ $failed_data->reason }}</td>
          </tr>
        @empty
          <tr>
            <td class="text-center" colspan="3">{{ lang('No data Available') }}</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div> --}}

@include('content.payroll.modals.non-employment')

<div class="modal fade" id="periodeEmployeeModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="title-periode">{{ lang('Add Bulk Employees in Periode') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formPeriode">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="id" id="periodeId" value="{{ $periode_penggajian->id }}">
          <div class="mb-3">
            <label class="form-label">{{ lang('Periode') }}</label>
            <input class="form-control" type="text" name="periode" id="periode" value="{{ $periode_penggajian->periode }}" placeholder="{{ lang('Periode') }}" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Schedule') }}</label>
            <input class="form-control" type="date" name="jadwal_pembayaran" id="jadwal_pembayaran" value="{{ $periode_penggajian->jadwal_pembayaran }}" placeholder="{{ lang('Schedule') }}" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Description') }}</label>
            <textarea class="form-control" name="keterangan" id="keterangan" disabled>{!! $periode_penggajian->keterangan !!}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label"></label>{{ lang('Employees') }} <span class="text-danger">*</span></label>
            <select class="form-control" name="user_id" id="employeeLists" multiple></select>
          </div>
          <div class="text-center">
            <button class="btn btn-primary" type="submit">Add</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
{{-- modal loading with progress bar --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <i class="fas fa-info-circle fa-5x text-info mb-3"></i>
                    <h3>Process Add Bulk Employees</h3>
                </div>
                <div class="progress">
                    <div id="progress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
