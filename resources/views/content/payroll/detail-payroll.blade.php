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
    });

    $('#employeeLists').select2(data_select2({
      placeholder: 'Select',
      dropdownParent: "#periodeEmployeeModal",
      url: apiUrl + '/employees?include=mapping_employee_user.user',
      callback: (response) => response.data.map(function(item) {
          return {
              id: item.identity_card_number,
              text: item.fullname,
          }
      })
    }));

    $('#formPeriode').submit(function(e){
      e.preventDefault();
      if($('#employeeLists').val().length == 0) {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Please fill all required fields",
          showConfirmButton: false,
          timer: 1500
        });
      } else {
        $('#loadingModal').modal('show');
        $('#periodeEmployeeModal').modal('hide');
        getEmployeeSalary(0, "{{ $periode_penggajian->id }}", '');
      }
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
      <a href="javascript:void(0);">{{ lang('Employee Payroll') }}</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('payroll.setup-payroll') }}">{{ lang('Setup Payroll') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ lang('Detail Payroll') }}</li>
  </ol>
</nav>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-baseline">
    <div>
      <h5 class="card-title">{{ lang('Detail Payroll ') . date('F Y', strtotime($periode_penggajian->jadwal_pembayaran)) }}</h5>
    </div>
    <div>
      <button class="btn btn-primary btn-sm add-periode-employees" data-bs-toggle="modal" data-bs-target="#periodeEmployeeModal">{{ lang('Add Bulk Employees').' in '.lang('Periode') }}</button>
      <button class="btn btn-sm btn-secondary add-employee" data-bs-toggle="tooltip" title="Untuk Non Pegawai UIII">{{ lang('Add Employee') }}</button>
      <button class="btn btn-danger btn-sm remove-periode" data-bs-toggle="modal" data-url="{{ api_url('/periode-penggajian/' . $periode_penggajian->id) }}">{{ lang('Delete Periode') }}</button>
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
    </table>
  </div>
  <div class="card-datatable">
    <div class="table-responsive">
      <table class="table table-sm table-hover table-striped" id="table-employee-payroll">
        <thead class="table-dark">
          <tr>
            <th>{{ lang('No') }}</th>
            <th>{{ lang('NRP') }}</th>
            <th>{{ lang('Fullname') }}</th>
            <th>{{ lang('Position') }}</th>
            <th>{{ lang('Status') }}</th>
            <th>{{ lang('Action') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($response->data as $item)
          <tr>
            <td class="text-center">{{ no($response,$loop) }}</td>
            {{-- <td class="">{!! $item->nomor_slip ? '<a href="">' . $item->nomor_slip . '</a>' : '-'  !!}</td> --}}
            <td>{{ $item->nrp }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->jabatan }}</td>
            <td>{!! $item->status == 1 ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-danger">Not Paid</span>' !!}</td>
            <td>
              <a class="btn px-1" data-bs-toggle="tooltip" title="{{ lang('Detail Salary Component') }}" href="{{ route('payroll.detail-component-employee', $item->id) }}"><i class="text-info fa-solid fa-circle-info"></i></a>
              <button class="btn px-2 remove" data-url="{{ api_url('/penggajian/' . $item->id) }}" data-bs-toggle="tooltip" title="{{ lang('Delete employee in periode') }}"><i class="text-danger fa-solid fa-trash"></i></button>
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
            <textarea class="form-control" name="keterangan" id="keterangan" value="{{ $periode_penggajian->keterangan }}" disabled></textarea>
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
